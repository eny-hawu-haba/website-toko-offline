<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StoreSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class StoreSettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit', [
            'settings' => StoreSetting::current(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'store_name' => ['required', 'string', 'max:100'],
            'tagline' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:1000'],
            'operating_hours' => ['required', 'string', 'max:255'],
            'hero_eyebrow' => ['required', 'string', 'max:100'],
            'hero_title' => ['required', 'string', 'max:100'],
            'hero_highlight' => ['required', 'string', 'max:100'],
            'hero_description' => ['required', 'string', 'max:1000'],
            'promo_title' => ['required', 'string', 'max:255'],
            'promo_description' => ['required', 'string', 'max:1000'],
        ]);

        StoreSetting::current()->update($validated);

        return redirect()->route('admin.settings.edit')
            ->with('success', 'Pengaturan website berhasil disimpan.');
    }
}
