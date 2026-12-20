<div class="theme-layout theme-catalog-layout">
    <section class="catalog-hero" aria-labelledby="invitation-title">
        <div class="catalog-hero-content">
            <p class="catalog-kicker">{{ $theme['name'] }}</p>
            <p class="catalog-overline">Dengan penuh kebahagiaan</p>
            <h1 id="invitation-title" class="catalog-couple-name">
                <span>{{ $invitation->bride_name }}</span>
                <i aria-hidden="true">&amp;</i>
                <span>{{ $invitation->groom_name }}</span>
            </h1>
            <p class="catalog-date">
                @if ($invitation->wedding_date)
                    <time datetime="{{ $invitation->wedding_date->format('Y-m-d') }}">{{ $invitation->wedding_date->format('d F Y') }}</time>
                @elseif ($preview)
                    <span class="preview-placeholder">Tanggal pernikahan belum diisi.</span>
                @else
                    <span>Akan diumumkan</span>
                @endif
            </p>
            @if (in_array('events', $invitation->sections ?? [], true))
                <a class="catalog-hero-link" href="#acara">Lihat rangkaian acara <span aria-hidden="true">↓</span></a>
            @endif
        </div>
        <div class="catalog-hero-ornament" aria-hidden="true"><span></span><span></span><span></span></div>
    </section>

    @if (in_array('story', $invitation->sections ?? [], true))
        <section class="catalog-section catalog-story" id="cerita" aria-labelledby="story-title">
            <div class="catalog-section-inner" data-reveal-group>
                <p class="catalog-section-label" data-reveal="up">01 · Cerita</p>
                <h2 id="story-title" data-reveal="up">Sebuah cerita, dua keluarga.</h2>
                @if ($invitation->welcome_message)
                    <p class="catalog-copy" data-reveal="up">{{ $invitation->welcome_message }}</p>
                @endif
                @include('invitations.shared.parents', ['invitation' => $invitation, 'className' => 'parent-names catalog-parents'])
            </div>
        </section>
    @endif

    @if (in_array('events', $invitation->sections ?? [], true))
        <section class="catalog-section catalog-events" id="acara" aria-labelledby="event-title">
            <div class="catalog-section-inner">
                <p class="catalog-section-label" data-reveal="up">02 · Hari istimewa</p>
                <h2 id="event-title" data-reveal="up">Rangkaian acara</h2>
                @if ($invitation->events->isEmpty())
                    <p class="catalog-copy event-note" data-reveal="up">Informasi acara akan segera diperbarui.</p>
                @else
                    <div class="catalog-event-list" data-reveal-group>
                        @foreach ($invitation->events as $event)
                            <article class="catalog-event-card" data-reveal="up">
                                <span class="catalog-event-number">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                <div class="catalog-event-content">
                                    <h3>{{ $event->title }}</h3>
                                    @if ($event->starts_at)
                                        <p><time datetime="{{ $event->starts_at->toAtomString() }}">{{ $event->starts_at->format('d F Y · H:i') }}</time></p>
                                    @endif
                                    @if ($event->ends_at)
                                        <p>Sampai <time datetime="{{ $event->ends_at->toAtomString() }}">{{ $event->ends_at->format('H:i') }}</time></p>
                                    @endif
                                    @include('invitations.shared.event-venue', ['event' => $event])
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    @endif

    @if (in_array('gallery', $invitation->sections ?? [], true) && $invitation->media->isNotEmpty())
        @include('invitations.shared.gallery', [
            'invitation' => $invitation,
            'sectionClass' => 'catalog-section catalog-gallery',
            'contentClass' => 'catalog-section-inner',
            'gridClass' => 'catalog-gallery-grid',
            'itemClass' => 'catalog-gallery-item',
            'imageSizes' => '(max-width: 640px) 50vw, 33vw',
        ])
    @endif

    <section class="catalog-section catalog-closing" aria-labelledby="closing-title">
        <div class="catalog-section-inner" data-reveal-group>
            <p class="catalog-section-label" data-reveal="up">03 · Penutup</p>
            <h2 id="closing-title" data-reveal="up">Sampai jumpa di hari bahagia.</h2>
            @if ($invitation->closing_message)
                <p class="catalog-signature" data-reveal="up">{{ $invitation->closing_message }}</p>
            @endif
            @if ($invitation->thank_you_message)
                <p class="catalog-copy" data-reveal="up">{{ $invitation->thank_you_message }}</p>
            @else
                <p class="catalog-copy" data-reveal="up">Terima kasih atas doa dan kehadiran Anda.</p>
            @endif
        </div>
    </section>
</div>
