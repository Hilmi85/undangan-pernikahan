<?php

namespace App\Support;

use LogicException;

class InvitationThemeRegistry
{
    /** @return array<string, array<string, mixed>> */
    public function catalog(): array
    {
        $themes = config('invitation-themes.themes', []);

        foreach ($themes as $key => $theme) {
            $themes[$key]['key'] = $key;
        }

        return $themes;
    }

    /** @return array<string, array<string, mixed>> */
    public function implemented(): array
    {
        return array_filter(
            $this->catalog(),
            static fn (array $theme): bool => ($theme['status'] ?? null) === 'implemented',
        );
    }

    /** @return list<string> */
    public function categories(): array
    {
        return array_values(array_unique(array_map(
            static fn (array $theme): string => $theme['category'],
            $this->catalog(),
        )));
    }

    /** @return array<string, mixed>|null */
    public function find(string $key): ?array
    {
        return $this->catalog()[$key] ?? null;
    }

    /** @return array<string, mixed> */
    public function resolve(?string $key): array
    {
        $theme = $key === null ? null : $this->find($key);

        if (($theme['status'] ?? null) === 'implemented') {
            return $theme;
        }

        $defaultKey = (string) config('invitation-themes.default', 'starter');
        $defaultTheme = $this->find($defaultKey);

        if (($defaultTheme['status'] ?? null) !== 'implemented') {
            throw new LogicException('Tema default aplikasi harus berstatus implemented.');
        }

        return $defaultTheme;
    }
}
