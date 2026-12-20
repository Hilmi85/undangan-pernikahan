@php
    $mediaDisk = Storage::disk((string) config('invitation-media.disk', 'public'));
@endphp

<section class="{{ $sectionClass }}" id="galeri" aria-labelledby="gallery-title">
    <div class="{{ $contentClass }}" data-reveal-group>
        <p class="eyebrow" data-reveal="up">Momen pilihan</p>
        <h2 id="gallery-title" data-reveal="up">Galeri foto</h2>
        <div class="gallery-grid {{ $gridClass }}" data-reveal-group>
            @foreach ($invitation->media as $media)
                @php
                    $imageUrl = $mediaDisk->url($media->path);
                    $srcset = collect($media->responsive_variants ?? [])
                        ->map(fn (array $variant): string => $mediaDisk->url($variant['path']).' '.$variant['width'].'w')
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
