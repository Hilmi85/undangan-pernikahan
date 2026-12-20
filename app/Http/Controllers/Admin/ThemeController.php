<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Support\InvitationThemeRegistry;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ThemeController extends Controller
{
    public function index(Request $request, InvitationThemeRegistry $themes): View
    {
        $filters = $request->validate([
            'invitation' => ['nullable', 'integer', Rule::exists('invitations', 'id')],
            'category' => ['nullable', 'string', Rule::in($themes->categories())],
            'status' => ['nullable', 'string', Rule::in(['implemented', 'planned'])],
            'search' => ['nullable', 'string', 'max:120'],
        ]);

        $catalog = $themes->catalog();
        $searchTerm = mb_strtolower(trim($filters['search'] ?? ''));
        $filteredThemes = array_filter(
            $catalog,
            static function (array $theme, string $themeKey) use ($filters, $searchTerm): bool {
                if (isset($filters['category']) && $theme['category'] !== $filters['category']) {
                    return false;
                }

                if (isset($filters['status']) && $theme['status'] !== $filters['status']) {
                    return false;
                }

                if ($searchTerm === '') {
                    return true;
                }

                $searchableText = mb_strtolower(implode(' ', [
                    $themeKey,
                    $theme['name'],
                    $theme['category'],
                    $theme['description'],
                    $theme['visual_direction'],
                ]));

                return str_contains($searchableText, $searchTerm);
            },
            ARRAY_FILTER_USE_BOTH,
        );

        $invitations = Invitation::query()
            ->orderBy('slug')
            ->get(['id', 'slug', 'bride_name', 'groom_name', 'theme_key']);
        $selectedInvitation = isset($filters['invitation'])
            ? $invitations->firstWhere('id', (int) $filters['invitation'])
            : $invitations->first();

        return view('admin.themes.index', [
            'themesByCategory' => collect($filteredThemes)->groupBy('category', true),
            'filteredThemeCount' => count($filteredThemes),
            'totalThemeCount' => count($catalog),
            'implementedThemeCount' => count($themes->implemented()),
            'plannedThemeCount' => count($catalog) - count($themes->implemented()),
            'categories' => $themes->categories(),
            'filters' => [
                'invitation' => $selectedInvitation?->id ?? '',
                'category' => $filters['category'] ?? '',
                'status' => $filters['status'] ?? '',
                'search' => trim($filters['search'] ?? ''),
            ],
            'invitations' => $invitations,
            'selectedInvitation' => $selectedInvitation,
        ]);
    }
}
