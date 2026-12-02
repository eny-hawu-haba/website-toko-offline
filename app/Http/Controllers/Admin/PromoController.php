<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Promo;
use App\Models\StoreSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PromoController extends Controller
{
    public function index(): View
    {
        $promos = Promo::query()
            ->with('product')
            ->latest()
            ->get();

        return view('admin.promos.index', [
            'promos' => $promos,
            'settings' => StoreSetting::current(),
        ]);
    }

    public function create(): View
    {
        return view('admin.promos.form', [
            'promo' => new Promo,
            'products' => $this->availableProducts(),
            'settings' => StoreSetting::current(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Promo::create($this->validatedData($request));

        return redirect()->route('admin.promos.index')
            ->with('success', 'Promo berhasil dibuat.');
    }

    public function edit(Promo $promo): View
    {
        return view('admin.promos.form', [
            'promo' => $promo,
            'products' => $this->availableProducts($promo),
            'settings' => StoreSetting::current(),
        ]);
    }

    public function update(Request $request, Promo $promo): RedirectResponse
    {
        $promo->update($this->validatedData($request, $promo));

        return redirect()->route('admin.promos.index')
            ->with('success', 'Promo berhasil diperbarui.');
    }

    public function destroy(Promo $promo): RedirectResponse
    {
        $promo->delete();

        return redirect()->route('admin.promos.index')
            ->with('success', 'Promo berhasil dihapus.');
    }

    /**
     * @return Collection<int, Product>
     */
    private function availableProducts(?Promo $promo = null): Collection
    {
        return Product::query()
            ->where(function (Builder $query) use ($promo): void {
                $query->whereDoesntHave('promo');

                if ($promo !== null) {
                    $query->orWhereKey($promo->product_id);
                }
            })
            ->orderBy('nama')
            ->get();
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedData(Request $request, ?Promo $promo = null): array
    {
        $productRule = Rule::unique('promos', 'product_id');

        if ($promo !== null) {
            $productRule->ignore($promo);
        }

        return $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id', $productRule],
            'nama' => ['required', 'string', 'max:255'],
            'persentase_diskon' => ['required', 'integer', 'min:1', 'max:100'],
            'mulai_pada' => ['required', 'date'],
            'berakhir_pada' => ['required', 'date', 'after_or_equal:mulai_pada'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);
    }
}
