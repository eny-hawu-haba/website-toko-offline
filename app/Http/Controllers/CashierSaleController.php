<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CashierSaleController extends Controller
{
    public function create(Request $request): View
    {
        $validated = $request->validate([
            'cari' => ['nullable', 'string', 'max:100'],
            'kode' => ['nullable', 'string', 'max:100'],
        ]);
        $search = trim($validated['cari'] ?? '');
        $barcode = trim($validated['kode'] ?? '');
        $products = Product::query()
            ->where('status', 'active')
            ->where('stok', '>', 0)
            ->when($barcode !== '', fn ($query) => $query->where('kode_produk', $barcode))
            ->when($barcode === '' && $search !== '', fn ($query) => $query->where(function ($query) use ($search): void {
                $query->where('nama', 'like', '%'.$search.'%')
                    ->orWhere('kode_produk', 'like', '%'.$search.'%')
                    ->orWhere('merek', 'like', '%'.$search.'%');
            }))
            ->orderBy('nama')
            ->paginate(12)
            ->withQueryString();
        $cartLines = $this->cartLinesForDisplay();
        $cartTotal = array_sum(array_column($cartLines, 'subtotal'));
        $cartItemCount = array_sum(array_column($cartLines, 'quantity'));

        return view('kasir.sales.create', compact('barcode', 'cartItemCount', 'cartLines', 'cartTotal', 'products', 'search'));
    }

    public function addToCart(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'ukuran' => ['required', 'string', 'max:50'],
            'jumlah' => ['required', 'integer', 'min:1', 'max:999'],
        ]);
        $product = Product::findOrFail($validated['product_id']);
        $this->ensureProductCanBeSold($product, $validated['ukuran']);

        $cart = session('cashier_cart', []);

        if (! is_array($cart)) {
            throw ValidationException::withMessages([
                'cart' => 'Data keranjang kasir tidak valid. Silakan pilih ulang produk.',
            ]);
        }

        $requestedQuantity = (int) $validated['jumlah'];
        $quantityAlreadyInCart = collect($cart)
            ->filter(fn ($line): bool => is_array($line) && (int) ($line['product_id'] ?? 0) === $product->id)
            ->sum(fn (array $line): int => (int) ($line['jumlah'] ?? 0));

        if ($quantityAlreadyInCart + $requestedQuantity > $product->stok) {
            throw ValidationException::withMessages([
                'jumlah' => "Stok {$product->nama} tidak mencukupi. Sisa stok {$product->stok}.",
            ]);
        }

        $key = $this->cartLineKey($product->id, $validated['ukuran']);
        $cart[$key] = [
            'product_id' => $product->id,
            'ukuran' => $validated['ukuran'],
            'jumlah' => (is_array($cart[$key] ?? null) ? (int) ($cart[$key]['jumlah'] ?? 0) : 0) + $requestedQuantity,
        ];
        session(['cashier_cart' => $cart]);

        return redirect()->route('kasir.sales.create')
            ->with('success', $product->nama.' ditambahkan ke keranjang.');
    }

    public function updateCart(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'ukuran' => ['required', 'string', 'max:50'],
            'jumlah' => ['required', 'integer', 'min:1', 'max:999'],
        ]);
        $product = Product::findOrFail($validated['product_id']);
        $this->ensureProductCanBeSold($product, $validated['ukuran']);

        $cart = session('cashier_cart', []);

        if (! is_array($cart)) {
            throw ValidationException::withMessages([
                'cart' => 'Data keranjang kasir tidak valid. Silakan pilih ulang produk.',
            ]);
        }

        $key = $this->cartLineKey($product->id, $validated['ukuran']);

        if (! isset($cart[$key]) || ! is_array($cart[$key])) {
            return redirect()->route('kasir.sales.create')
                ->with('error', 'Barang tersebut tidak ditemukan di keranjang kasir.');
        }

        $otherQuantity = collect($cart)
            ->filter(fn ($line, $lineKey): bool => $lineKey !== $key
                && is_array($line)
                && (int) ($line['product_id'] ?? 0) === $product->id)
            ->sum(fn (array $line): int => (int) ($line['jumlah'] ?? 0));

        if ($otherQuantity + (int) $validated['jumlah'] > $product->stok) {
            throw ValidationException::withMessages([
                'jumlah' => "Stok {$product->nama} tidak mencukupi. Sisa stok {$product->stok}.",
            ]);
        }

        $cart[$key]['jumlah'] = (int) $validated['jumlah'];
        session(['cashier_cart' => $cart]);

        return redirect()->route('kasir.sales.create')->with('success', 'Jumlah barang diperbarui.');
    }

    public function removeFromCart(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer'],
            'ukuran' => ['required', 'string', 'max:50'],
        ]);
        $cart = session('cashier_cart', []);

        if (! is_array($cart)) {
            throw ValidationException::withMessages([
                'cart' => 'Data keranjang kasir tidak valid. Silakan pilih ulang produk.',
            ]);
        }

        $key = $this->cartLineKey((int) $validated['product_id'], $validated['ukuran']);

        if (! isset($cart[$key])) {
            return redirect()->route('kasir.sales.create')
                ->with('error', 'Barang tersebut tidak ditemukan di keranjang kasir.');
        }

        unset($cart[$key]);
        session(['cashier_cart' => $cart]);

        return redirect()->route('kasir.sales.create')->with('success', 'Barang dihapus dari keranjang.');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_pelanggan' => ['nullable', 'string', 'max:255'],
            'cash_received' => ['required', 'numeric', 'min:0', 'max:999999999999.99'],
        ]);
        $cart = session('cashier_cart', []);

        if (! is_array($cart) || $cart === []) {
            return redirect()->route('kasir.sales.create')
                ->with('error', 'Keranjang kasir masih kosong.');
        }

        $cartLines = $this->normalizeCart($cart);
        $order = DB::transaction(function () use ($cartLines, $validated): Order {
            $productIds = collect($cartLines)->pluck('product_id')->unique()->values();
            $products = Product::query()
                ->whereKey($productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');
            $quantities = [];
            $totalCents = 0;

            foreach ($cartLines as $line) {
                $product = $products->get($line['product_id']);

                if (! $product || ! $product->isActive() || ! in_array($line['ukuran'], $product->availableSizes(), true)) {
                    throw ValidationException::withMessages([
                        'cart' => 'Ada produk yang sudah tidak tersedia. Periksa kembali keranjang.',
                    ]);
                }

                $quantities[$product->id] = ($quantities[$product->id] ?? 0) + $line['jumlah'];
                $totalCents += (int) round((float) $product->harga * 100) * $line['jumlah'];
            }

            foreach ($quantities as $productId => $quantity) {
                $product = $products->get($productId);

                if ($quantity > $product->stok) {
                    throw ValidationException::withMessages([
                        'cart' => "Stok {$product->nama} berubah dan tidak mencukupi. Sisa stok {$product->stok}.",
                    ]);
                }
            }

            $cashReceivedCents = (int) round((float) $validated['cash_received'] * 100);

            if ($cashReceivedCents < $totalCents) {
                throw ValidationException::withMessages([
                    'cash_received' => 'Uang tunai yang diterima kurang dari total transaksi.',
                ]);
            }

            $order = Order::create([
                'cashier_id' => auth()->id(),
                'sales_channel' => 'in_store',
                'order_number' => $this->generateOrderNumber(),
                'customer_name' => filled($validated['nama_pelanggan'] ?? null)
                    ? $validated['nama_pelanggan']
                    : 'Pelanggan Toko',
                'customer_email' => null,
                'customer_phone' => null,
                'shipping_address' => null,
                'payment_method' => 'Tunai',
                'payment_status' => 'paid',
                'status' => 'completed',
                'total' => $totalCents / 100,
                'cash_received' => $cashReceivedCents / 100,
                'change_given' => ($cashReceivedCents - $totalCents) / 100,
            ]);

            foreach ($cartLines as $line) {
                $product = $products->get($line['product_id']);
                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->nama,
                    'size' => $line['ukuran'],
                    'price' => $product->harga,
                    'quantity' => $line['jumlah'],
                ]);
            }

            foreach ($quantities as $productId => $quantity) {
                $products->get($productId)->decrement('stok', $quantity);
            }

            return $order;
        });

        session()->forget('cashier_cart');

        return redirect()->route('kasir.sales.receipt', $order)
            ->with('success', 'Transaksi tunai berhasil disimpan.');
    }

    public function index(): View
    {
        $orders = Order::query()
            ->with('items')
            ->where('sales_channel', 'in_store')
            ->where('cashier_id', auth()->id())
            ->latest()
            ->paginate(20);

        return view('kasir.sales.index', compact('orders'));
    }

    public function receipt(Order $order): View
    {
        abort_unless(
            $order->sales_channel === 'in_store' && $order->cashier_id === auth()->id(),
            404,
        );

        $order->load(['items', 'cashier']);

        return view('struk', compact('order'));
    }

    /**
     * @return array<int, array{product: Product, size: string, quantity: int, subtotal: float}>
     */
    private function cartLinesForDisplay(): array
    {
        $cart = session('cashier_cart', []);

        if (! is_array($cart) || $cart === []) {
            return [];
        }

        $productIds = collect($cart)
            ->filter(fn ($line): bool => is_array($line))
            ->pluck('product_id')
            ->filter()
            ->unique()
            ->values();
        $products = Product::query()->whereKey($productIds)->get()->keyBy('id');
        $validCart = [];
        $cartLines = [];
        $removedUnavailableProduct = false;

        foreach ($cart as $key => $line) {
            if (! is_array($line)) {
                $removedUnavailableProduct = true;

                continue;
            }

            $product = $products->get((int) ($line['product_id'] ?? 0));
            $size = (string) ($line['ukuran'] ?? '');
            $quantity = filter_var($line['jumlah'] ?? null, FILTER_VALIDATE_INT);

            if (! $product || ! $product->isActive() || ! in_array($size, $product->availableSizes(), true) || $quantity === false || $quantity < 1) {
                $removedUnavailableProduct = true;

                continue;
            }

            $validCart[$key] = [
                'product_id' => $product->id,
                'ukuran' => $size,
                'jumlah' => $quantity,
            ];
            $cartLines[] = [
                'product' => $product,
                'size' => $size,
                'quantity' => $quantity,
                'subtotal' => (float) $product->harga * $quantity,
            ];
        }

        if ($removedUnavailableProduct) {
            session(['cashier_cart' => $validCart]);
            session()->flash('error', 'Produk yang tidak tersedia telah dihapus dari keranjang kasir.');
        }

        return $cartLines;
    }

    /**
     * @param  array<string, mixed>  $cart
     * @return array<int, array{product_id: int, ukuran: string, jumlah: int}>
     */
    private function normalizeCart(array $cart): array
    {
        $cartLines = [];

        foreach ($cart as $line) {
            if (! is_array($line)) {
                throw ValidationException::withMessages([
                    'cart' => 'Data keranjang kasir tidak valid. Silakan pilih ulang produk.',
                ]);
            }

            $productId = filter_var($line['product_id'] ?? null, FILTER_VALIDATE_INT);
            $quantity = filter_var($line['jumlah'] ?? null, FILTER_VALIDATE_INT);
            $size = trim((string) ($line['ukuran'] ?? ''));

            if ($productId === false || $productId < 1 || $quantity === false || $quantity < 1 || $size === '') {
                throw ValidationException::withMessages([
                    'cart' => 'Data keranjang kasir tidak valid. Silakan pilih ulang produk.',
                ]);
            }

            $cartLines[] = [
                'product_id' => $productId,
                'ukuran' => $size,
                'jumlah' => $quantity,
            ];
        }

        return $cartLines;
    }

    private function ensureProductCanBeSold(Product $product, string $size): void
    {
        if (! $product->isActive() || $product->stok < 1) {
            throw ValidationException::withMessages([
                'product_id' => 'Produk ini sedang tidak tersedia untuk dijual.',
            ]);
        }

        if (! in_array($size, $product->availableSizes(), true)) {
            throw ValidationException::withMessages([
                'ukuran' => 'Ukuran yang dipilih tidak tersedia untuk produk ini.',
            ]);
        }
    }

    private function cartLineKey(int $productId, string $size): string
    {
        return $productId.'-'.hash('sha256', $size);
    }

    private function generateOrderNumber(): string
    {
        do {
            $orderNumber = 'KSR-'.now()->format('Ymd').'-'.Str::upper(Str::random(8));
        } while (Order::query()->where('order_number', $orderNumber)->exists());

        return $orderNumber;
    }
}
