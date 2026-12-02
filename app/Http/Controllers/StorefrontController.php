<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class StorefrontController extends Controller
{
    public function products(Request $request): View
    {
        $filters = $request->validate([
            'cari' => 'nullable|string|max:100',
            'kategori' => 'nullable|string|max:255',
        ]);
        $search = trim($filters['cari'] ?? '');
        $category = $filters['kategori'] ?? '';

        $query = Product::query()
            ->with('promoAktif')
            ->where('status', 'active');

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
            ->where('status', 'active')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');
        $cartCount = collect(session('cart', []))
            ->sum(static fn (array $item): int => (int) ($item['jumlah'] ?? 0));

        return view('produk', compact('products', 'categories', 'search', 'category', 'cartCount'));
    }
}
