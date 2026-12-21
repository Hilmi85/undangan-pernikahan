<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\InvitationThemePricing;
use App\Support\InvitationThemeRegistry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ThemePricingController extends Controller
{
    public function edit(InvitationThemePricing $pricing): View
    {
        return view('admin.themes.pricing', [
            'themesByCategory' => collect($pricing->catalog())->groupBy('category'),
        ]);
    }

    public function update(
        Request $request,
        InvitationThemePricing $pricing,
        InvitationThemeRegistry $themes,
    ): RedirectResponse {
        $themeKeys = array_keys($themes->implemented());
        $rules = [
            'themes' => ['required', 'array:'.implode(',', $themeKeys)],
        ];

        foreach ($themeKeys as $themeKey) {
            $rules['themes.'.$themeKey] = ['required', 'array:theme_type,price'];
            $rules['themes.'.$themeKey.'.theme_type'] = ['required', 'string', Rule::in(['regular', 'animated'])];
            $rules['themes.'.$themeKey.'.price'] = ['required', 'integer', 'min:0', 'max:1000000000'];
        }

        $validated = $request->validate($rules);
        $pricing->update($validated['themes']);

        return redirect()
            ->route('admin.themes.pricing.edit')
            ->with('status', 'Tipe dan harga tema berhasil disimpan.');
    }
}
