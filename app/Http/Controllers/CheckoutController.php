<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function index(): View|RedirectResponse
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('keranjang')
                ->with('error', 'Keranjang belanja masih kosong.');
        }

        try {
            $cartLines = $this->cartLines($cart);
        } catch (ValidationException $exception) {
            return redirect()->route('keranjang')
                ->with('error', collect($exception->errors())->flatten()->first());
        }

        $total = collect($cartLines)->sum(fn (array $item): float => $item['product']->hargaPromo() * $item['quantity']);
        $cart = collect($cartLines)->map(fn (array $item): array => [
            'nama' => $item['product']->nama,
            'harga' => $item['product']->hargaPromo(),
            'harga_asli' => $item['product']->harga,
            'nama_promo' => $item['product']->promoAktif?->nama ?? '',
            'persentase_diskon' => $item['product']->promoAktif?->persentase_diskon ?? 0,
            'jumlah' => $item['quantity'],
            'ukuran' => $item['size'],
        ])->all();

        return view('checkout', compact('cart', 'total'));
    }

    public function process(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'telepon' => 'required|string|max:20',
            'alamat' => 'required|string',
            'metode_pembayaran' => 'required|in:COD,QRIS,Transfer Bank',
            'catatan' => 'nullable|string|max:1000',
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('keranjang')
                ->with('error', 'Keranjang belanja masih kosong.');
        }

        $cartLines = $this->cartLines($cart);

        $order = DB::transaction(function () use ($validated, $cartLines) {
            $productIds = collect($cartLines)
                ->map(fn (array $line): int => $line['product']->id)
                ->unique()
                ->values();
            $products = Product::with('promoAktif')->whereKey($productIds)->lockForUpdate()->get()->keyBy('id');
            $quantities = [];
            $total = 0;

            foreach ($cartLines as $line) {
                $product = $products->get($line['product']->id);

                if (! $product || ! $product->isActive() || ! in_array($line['size'], $product->availableSizes(), true)) {
                    throw ValidationException::withMessages([
                        'cart' => 'Salah satu produk atau ukurannya sudah tidak tersedia.',
                    ]);
                }

                $quantities[$product->id] = ($quantities[$product->id] ?? 0) + $line['quantity'];
                $total += $product->hargaPromo() * $line['quantity'];
            }

            foreach ($quantities as $productId => $quantity) {
                $product = $products->get($productId);

                if ($quantity > $product->stok) {
                    throw ValidationException::withMessages([
                        'cart' => "Stok {$product->nama} tidak mencukupi. Sisa stok {$product->stok}.",
                    ]);
                }
            }

            $order = Order::create([
                'user_id' => Auth::id(),
                'order_number' => 'SS-'.now()->format('Ymd').'-'.strtoupper(str()->random(8)),
                'customer_name' => $validated['nama'],
                'customer_email' => $validated['email'] ?? null,
                'customer_phone' => $validated['telepon'],
                'shipping_address' => $validated['alamat'],
                'notes' => $validated['catatan'] ?? null,
                'payment_method' => $validated['metode_pembayaran'],
                'payment_status' => 'pending',
                'status' => 'pending',
                'total' => $total,
            ]);

            foreach ($cartLines as $line) {
                $product = $products->get($line['product']->id);
                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->nama,
                    'size' => $line['size'],
                    'price' => $product->hargaPromo(),
                    'quantity' => $line['quantity'],
                ]);
            }

            foreach ($quantities as $productId => $quantity) {
                $products->get($productId)->decrement('stok', $quantity);
            }

            return $order;
        });

        session(['order_id' => $order->id]);
        session()->forget('cart');

        if ($validated['metode_pembayaran'] === 'QRIS') {
            return redirect()->route('pembayaran.qris');
        }

        if ($validated['metode_pembayaran'] === 'Transfer Bank') {
            return redirect()->route('pembayaran.online');
        }

        return redirect()->route('struk')
            ->with('success', 'Pesanan berhasil dibuat. Pembayaran dilakukan saat pesanan diterima.');
    }

    public function qris()
    {
        $order = Order::with('items')->find(session('order_id'));

        if (! $order || $order->payment_method !== 'QRIS') {
            return redirect()->route('checkout');
        }

        return view('pembayaran.qris', compact('order'));
    }

    public function konfirmasiQris()
    {
        $order = Order::find(session('order_id'));

        if (! $order || $order->payment_method !== 'QRIS') {
            return redirect()->route('checkout');
        }

        return redirect()->route('struk')
            ->with('success', 'Pesanan tersimpan. Pembayaran akan dikonfirmasi oleh pihak toko.');
    }

    public function onlinePayment()
    {
        $order = Order::with('items')->find(session('order_id'));

        if (! $order || $order->payment_method !== 'Transfer Bank') {
            return redirect()->route('checkout');
        }

        return view('pembayaran.online', compact('order'));
    }

    public function receipt(): View|RedirectResponse
    {
        $order = Order::with('items')->find(session('order_id'));

        if (! $order) {
            return redirect()->route('home')
                ->with('error', 'Struk belum tersedia. Silakan buat pesanan terlebih dahulu.');
        }

        return view('struk', compact('order'));
    }

    /**
     * @param  array<string, array<string, mixed>>  $cart
     * @return array<int, array{product: Product, quantity: int, size: string}>
     */
    private function cartLines(array $cart): array
    {
        $productIds = collect($cart)
            ->pluck('product_id')
            ->filter()
            ->unique()
            ->values();
        $products = Product::with('promoAktif')->whereKey($productIds)->get()->keyBy('id');
        $lines = [];
        $quantities = [];

        foreach ($cart as $item) {
            $product = $products->get((int) ($item['product_id'] ?? 0));
            $quantity = (int) ($item['jumlah'] ?? 0);
            $size = (string) ($item['ukuran'] ?? '');

            if (! $product || ! $product->isActive() || $quantity < 1 || ! in_array($size, $product->availableSizes(), true)) {
                throw ValidationException::withMessages([
                    'cart' => 'Ada produk yang tidak tersedia atau data keranjang sudah kedaluwarsa. Silakan pilih ulang produk.',
                ]);
            }

            $quantities[$product->id] = ($quantities[$product->id] ?? 0) + $quantity;
            $lines[] = [
                'product' => $product,
                'quantity' => $quantity,
                'size' => $size,
            ];
        }

        foreach ($quantities as $productId => $quantity) {
            $product = $products->get($productId);

            if ($quantity > $product->stok) {
                throw ValidationException::withMessages([
                    'cart' => "Stok {$product->nama} tidak mencukupi. Sisa stok {$product->stok}.",
                ]);
            }
        }

        return $lines;
    }
}
