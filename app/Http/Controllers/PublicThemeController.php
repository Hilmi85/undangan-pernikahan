<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Models\InvitationMedia;
use App\Models\WeddingEvent;
use App\Support\InvitationThemePricing;
use App\Support\InvitationThemeRegistry;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PublicThemeController extends Controller
{
    public function index(Request $request, InvitationThemePricing $pricing): View
    {
        $themes = $pricing->catalog();
        $whatsappNumber = $this->adminWhatsAppNumber();

        foreach ($themes as $themeKey => $theme) {
            $themes[$themeKey]['order_url'] = $this->orderUrl($theme, $whatsappNumber);
            $themes[$themeKey]['demo_url'] = route('themes.demo', ['themeKey' => $themeKey, 'embed' => 1]);
        }

        $themesByCategory = collect($themes)->groupBy('category');
        $requestedCategory = $request->query('kategori');
        $activeCategory = is_string($requestedCategory)
            ? $themesByCategory->keys()->first(
                static fn (string $category): bool => Str::slug($category) === Str::slug($requestedCategory),
            )
            : null;

        return view('themes.index', [
            'themesByCategory' => $themesByCategory,
            'activeCategory' => $activeCategory,
        ]);
    }

    public function demo(
        Request $request,
        string $themeKey,
        InvitationThemeRegistry $themes,
    ): View {
        $theme = $themes->implemented()[$themeKey] ?? null;

        abort_if($theme === null, 404);

        return view('invitations.show', [
            'invitation' => $this->exampleInvitation(),
            'preview' => false,
            'isThemeDemo' => true,
            'isThemeDemoEmbed' => $request->boolean('embed'),
            'previewBackUrl' => route('themes.index'),
            'theme' => $theme,
        ]);
    }

    private function exampleInvitation(): Invitation
    {
        $invitation = new Invitation([
            'slug' => 'contoh-pratinjau-tema',
            'bride_name' => 'Nama Mempelai Wanita (contoh)',
            'groom_name' => 'Nama Mempelai Pria (contoh)',
            'bride_father_name' => 'Nama ayah mempelai wanita (contoh)',
            'bride_mother_name' => 'Nama ibu mempelai wanita (contoh)',
            'groom_father_name' => 'Nama ayah mempelai pria (contoh)',
            'groom_mother_name' => 'Nama ibu mempelai pria (contoh)',
            'welcome_message' => 'Contoh sambutan. Ganti bagian ini dengan cerita pasangan melalui editor undangan.',
            'sections' => ['story', 'events', 'gallery'],
            'closing_message' => 'Contoh pesan penutup pratinjau.',
            'thank_you_message' => 'Terima kasih atas doa dan restu yang diberikan.',
        ]);

        $invitation->setRelation('events', new EloquentCollection([
            new WeddingEvent([
                'event_type' => 'akad',
                'title' => 'Akad Nikah (contoh)',
                'venue_name' => 'Nama tempat acara (contoh)',
                'address' => 'Alamat acara akan ditampilkan di sini.',
                'sort_order' => 0,
            ]),
            new WeddingEvent([
                'event_type' => 'resepsi',
                'title' => 'Resepsi (contoh)',
                'venue_name' => 'Nama tempat acara (contoh)',
                'address' => 'Alamat acara akan ditampilkan di sini.',
                'sort_order' => 1,
            ]),
        ]));
        $invitation->setRelation('media', $this->exampleMedia());

        return $invitation;
    }

    private function exampleMedia(): EloquentCollection
    {
        $photos = [
            ['file' => 'prewedding-1.webp', 'width' => 735, 'height' => 920, 'alt' => 'Contoh foto pasangan mempelai dalam busana adat.'],
            ['file' => 'prewedding-2.webp', 'width' => 736, 'height' => 920, 'alt' => 'Contoh foto pasangan mempelai dengan buket bunga.'],
            ['file' => 'prewedding-3.webp', 'width' => 736, 'height' => 920, 'alt' => 'Contoh foto studio pasangan mempelai tersenyum.'],
            ['file' => 'prewedding-4.webp', 'width' => 720, 'height' => 870, 'alt' => 'Contoh foto prewedding hitam putih pasangan.'],
        ];

        return new EloquentCollection(array_map(
            static fn (array $photo, int $index): InvitationMedia => new InvitationMedia([
                'path' => asset('images/demo/'.$photo['file']),
                'responsive_variants' => [],
                'alt_text' => $photo['alt'],
                'width' => $photo['width'],
                'height' => $photo['height'],
                'sort_order' => $index,
            ]),
            $photos,
            array_keys($photos),
        ));
    }

    /** @param array<string, mixed> $theme */
    private function orderUrl(array $theme, string $whatsappNumber): ?string
    {
        if ($whatsappNumber === '') {
            return null;
        }

        $message = sprintf(
            'Hi Admin, saya ingin order undangan dengan tema ini: %s. Harga: %s.',
            $theme['name'],
            $theme['price_label'],
        );

        return 'https://wa.me/'.$whatsappNumber.'?text='.rawurlencode($message);
    }

    private function adminWhatsAppNumber(): string
    {
        $number = preg_replace('/\D+/', '', (string) config('services.whatsapp.admin_number', '')) ?? '';

        if (str_starts_with($number, '0')) {
            return '62'.substr($number, 1);
        }

        return $number;
    }
}
