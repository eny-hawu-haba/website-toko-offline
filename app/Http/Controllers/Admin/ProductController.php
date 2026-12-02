<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\StoreSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'cari' => 'nullable|string|max:100',
            'kategori' => 'nullable|string|max:255',
        ]);
        $search = trim($filters['cari'] ?? '');
        $category = $filters['kategori'] ?? '';
        $query = Product::query();

        if ($search !== '') {
            $query->where(function (Builder $query) use ($search): void {
                $searchTerm = '%'.$search.'%';
                $query->where('kode_produk', 'like', $searchTerm)
                    ->orWhere('nama', 'like', $searchTerm)
                    ->orWhere('merek', 'like', $searchTerm)
                    ->orWhere('kategori', 'like', $searchTerm);
            });
        }

        if ($category !== '') {
            $query->where('kategori', $category);
        }

        $products = $query->latest()->get();
        $categories = Product::query()
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        $settings = StoreSetting::current();

        return view('admin.products.index', compact('products', 'categories', 'search', 'category', 'settings'));
    }

    public function create(): View
    {
        return view('admin.products.create', [
            'settings' => StoreSetting::current(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedProductData($request);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')
                ->store('produk', 'public');
        }

        Product::create($data);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.edit', [
            'product' => $product,
            'settings' => StoreSetting::current(),
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validatedProductData($request, $product);

        if ($request->hasFile('foto')) {
            if ($product->foto) {
                Storage::disk('public')->delete($product->foto);
            }

            $data['foto'] = $request->file('foto')
                ->store('produk', 'public');
        }

        $product->update($data);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy(Product $product): RedirectResponse
    {
        if ($product->foto) {
            Storage::disk('public')->delete($product->foto);
        }

        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus!');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedProductData(Request $request, ?Product $product = null): array
    {
        $codeRule = Rule::unique('products', 'kode_produk');

        if ($product !== null) {
            $codeRule->ignore($product);
        }

        $validated = $request->validate([
            'kode_produk' => [$product === null ? 'nullable' : 'required', 'string', 'max:50', $codeRule],
            'nama' => 'required|string|max:255',
            'merek' => 'nullable|string|max:255',
            'kategori' => 'required|string|max:255',
            'ukuran' => 'nullable|string|max:500',
            'warna' => 'nullable|string|max:500',
            'harga_modal' => 'nullable|numeric|min:0',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string|max:5000',
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        return Arr::only($validated, [
            'kode_produk',
            'nama',
            'merek',
            'kategori',
            'ukuran',
            'warna',
            'harga_modal',
            'harga',
            'stok',
            'stok_minimum',
            'deskripsi',
            'status',
        ]);
    }
}
