<div class="theme-layout theme-pixel">
    <section class="pixel-hero" aria-labelledby="invitation-title">
        <div class="pixel-stars" aria-hidden="true"><span></span><span></span><span></span><span></span><span></span><span></span></div>
        <div class="pixel-scan" aria-hidden="true"></div>
        <div class="pixel-hero-inner">
            <p class="pixel-kicker"><span class="pixel-heart" aria-hidden="true"></span> Undangan pernikahan · mode 2 pemain</p>
            <h1 id="invitation-title">
                <span>{{ $invitation->bride_name }}</span>
                <span class="pixel-amp">&amp;</span>
                <span>{{ $invitation->groom_name }}</span>
            </h1>
            @if ($invitation->wedding_date)
                <p class="pixel-date"><span>Tanggal</span><time datetime="{{ $invitation->wedding_date->format('Y-m-d') }}">{{ $invitation->wedding_date->format('d.m.Y') }}</time></p>
            @elseif ($preview)
                <p class="pixel-date"><span>Tanggal</span><span class="preview-placeholder">Tanggal pernikahan belum diisi.</span></p>
            @endif
            @if (in_array('events', $invitation->sections ?? [], true))
                <a class="button pixel-button" href="#acara">Mulai petualangan <span aria-hidden="true">▶</span></a>
            @endif
        </div>
    </section>

    @if (in_array('story', $invitation->sections ?? [], true))
        <section class="pixel-story" id="cerita" aria-labelledby="story-title">
            <div class="section-wrap pixel-story-frame" data-reveal-group>
                <p class="pixel-level" data-reveal="up">Level 01 · Cerita</p>
                <h2 id="story-title" data-reveal="up">Dua pemain, satu tim.</h2>
                @if ($invitation->welcome_message)<p class="intro-copy pixel-copy" data-reveal="up">{{ $invitation->welcome_message }}</p>@endif
                @include('invitations.shared.parents', ['invitation' => $invitation, 'className' => 'parent-names pixel-parents'])
            </div>
        </section>
    @endif

    @if (in_array('events', $invitation->sections ?? [], true))
        <section class="pixel-events" id="acara" aria-labelledby="event-title">
            <div class="section-wrap">
                <div class="pixel-heading" data-reveal-group>
                    <p class="pixel-level" data-reveal="up">Level 02 · Acara</p>
                    <h2 id="event-title" data-reveal="up">Rangkaian acara</h2>
                </div>
                @if ($invitation->events->isEmpty())
                    <p class="event-note pixel-event-note" data-reveal="up">Informasi acara akan segera diperbarui.</p>
                @else
                    <div class="pixel-event-grid" data-reveal-group>
                        @foreach ($invitation->events as $event)
                            <article class="pixel-event-card" data-reveal="up">
                                <p class="pixel-stage">Stage {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</p>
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
            'sectionClass' => 'pixel-gallery',
            'contentClass' => 'section-wrap',
            'gridClass' => 'pixel-gallery-grid',
            'itemClass' => 'pixel-gallery-item',
            'imageSizes' => '(max-width: 640px) 50vw, 33vw',
        ])
    @endif

    <section class="pixel-closing" aria-labelledby="closing-title">
        <div class="section-wrap pixel-closing-inner" data-reveal-group>
            <p class="pixel-level" data-reveal="up">Level 03 · Penutup</p>
            <h2 id="closing-title" data-reveal="up">Sampai jumpa di hari bahagia.</h2>
            @if ($invitation->closing_message)<p class="signature" data-reveal="up">{{ $invitation->closing_message }}</p>@endif
            @if ($invitation->thank_you_message)<p data-reveal="up">{{ $invitation->thank_you_message }}</p>@else<p data-reveal="up">Terima kasih atas doa dan restu yang diberikan.</p>@endif
        </div>
    </section>
</div>
