<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CashierController extends Controller
{
    public function stock(Request $request): View
    {
        $validated = $request->validate([
            'cari' => ['nullable', 'string', 'max:100'],
            'filter' => ['nullable', 'in:all,available,low,out'],
        ]);

        $search = trim($validated['cari'] ?? '');
        $filter = $validated['filter'] ?? 'all';

        $products = Product::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('nama', 'like', '%'.$search.'%')
                        ->orWhere('kode_produk', 'like', '%'.$search.'%')
                        ->orWhere('merek', 'like', '%'.$search.'%');
                });
            })
            ->when($filter === 'available', fn ($query) => $query->where('stok', '>', 0)->where('status', 'active'))
            ->when($filter === 'low', fn ($query) => $query->whereColumn('stok', '<=', 'stok_minimum')->where('stok', '>', 0))
            ->when($filter === 'out', fn ($query) => $query->where('stok', 0))
            ->orderBy('nama')
            ->paginate(15)
            ->withQueryString();

        return view('kasir.stock.index', [
            'products' => $products,
            'search' => $search,
            'filter' => $filter,
        ]);
    }

    public function dashboard(): View
    {
        $cashierId = auth()->id();
        $today = now()->toDateString();
        $salesPeriodStart = now()->startOfDay()->subDays(6);
        $salesPeriodEnd = now()->endOfDay();
        $todaySales = Order::query()
            ->where('sales_channel', 'in_store')
            ->where('cashier_id', $cashierId)
            ->where('status', 'completed')
            ->whereDate('created_at', $today);
        $pendingPaymentsQuery = Order::query()
            ->where('sales_channel', 'online')
            ->where('payment_status', 'pending');
        $salesByDate = Order::query()
            ->where('sales_channel', 'in_store')
            ->where('cashier_id', $cashierId)
            ->where('status', 'completed')
            ->whereBetween('created_at', [$salesPeriodStart, $salesPeriodEnd])
            ->selectRaw('DATE(created_at) as sales_date, SUM(total) as total')
            ->groupBy('sales_date')
            ->pluck('total', 'sales_date');
        $maxDailySales = (float) $salesByDate->max();
        $dailySales = collect(range(0, 6))->map(function (int $dayOffset) use ($salesByDate, $salesPeriodStart, $maxDailySales): array {
            $date = $salesPeriodStart->copy()->addDays($dayOffset);
            $total = (float) ($salesByDate[$date->toDateString()] ?? 0);

            return [
                'date' => $date,
                'total' => $total,
                'height' => $maxDailySales > 0
                    ? max(8, (int) round(($total / $maxDailySales) * 100))
                    : 0,
            ];
        });

        return view('kasir.dashboard', [
            'incomingOrders' => Order::query()
                ->where('sales_channel', 'online')
                ->where('status', 'pending')
                ->count(),
            'pendingPayments' => (clone $pendingPaymentsQuery)->count(),
            'completedSales' => (clone $todaySales)->count(),
            'todaySalesTotal' => (float) $todaySales->sum('total'),
            'dailySales' => $dailySales,
            'recentTransactions' => Order::query()
                ->where('sales_channel', 'in_store')
                ->where('cashier_id', $cashierId)
                ->latest()
                ->limit(5)
                ->get(['order_number', 'customer_name', 'total', 'status', 'created_at']),
            'recentOrders' => Order::query()
                ->where('sales_channel', 'online')
                ->latest()
                ->limit(5)
                ->get(['order_number', 'customer_name', 'total', 'payment_method', 'payment_status', 'status', 'created_at']),
        ]);
    }

    public function orders(Request $request): View
    {
        $filter = $request->validate([
            'filter' => ['nullable', 'in:all,incoming,pending,confirm'],
        ])['filter'] ?? 'incoming';

        $orders = Order::query()
            ->with('items')
            ->where('sales_channel', 'online')
            ->when($filter === 'incoming', fn ($query) => $query->where('status', 'pending'))
            ->when($filter === 'pending', fn ($query) => $query->where('payment_status', 'pending'))
            ->when($filter === 'confirm', fn ($query) => $query
                ->where('payment_method', 'COD')
                ->where('payment_status', 'pending'))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('kasir.orders.index', compact('filter', 'orders'));
    }

    public function confirmOrder(Order $order): RedirectResponse
    {
        abort_unless(
            $order->sales_channel === 'online' && $order->payment_method === 'COD',
            404,
        );

        DB::transaction(function () use ($order): void {
            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($order->id);

            abort_unless(
                $lockedOrder->sales_channel === 'online' && $lockedOrder->payment_method === 'COD',
                404,
            );

            if ($lockedOrder->payment_status !== 'paid') {
                $lockedOrder->update([
                    'payment_status' => 'paid',
                    'status' => 'completed',
                ]);
            }
        });

        return back()->with('success', 'Pembayaran COD '.$order->order_number.' telah dikonfirmasi.');
    }
}
