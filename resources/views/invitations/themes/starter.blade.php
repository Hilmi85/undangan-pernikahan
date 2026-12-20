<div class="theme-layout theme-starter">
    <section class="hero" aria-labelledby="invitation-title">
        <div class="hero-ornament" aria-hidden="true"><span></span><span></span><span></span></div>
        <p class="eyebrow">Dengan penuh kebahagiaan</p>
        <h1 id="invitation-title">Undangan<br><em>Pernikahan</em></h1>
        <div class="hero-rule" aria-hidden="true"></div>
        <p class="couple-names">{{ $invitation->bride_name }} <span>&amp;</span><br>{{ $invitation->groom_name }}</p>
        @if ($invitation->wedding_date)
            <p class="event-date"><time datetime="{{ $invitation->wedding_date->format('Y-m-d') }}">{{ $invitation->wedding_date->format('d-m-Y') }}</time></p>
        @elseif ($preview)
            <p class="event-date preview-placeholder">Tanggal pernikahan belum diisi.</p>
        @endif
        @if (in_array('events', $invitation->sections ?? [], true))
            <a class="button button-light" href="#acara">Lihat detail acara <span aria-hidden="true">↓</span></a>
        @endif
    </section>

    @if (in_array('story', $invitation->sections ?? [], true))
        <section class="intro section-wrap" id="cerita" aria-labelledby="story-title" data-reveal-group>
            <p class="eyebrow" data-reveal="up">Sebuah awal yang baru</p>
            <h2 id="story-title" data-reveal="up">{{ $invitation->bride_name }} &amp; {{ $invitation->groom_name }}</h2>
            @if ($invitation->welcome_message)<p class="intro-copy" data-reveal="up">{{ $invitation->welcome_message }}</p>@endif
            @include('invitations.shared.parents', ['invitation' => $invitation, 'className' => 'parent-names'])
        </section>
    @endif

    @if (in_array('events', $invitation->sections ?? [], true))
        <section class="event-section" id="acara" aria-labelledby="event-title">
            <div class="section-wrap" data-reveal-group>
                <p class="eyebrow" data-reveal="up">Catat waktunya</p>
                <h2 id="event-title" data-reveal="up">Rangkaian acara</h2>
                @if ($invitation->events->isEmpty())
                    <p class="event-note" data-reveal="up">Informasi acara akan segera diperbarui.</p>
                @else
                    <div class="event-grid" data-reveal-group>
                        @foreach ($invitation->events as $event)
                            <article class="event-card" data-reveal="up">
                                <p class="event-number">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</p>
                                <h3>{{ $event->title }}</h3>
                                @if ($event->starts_at)<p><time datetime="{{ $event->starts_at->toAtomString() }}">{{ $event->starts_at->format('d-m-Y · H:i') }}</time></p>@endif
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
            'sectionClass' => 'gallery-section',
            'contentClass' => 'section-wrap',
            'gridClass' => 'gallery-grid-starter',
            'itemClass' => 'gallery-item',
            'imageSizes' => '(max-width: 600px) 50vw, 33vw',
        ])
    @endif

    <section class="closing section-wrap" aria-labelledby="closing-title" data-reveal-group>
        <p class="eyebrow" data-reveal="up">Kehadiran Anda adalah kebahagiaan bagi kami</p>
        <h2 id="closing-title" data-reveal="up">Sampai jumpa di hari bahagia.</h2>
        @if ($invitation->closing_message)<p class="signature" data-reveal="up">{{ $invitation->closing_message }}</p>@endif
        @if ($invitation->thank_you_message)<p data-reveal="up">{{ $invitation->thank_you_message }}</p>@else<p data-reveal="up">Terima kasih atas doa dan restu yang diberikan.</p>@endif
    </section>
</div>
