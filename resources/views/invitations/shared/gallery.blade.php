@php
    $mediaDisk = Storage::disk((string) config('invitation-media.disk', 'public'));
    $resolveImageUrl = static function (string $path) use ($mediaDisk): string {
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '//')) {
            return $path;
        }

        return $mediaDisk->url($path);
    };
@endphp

<section class="{{ $sectionClass }}" id="galeri" aria-labelledby="gallery-title">
    <div class="{{ $contentClass }}" data-reveal-group>
        <p class="eyebrow" data-reveal="up">Momen pilihan</p>
        <h2 id="gallery-title" data-reveal="up">Galeri foto</h2>
        <div class="gallery-grid {{ $gridClass }}" data-reveal-group>
            @foreach ($invitation->media as $media)
                @php
                    $imageUrl = $resolveImageUrl((string) $media->path);
                    $srcset = collect($media->responsive_variants ?? [])
                        ->map(fn (array $variant): string => $resolveImageUrl((string) $variant['path']).' '.$variant['width'].'w')
                        ->push($imageUrl.' '.$media->width.'w')
                        ->implode(', ');
                @endphp
                <figure class="{{ $itemClass }}" data-reveal="zoom">
                    <img
                        src="{{ $imageUrl }}"
                        srcset="{{ $srcset }}"
                        sizes="{{ $imageSizes }}"
                        width="{{ $media->width }}"
                        height="{{ $media->height }}"
                        alt="{{ $media->alt_text }}"
                        loading="lazy"
                        decoding="async"
                    >
                </figure>
            @endforeach
        </div>
    </div>
</section>
