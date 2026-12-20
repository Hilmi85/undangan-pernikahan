<div class="theme-layout theme-ocean">
    <section class="ocean-hero" aria-labelledby="invitation-title">
        <div class="ocean-bubbles" aria-hidden="true">
            <span></span><span></span><span></span><span></span><span></span><span></span>
        </div>
        <div class="ocean-hero-inner">
            <p class="ocean-kicker">Undangan pernikahan · dunia bawah laut</p>
            <h1 id="invitation-title">
                <span>{{ $invitation->bride_name }}</span>
                <span class="ocean-amp">&amp;</span>
                <span>{{ $invitation->groom_name }}</span>
            </h1>
            @if ($invitation->wedding_date)
                <p class="ocean-date"><time datetime="{{ $invitation->wedding_date->format('Y-m-d') }}">{{ $invitation->wedding_date->format('d.m.Y') }}</time></p>
            @elseif ($preview)
                <p class="ocean-date preview-placeholder">Tanggal pernikahan belum diisi.</p>
            @endif
            @if (in_array('events', $invitation->sections ?? [], true))
                <a class="button ocean-button" href="#acara">Selami acara <span aria-hidden="true">↓</span></a>
            @endif
        </div>
        <div class="ocean-wave" aria-hidden="true"></div>
    </section>

    @if (in_array('story', $invitation->sections ?? [], true))
        <section class="ocean-story" id="cerita" aria-labelledby="story-title">
            <div class="section-wrap ocean-story-inner" data-reveal-group>
                <p class="ocean-label" data-reveal="up">Cerita kami</p>
                <h2 id="story-title" data-reveal="up">Cinta yang tumbuh seperti ombak.</h2>
                @if ($invitation->welcome_message)<p class="intro-copy ocean-copy" data-reveal="up">{{ $invitation->welcome_message }}</p>@endif
                @include('invitations.shared.parents', ['invitation' => $invitation, 'className' => 'parent-names ocean-parents'])
            </div>
        </section>
    @endif

    @if (in_array('events', $invitation->sections ?? [], true))
        <section class="ocean-events" id="acara" aria-labelledby="event-title">
            <div class="section-wrap">
                <div class="ocean-heading" data-reveal-group>
                    <p class="ocean-label ocean-label-light" data-reveal="up">Waktu &amp; tempat</p>
                    <h2 id="event-title" data-reveal="up">Rangkaian acara</h2>
                </div>
                @if ($invitation->events->isEmpty())
                    <p class="event-note ocean-event-note" data-reveal="up">Informasi acara akan segera diperbarui.</p>
                @else
                    <div class="ocean-event-grid" data-reveal-group>
                        @foreach ($invitation->events as $event)
                            <article class="ocean-event-card" data-reveal="up">
                                <span class="ocean-event-bubble" aria-hidden="true">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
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
            'sectionClass' => 'ocean-gallery',
            'contentClass' => 'section-wrap',
            'gridClass' => 'ocean-gallery-grid',
            'itemClass' => 'ocean-gallery-item',
            'imageSizes' => '(max-width: 640px) 50vw, 33vw',
        ])
    @endif

    <section class="ocean-closing" aria-labelledby="closing-title">
        <div class="section-wrap ocean-closing-inner" data-reveal-group>
            <p class="ocean-label ocean-label-light" data-reveal="up">Sampai bertemu</p>
            <h2 id="closing-title" data-reveal="up">Terima kasih sudah menjadi bagian dari cerita kami.</h2>
            @if ($invitation->closing_message)<p class="signature" data-reveal="up">{{ $invitation->closing_message }}</p>@endif
            @if ($invitation->thank_you_message)<p data-reveal="up">{{ $invitation->thank_you_message }}</p>@else<p data-reveal="up">Terima kasih atas doa dan restu yang diberikan.</p>@endif
        </div>
    </section>
</div>
