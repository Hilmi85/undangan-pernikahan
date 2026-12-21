<?php

namespace App\Support;

use App\Models\InvitationThemePrice;
use Illuminate\Support\Facades\DB;

class InvitationThemePricing
{
    public function __construct(private InvitationThemeRegistry $themes) {}

    /** @return array<string, array<string, mixed>> */
    public function catalog(): array
    {
        $themes = $this->themes->implemented();
        $storedPrices = InvitationThemePrice::query()
            ->whereIn('theme_key', array_keys($themes))
            ->get()
            ->keyBy('theme_key');
        $defaultPrices = config('invitation-theme-pricing.prices', []);
        $animatedThemeKeys = config('invitation-theme-pricing.animated_theme_keys', []);

        foreach ($themes as $themeKey => $theme) {
            $storedPrice = $storedPrices->get($themeKey);
            $defaultType = in_array($themeKey, $animatedThemeKeys, true) ? 'animated' : 'regular';
            $themeType = $storedPrice?->theme_type ?? $defaultType;
            $price = (int) ($storedPrice?->price ?? $defaultPrices[$themeType] ?? $defaultPrices['regular'] ?? 0);

            $themes[$themeKey] = array_merge($theme, [
                'theme_type' => $themeType,
                'theme_type_label' => $themeType === 'animated' ? 'Animasi' : 'Reguler',
                'price' => $price,
                'price_label' => 'Rp '.number_format($price, 0, ',', '.'),
            ]);
        }

        return $themes;
    }

    /** @param array<string, array{theme_type: string, price: int|string}> $themeValues */
    public function update(array $themeValues): void
    {
        DB::transaction(static function () use ($themeValues): void {
            foreach ($themeValues as $themeKey => $themeValue) {
                InvitationThemePrice::query()->updateOrCreate(
                    ['theme_key' => $themeKey],
                    [
                        'theme_type' => $themeValue['theme_type'],
                        'price' => (int) $themeValue['price'],
                    ],
                );
            }
        });
    }
}
