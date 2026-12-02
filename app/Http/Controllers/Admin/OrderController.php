<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\StoreSetting;
use Illuminate\Contracts\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        $orders = Order::with('items')->latest()->paginate(20);
        $settings = StoreSetting::current();

        return view('admin.orders.index', compact('orders', 'settings'));
    }

    public function confirmPayment(Order $order)
    {
        if ($order->payment_status !== 'paid') {
            $order->update([
                'payment_status' => 'paid',
                'status' => $order->payment_method === 'COD' ? 'completed' : 'processing',
            ]);
        }

        return back()->with('success', 'Pembayaran pesanan '.$order->order_number.' telah dikonfirmasi.');
    }
}
