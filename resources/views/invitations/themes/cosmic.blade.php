<div class="theme-layout theme-cosmic">
    <section class="cosmic-hero" aria-labelledby="invitation-title">
        <div class="cosmic-stars" aria-hidden="true"></div>
        <div class="cosmic-orbit" aria-hidden="true"><span class="cosmic-planet"></span></div>
        <div class="cosmic-hero-inner">
            <p class="cosmic-kicker">Undangan pernikahan · di bawah langit malam</p>
            <h1 id="invitation-title">
                <span>{{ $invitation->bride_name }}</span>
                <span class="cosmic-amp">&amp;</span>
                <span>{{ $invitation->groom_name }}</span>
            </h1>
            @if ($invitation->wedding_date)
                <p class="cosmic-date"><time datetime="{{ $invitation->wedding_date->format('Y-m-d') }}">{{ $invitation->wedding_date->format('d.m.Y') }}</time></p>
            @elseif ($preview)
                <p class="cosmic-date preview-placeholder">Tanggal pernikahan belum diisi.</p>
            @endif
            @if (in_array('events', $invitation->sections ?? [], true))
                <a class="button cosmic-button" href="#acara">Jelajahi acara <span aria-hidden="true">↓</span></a>
            @endif
        </div>
    </section>

    @if (in_array('story', $invitation->sections ?? [], true))
        <section class="cosmic-story" id="cerita" aria-labelledby="story-title">
            <div class="section-wrap cosmic-story-inner" data-reveal-group>
                <p class="cosmic-label" data-reveal="up">Cerita kami</p>
                <h2 id="story-title" data-reveal="up">Dua orbit yang bertemu.</h2>
                @if ($invitation->welcome_message)<p class="intro-copy cosmic-copy" data-reveal="up">{{ $invitation->welcome_message }}</p>@endif
                @include('invitations.shared.parents', ['invitation' => $invitation, 'className' => 'parent-names cosmic-parents'])
            </div>
        </section>
    @endif

    @if (in_array('events', $invitation->sections ?? [], true))
        <section class="cosmic-events" id="acara" aria-labelledby="event-title">
            <div class="section-wrap">
                <div class="cosmic-heading" data-reveal-group>
                    <p class="cosmic-label" data-reveal="up">Waktu &amp; tempat</p>
                    <h2 id="event-title" data-reveal="up">Rangkaian acara</h2>
                </div>
                @if ($invitation->events->isEmpty())
                    <p class="event-note cosmic-event-note" data-reveal="up">Informasi acara akan segera diperbarui.</p>
                @else
                    <div class="cosmic-event-grid" data-reveal-group>
                        @foreach ($invitation->events as $event)
                            <article class="cosmic-event-card" data-reveal="up">
                                <span class="cosmic-event-number" aria-hidden="true">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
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
            'sectionClass' => 'cosmic-gallery',
            'contentClass' => 'section-wrap',
            'gridClass' => 'cosmic-gallery-grid',
            'itemClass' => 'cosmic-gallery-item',
            'imageSizes' => '(max-width: 640px) 50vw, 33vw',
        ])
    @endif

    <section class="cosmic-closing" aria-labelledby="closing-title">
        <div class="section-wrap cosmic-closing-inner" data-reveal-group>
            <p class="cosmic-label" data-reveal="up">Sampai bertemu</p>
            <h2 id="closing-title" data-reveal="up">Terima kasih telah menjadi bintang di cerita kami.</h2>
            @if ($invitation->closing_message)<p class="signature" data-reveal="up">{{ $invitation->closing_message }}</p>@endif
            @if ($invitation->thank_you_message)<p data-reveal="up">{{ $invitation->thank_you_message }}</p>@else<p data-reveal="up">Terima kasih atas doa dan restu yang diberikan.</p>@endif
        </div>
    </section>
</div>
