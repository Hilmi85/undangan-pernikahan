@if ($paginator->hasPages())
    <nav class="pagination-nav" aria-label="Navigasi halaman undangan">
        <p class="pagination-summary">Menampilkan <strong>{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }}</strong> dari <strong>{{ $paginator->total() }}</strong> undangan</p>
        <div class="pagination-controls">
            @if ($paginator->onFirstPage())
                <span class="pagination-direction is-disabled" aria-disabled="true">Sebelumnya</span>
            @else
                <a class="pagination-direction" href="{{ $paginator->previousPageUrl() }}" rel="prev">Sebelumnya</a>
            @endif

            <span class="pagination-page-links">
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span class="pagination-ellipsis" aria-hidden="true">{{ $element }}</span>
                    @elseif (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page === $paginator->currentPage())
                                <span class="pagination-page is-current" aria-current="page" aria-label="Halaman {{ $page }}">{{ $page }}</span>
                            @else
                                <a class="pagination-page" href="{{ $url }}" aria-label="Halaman {{ $page }}">{{ $page }}</a>
                            @endif
                        @endforeach
                    @endif
                @endforeach
            </span>

            @if ($paginator->hasMorePages())
                <a class="pagination-direction" href="{{ $paginator->nextPageUrl() }}" rel="next">Berikutnya</a>
            @else
                <span class="pagination-direction is-disabled" aria-disabled="true">Berikutnya</span>
            @endif
        </div>
    </nav>
@endif
