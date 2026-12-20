<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SaveInvitationRequest;
use App\Models\Invitation;
use App\Models\WeddingEvent;
use App\Support\InvitationMediaStorage;
use App\Support\InvitationThemeRegistry;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InvitationController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:120'],
            'status' => ['nullable', 'in:draft,published'],
            'sort' => ['nullable', Rule::in(['updated_desc', 'updated_asc', 'couple_asc'])],
        ]);
        $search = trim($filters['search'] ?? '');
        $sort = $filters['sort'] ?? 'updated_desc';

        $invitationQuery = Invitation::query()
            ->withCount('events')
            ->when($filters['status'] ?? null, function (Builder $query, string $status): void {
                $query->where('status', $status);
            })
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $searchQuery) use ($search): void {
                    $searchQuery
                        ->where('slug', 'like', "%{$search}%")
                        ->orWhere('client_name', 'like', "%{$search}%")
                        ->orWhere('bride_name', 'like', "%{$search}%")
                        ->orWhere('groom_name', 'like', "%{$search}%");
                });
            });

        if ($sort === 'couple_asc') {
            $invitationQuery->orderBy('bride_name')->orderBy('groom_name')->orderBy('id');
        } elseif ($sort === 'updated_asc') {
            $invitationQuery->orderBy('updated_at')->orderBy('id');
        } else {
            $invitationQuery->latest('updated_at')->orderByDesc('id');
        }

        $invitations = $invitationQuery->paginate(12)->withQueryString();

        return view('admin.invitations.index', [
            'invitations' => $invitations,
            'search' => $search,
            'status' => $filters['status'] ?? '',
            'sort' => $sort,
            'totalInvitations' => Invitation::query()->count(),
            'publishedInvitations' => Invitation::query()->where('status', Invitation::STATUS_PUBLISHED)->count(),
            'draftInvitations' => Invitation::query()->where('status', Invitation::STATUS_DRAFT)->count(),
        ]);
    }

    public function create(Request $request, InvitationThemeRegistry $themes): View
    {
        $implementedThemes = $themes->implemented();
        $invitation = new Invitation([
            'theme_key' => Invitation::STARTER_THEME,
            'sections' => Invitation::ALLOWED_SECTIONS,
        ]);

        return view('admin.invitations.create', [
            'invitation' => $invitation,
            'themes' => $implementedThemes,
            'selectedThemeKey' => $this->selectedThemeKey($request, $implementedThemes, Invitation::STARTER_THEME),
        ]);
    }

    public function store(SaveInvitationRequest $request): RedirectResponse
    {
        $invitation = new Invitation;
        $this->persist($invitation, $request->validated());

        return redirect()
            ->route('admin.invitations.index')
            ->with('status', 'Undangan berhasil dibuat sebagai draft.');
    }

    public function edit(Request $request, Invitation $invitation, InvitationThemeRegistry $themes): View
    {
        $implementedThemes = $themes->implemented();
        $fallbackThemeKey = array_key_exists($invitation->theme_key, $implementedThemes)
            ? $invitation->theme_key
            : Invitation::STARTER_THEME;

        return view('admin.invitations.edit', [
            'invitation' => $invitation->load(['events', 'media']),
            'themes' => $implementedThemes,
            'selectedThemeKey' => $this->selectedThemeKey($request, $implementedThemes, $fallbackThemeKey),
        ]);
    }

    public function update(SaveInvitationRequest $request, Invitation $invitation): RedirectResponse
    {
        $this->persist($invitation, $request->validated());

        return redirect()
            ->route('admin.invitations.index')
            ->with('status', 'Perubahan undangan berhasil disimpan.');
    }

    public function destroy(Invitation $invitation, InvitationMediaStorage $mediaStorage): RedirectResponse
    {
        $mediaFiles = $invitation->media()->get();
        $invitation->delete();

        foreach ($mediaFiles as $media) {
            $mediaStorage->delete($media);
        }

        return redirect()
            ->route('admin.invitations.index')
            ->with('status', 'Undangan berhasil dihapus.');
    }

    public function publish(Invitation $invitation): RedirectResponse
    {
        if (in_array('events', $invitation->sections ?? [], true) && ! $invitation->events()->exists()) {
            return back()->withErrors([
                'publish' => 'Tambahkan setidaknya satu acara atau nonaktifkan bagian acara sebelum menerbitkan undangan.',
            ]);
        }

        $invitation->forceFill([
            'status' => Invitation::STATUS_PUBLISHED,
            'published_at' => $invitation->published_at ?? now(),
        ])->save();

        return back()->with('status', 'Undangan berhasil diterbitkan.');
    }

    public function unpublish(Invitation $invitation): RedirectResponse
    {
        $invitation->forceFill([
            'status' => Invitation::STATUS_DRAFT,
            'published_at' => null,
        ])->save();

        return back()->with('status', 'Publikasi undangan dibatalkan.');
    }

    public function preview(Request $request, Invitation $invitation, InvitationThemeRegistry $themes): View
    {
        $data = $request->validate([
            'theme' => ['nullable', 'string', Rule::in(array_keys($themes->implemented()))],
        ]);
        $themeKey = $data['theme'] ?? $invitation->theme_key;

        $invitation = $invitation->load(['events', 'media']);
        $previewInvitation = $this->previewWithExampleData($invitation);
        $isThemeCatalogPreview = isset($data['theme']);

        return view('invitations.show', [
            'invitation' => $previewInvitation,
            'preview' => true,
            'previewBackUrl' => $isThemeCatalogPreview
                ? route('admin.themes.index', ['invitation' => $invitation])
                : route('admin.invitations.edit', $invitation),
            'theme' => $themes->resolve($themeKey),
        ]);
    }

    private function previewWithExampleData(Invitation $invitation): Invitation
    {
        $previewInvitation = clone $invitation;
        $sections = $previewInvitation->sections ?? [];
        $exampleFields = [
            'bride_name' => 'Nama Mempelai Wanita (contoh)',
            'groom_name' => 'Nama Mempelai Pria (contoh)',
        ];

        if (in_array('story', $sections, true)) {
            $exampleFields = array_merge($exampleFields, [
                'welcome_message' => 'Contoh sambutan pratinjau. Lengkapi teks ini melalui editor undangan.',
                'bride_father_name' => 'Nama ayah mempelai wanita (contoh)',
                'bride_mother_name' => 'Nama ibu mempelai wanita (contoh)',
                'groom_father_name' => 'Nama ayah mempelai pria (contoh)',
                'groom_mother_name' => 'Nama ibu mempelai pria (contoh)',
            ]);
        }

        $exampleFields['closing_message'] = 'Contoh pesan penutup pratinjau.';

        foreach ($exampleFields as $attribute => $exampleValue) {
            if (blank($previewInvitation->getAttribute($attribute))) {
                $previewInvitation->setAttribute($attribute, $exampleValue);
            }
        }

        if (in_array('events', $sections, true) && $previewInvitation->events->isEmpty()) {
            $previewInvitation->setRelation('events', new EloquentCollection([
                new WeddingEvent([
                    'event_type' => 'akad',
                    'title' => 'Akad Nikah (contoh)',
                    'venue_name' => 'Nama tempat akad',
                    'address' => 'Alamat akad akan ditambahkan',
                    'sort_order' => 0,
                ]),
                new WeddingEvent([
                    'event_type' => 'resepsi',
                    'title' => 'Resepsi (contoh)',
                    'venue_name' => 'Nama tempat resepsi',
                    'address' => 'Alamat resepsi akan ditambahkan',
                    'sort_order' => 1,
                ]),
            ]));
        }

        return $previewInvitation;
    }

    /** @param array<string, mixed> $data */
    private function persist(Invitation $invitation, array $data): void
    {
        $eventData = $data['events'] ?? [];
        unset($data['events']);
        $data['sections'] = array_values(array_intersect(
            $data['sections'] ?? [],
            Invitation::ALLOWED_SECTIONS,
        ));

        DB::transaction(function () use ($data, $eventData, $invitation): void {
            $invitation->fill($data);
            $invitation->save();

            foreach (['akad', 'resepsi'] as $sortOrder => $eventType) {
                $fields = $eventData[$eventType] ?? [];
                $hasDetails = collect($fields)->contains(static fn ($value): bool => filled($value));

                if (! $hasDetails) {
                    $invitation->events()->where('event_type', $eventType)->delete();

                    continue;
                }

                $invitation->events()->updateOrCreate(
                    ['event_type' => $eventType],
                    array_merge($fields, [
                        'title' => filled($fields['title'] ?? null)
                            ? $fields['title']
                            : ($eventType === 'akad' ? 'Akad Nikah' : 'Resepsi'),
                        'sort_order' => $sortOrder,
                    ]),
                );
            }
        });
    }

    /** @param array<string, array<string, mixed>> $implementedThemes */
    private function selectedThemeKey(Request $request, array $implementedThemes, string $fallbackThemeKey): string
    {
        $requestedThemeKey = $request->query('theme');

        if (is_string($requestedThemeKey) && array_key_exists($requestedThemeKey, $implementedThemes)) {
            return $requestedThemeKey;
        }

        return $fallbackThemeKey;
    }
}
