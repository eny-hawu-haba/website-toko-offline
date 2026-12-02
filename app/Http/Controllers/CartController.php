<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CartController extends Controller
{
    public function index(): View
    {
        $cart = session()->get('cart', []);
        $productIds = collect($cart)
            ->pluck('product_id')
            ->filter()
            ->unique()
            ->values();
        $products = Product::with('promoAktif')->whereKey($productIds)->get()->keyBy('id');
        $items = [];
        $normalizedCart = [];
        $total = 0;
        $removedInactiveProduct = false;

        foreach ($cart as $key => $item) {
            $product = $products->get((int) ($item['product_id'] ?? 0));
            $quantity = (int) ($item['jumlah'] ?? 0);
            $size = (string) ($item['ukuran'] ?? '');

            if (! $product || ! $product->isActive() || $quantity < 1 || ! in_array($size, $product->availableSizes(), true)) {
                $removedInactiveProduct = $removedInactiveProduct || ($product && ! $product->isActive());

                continue;
            }

            $normalizedCart[$key] = [
                'product_id' => $product->id,
                'jumlah' => $quantity,
                'ukuran' => $size,
            ];
            $items[$key] = [
                'product' => $product,
                'jumlah' => $quantity,
                'ukuran' => $size,
                'sizes' => $product->availableSizes(),
            ];
            $total += $product->hargaPromo() * $quantity;
        }

        if ($normalizedCart !== $cart) {
            session()->put('cart', $normalizedCart);
        }

        if ($removedInactiveProduct) {
            session()->flash('error', 'Produk yang tidak aktif telah dihapus dari keranjang.');
        }

        return view('keranjang', compact('items', 'total'));
    }

    public function add(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'ukuran' => 'sometimes|required|string|max:10',
            'jumlah' => 'sometimes|required|integer|min:1|max:99',
            'beli_sekarang' => ['sometimes', 'boolean'],
            'kembali_ke_produk' => ['sometimes', 'boolean'],
        ]);

        $product = Product::findOrFail($validated['product_id']);
        $size = $validated['ukuran'] ?? $product->availableSizes()[0];
        $quantity = (int) ($validated['jumlah'] ?? 1);
        $this->validateSize($product, $size);

        $this->addProductToCart($product, $size, $quantity);

        if ($request->boolean('beli_sekarang')) {
            return redirect()->route('checkout');
        }

        if ($request->boolean('kembali_ke_produk')) {
            return redirect()->route('produk')
                ->with('success', 'Produk berhasil ditambahkan ke keranjang!');
        }

        return redirect()->route('keranjang')
            ->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    public function resumePendingPurchase(): RedirectResponse
    {
        $pendingPurchase = session()->pull('pending_purchase');

        if (! is_array($pendingPurchase)) {
            return redirect()->route('produk')
                ->with('error', 'Pilih produk terlebih dahulu untuk melanjutkan pembelian.');
        }

        $product = Product::find($pendingPurchase['product_id'] ?? 0);

        if (! $product) {
            return redirect()->route('produk')
                ->with('error', 'Produk yang dipilih sudah tidak tersedia. Silakan pilih produk lain.');
        }

        try {
            $this->addProductToCart(
                $product,
                (string) ($pendingPurchase['ukuran'] ?? ''),
                (int) ($pendingPurchase['jumlah'] ?? 0),
            );
        } catch (ValidationException $exception) {
            return redirect()->route('produk')
                ->with('error', collect($exception->errors())->flatten()->first());
        }

        return redirect()->route('keranjang')
            ->with('success', 'Akun berhasil dibuat dan produk pilihan sudah masuk ke keranjang.');
    }

    private function addProductToCart(Product $product, string $size, int $quantity): void
    {
        $this->validateSize($product, $size);
        $cart = session()->get('cart', []);
        $this->validateAvailableStock($product, $quantity, $cart);
        $key = $this->cartKey($product, $size);

        $cart[$key] = [
            'product_id' => $product->id,
            'jumlah' => (int) ($cart[$key]['jumlah'] ?? 0) + $quantity,
            'ukuran' => $size,
        ];
        session()->put('cart', $cart);
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $validated = $request->validate([
            'jumlah' => 'required|integer|min:1|max:99',
            'ukuran' => 'required|string|max:10',
        ]);
        $cart = session()->get('cart', []);

        if (! isset($cart[$id])) {
            abort(404);
        }

        $product = Product::findOrFail((int) ($cart[$id]['product_id'] ?? 0));
        $this->validateSize($product, $validated['ukuran']);
        $newQuantity = (int) $validated['jumlah'];
        $newKey = $this->cartKey($product, $validated['ukuran']);
        $quantityOfOtherSizes = collect($cart)
            ->reject(fn (array $item, string|int $key): bool => (string) $key === $id)
            ->filter(fn (array $item): bool => (int) ($item['product_id'] ?? 0) === $product->id)
            ->sum(fn (array $item): int => (int) ($item['jumlah'] ?? 0));

        if ($quantityOfOtherSizes + $newQuantity > $product->stok) {
            throw ValidationException::withMessages([
                'jumlah' => "Stok {$product->nama} yang tersedia hanya {$product->stok}.",
            ]);
        }

        unset($cart[$id]);
        $cart[$newKey] = [
            'product_id' => $product->id,
            'jumlah' => $newQuantity + (int) ($cart[$newKey]['jumlah'] ?? 0),
            'ukuran' => $validated['ukuran'],
        ];
        session()->put('cart', $cart);

        return redirect()->route('keranjang')->with('success', 'Jumlah dan ukuran produk berhasil diperbarui.');
    }

    public function remove(string $id): RedirectResponse
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
        }

        session()->put('cart', $cart);

        return redirect()->route('keranjang')
            ->with('success', 'Produk berhasil dihapus.');
    }

    public function clear(): RedirectResponse
    {
        session()->forget('cart');

        return redirect()->route('keranjang');
    }

    private function validateSize(Product $product, string $size): void
    {
        if (! $product->isActive()) {
            throw ValidationException::withMessages([
                'product' => 'Produk ini sedang tidak tersedia.',
            ]);
        }

        if (! in_array($size, $product->availableSizes(), true)) {
            throw ValidationException::withMessages([
                'ukuran' => 'Ukuran yang dipilih tidak tersedia untuk produk ini.',
            ]);
        }
    }

    private function cartKey(Product $product, string $size): string
    {
        return $product->id.'-'.strtolower($size);
    }

    /**
     * @param  array<string, array<string, mixed>>  $cart
     */
    private function validateAvailableStock(Product $product, int $quantity, array $cart): void
    {
        $quantityInCart = collect($cart)
            ->filter(fn (array $item): bool => (int) ($item['product_id'] ?? 0) === $product->id)
            ->sum(fn (array $item): int => (int) ($item['jumlah'] ?? 0));

        if ($quantityInCart + $quantity > $product->stok) {
            throw ValidationException::withMessages([
                'jumlah' => "Stok {$product->nama} yang tersedia hanya {$product->stok}.",
            ]);
        }
    }
}
