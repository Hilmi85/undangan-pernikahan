<div class="theme-layout theme-sakura">
    <section class="sakura-hero" aria-labelledby="invitation-title">
        <div class="sakura-petals" aria-hidden="true"><span></span><span></span><span></span><span></span><span></span><span></span></div>
        <div class="sakura-sun" aria-hidden="true"></div>
        <div class="sakura-blossom" aria-hidden="true"><span></span><span></span><span></span><span></span><span></span></div>
        <div class="sakura-hero-inner">
            <p class="sakura-kicker">Undangan pernikahan · musim bunga sakura</p>
            <h1 id="invitation-title">
                <span>{{ $invitation->bride_name }}</span>
                <span class="sakura-amp">&amp;</span>
                <span>{{ $invitation->groom_name }}</span>
            </h1>
            @if ($invitation->wedding_date)
                <p class="sakura-date"><time datetime="{{ $invitation->wedding_date->format('Y-m-d') }}">{{ $invitation->wedding_date->format('Y-m-d') }}</time></p>
            @elseif ($preview)
                <p class="sakura-date preview-placeholder">Tanggal pernikahan belum diisi.</p>
            @endif
            @if (in_array('events', $invitation->sections ?? [], true))
                <a class="button sakura-button" href="#acara">Lihat acara <span aria-hidden="true">↓</span></a>
            @endif
        </div>
    </section>

    @if (in_array('story', $invitation->sections ?? [], true))
        <section class="sakura-story" id="cerita" aria-labelledby="story-title">
            <div class="section-wrap sakura-story-inner" data-reveal-group>
                <p class="sakura-label" data-reveal="up">Cerita kami</p>
                <h2 id="story-title" data-reveal="up">Bermekaran di waktu yang tepat.</h2>
                @if ($invitation->welcome_message)<p class="intro-copy sakura-copy" data-reveal="up">{{ $invitation->welcome_message }}</p>@endif
                @include('invitations.shared.parents', ['invitation' => $invitation, 'className' => 'parent-names sakura-parents'])
            </div>
        </section>
    @endif

    @if (in_array('events', $invitation->sections ?? [], true))
        <section class="sakura-events" id="acara" aria-labelledby="event-title">
            <div class="section-wrap">
                <div class="sakura-heading" data-reveal-group>
                    <p class="sakura-label" data-reveal="up">Waktu &amp; tempat</p>
                    <h2 id="event-title" data-reveal="up">Rangkaian acara</h2>
                </div>
                @if ($invitation->events->isEmpty())
                    <p class="event-note sakura-event-note" data-reveal="up">Informasi acara akan segera diperbarui.</p>
                @else
                    <div class="sakura-event-grid" data-reveal-group>
                        @foreach ($invitation->events as $event)
                            <article class="sakura-event-card" data-reveal="up">
                                <span class="sakura-event-number" aria-hidden="true">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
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
            'sectionClass' => 'sakura-gallery',
            'contentClass' => 'section-wrap',
            'gridClass' => 'sakura-gallery-grid',
            'itemClass' => 'sakura-gallery-item',
            'imageSizes' => '(max-width: 640px) 50vw, 50vw',
        ])
    @endif

    <section class="sakura-closing" aria-labelledby="closing-title">
        <div class="section-wrap sakura-closing-inner" data-reveal-group>
            <p class="sakura-label sakura-label-light" data-reveal="up">Sampai bertemu</p>
            <h2 id="closing-title" data-reveal="up">Terima kasih telah mekar bersama kami.</h2>
            @if ($invitation->closing_message)<p class="signature" data-reveal="up">{{ $invitation->closing_message }}</p>@endif
            @if ($invitation->thank_you_message)<p data-reveal="up">{{ $invitation->thank_you_message }}</p>@else<p data-reveal="up">Terima kasih atas doa dan restu yang diberikan.</p>@endif
        </div>
    </section>
</div>
