<div class="theme-layout theme-comic">
    <section class="comic-hero" aria-labelledby="invitation-title">
        <div class="comic-halftone" aria-hidden="true"></div>
        <div class="comic-burst" aria-hidden="true"></div>
        <div class="comic-hero-inner">
            <p class="comic-kicker"><span>Edisi spesial</span> Undangan pernikahan</p>
            <div class="comic-panel">
                <p class="comic-speech" aria-hidden="true">Kabar bahagia!</p>
                <h1 id="invitation-title">
                    <span class="comic-name comic-name-bride">{{ $invitation->bride_name }}</span>
                    <span class="comic-amp">&amp;</span>
                    <span class="comic-name comic-name-groom">{{ $invitation->groom_name }}</span>
                </h1>
            </div>
            <div class="comic-caption">
                @if ($invitation->wedding_date)
                    <p><span>Tanggal</span><time datetime="{{ $invitation->wedding_date->format('Y-m-d') }}">{{ $invitation->wedding_date->format('d.m.Y') }}</time></p>
                @elseif ($preview)
                    <p><span>Tanggal</span><span class="preview-placeholder">Tanggal pernikahan belum diisi.</span></p>
                @endif
                @if (in_array('events', $invitation->sections ?? [], true))
                    <a class="button comic-button" href="#acara">Lihat acara <span aria-hidden="true">!</span></a>
                @endif
            </div>
        </div>
    </section>

    @if (in_array('story', $invitation->sections ?? [], true))
        <section class="comic-story" id="cerita" aria-labelledby="story-title">
            <div class="comic-wrap comic-story-panel" data-reveal-group>
                <p class="comic-label" data-reveal="up">01 · Cerita</p>
                <h2 id="story-title" data-reveal="up">Petualangan baru dimulai di sini.</h2>
                @if ($invitation->welcome_message)<p class="comic-copy" data-reveal="up">{{ $invitation->welcome_message }}</p>@endif
                @include('invitations.shared.parents', ['invitation' => $invitation, 'className' => 'parent-names comic-parents'])
            </div>
        </section>
    @endif

    @if (in_array('events', $invitation->sections ?? [], true))
        <section class="comic-events" id="acara" aria-labelledby="event-title">
            <div class="comic-wrap">
                <div class="comic-heading" data-reveal-group>
                    <p class="comic-label" data-reveal="up">02 · Acara</p>
                    <h2 id="event-title" data-reveal="up">Catat waktunya, pahlawan!</h2>
                </div>
                @if ($invitation->events->isEmpty())
                    <p class="event-note comic-event-note" data-reveal="up">Informasi acara akan segera diperbarui.</p>
                @else
                    <div class="comic-event-grid" data-reveal-group>
                        @foreach ($invitation->events as $event)
                            <article class="comic-event-card" data-reveal="zoom">
                                <span class="comic-event-number">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                <h3>{{ $event->title }}</h3>
                                @if ($event->starts_at)<p><time datetime="{{ $event->starts_at->toAtomString() }}">{{ $event->starts_at->format('d.m.Y · H:i') }}</time></p>@endif
                                @if ($event->ends_at)<p>Sampai <time datetime="{{ $event->ends_at->toAtomString() }}">{{ $event->ends_at->format('H:i') }}</time></p>@endif
                                @include('invitations.shared.event-venue', ['event' => $event])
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
            'sectionClass' => 'comic-gallery',
            'contentClass' => 'comic-wrap',
            'gridClass' => 'comic-gallery-grid',
            'itemClass' => 'comic-gallery-item',
            'imageSizes' => '(max-width: 640px) 50vw, 33vw',
        ])
    @endif

    <section class="comic-closing" aria-labelledby="closing-title">
        <div class="comic-wrap comic-closing-panel" data-reveal-group>
            <p class="comic-label" data-reveal="up">03 · Penutup</p>
            <h2 id="closing-title" data-reveal="up">Sampai berjumpa di hari bahagia!</h2>
            @if ($invitation->closing_message)<p class="signature" data-reveal="up">{{ $invitation->closing_message }}</p>@endif
            @if ($invitation->thank_you_message)<p data-reveal="up">{{ $invitation->thank_you_message }}</p>@else<p data-reveal="up">Terima kasih atas doa dan restu yang diberikan.</p>@endif
        </div>
    </section>
</div>
