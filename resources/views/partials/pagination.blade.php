@if ($paginator->hasPages())
    <nav class="flex flex-wrap items-center justify-between gap-3" aria-label="Halaman">
        <p class="text-sm text-graphite">Menampilkan <span class="num">{{ $paginator->firstItem() }}</span> sampai <span class="num">{{ $paginator->lastItem() }}</span> dari <span class="num">{{ $paginator->total() }}</span></p>
        <div class="flex flex-wrap gap-2">
            @if ($paginator->onFirstPage())
                <span class="btn btn-sm" aria-disabled="true">Sebelumnya</span>
            @else
                <a class="btn btn-sm" href="{{ $paginator->previousPageUrl() }}" rel="prev">Sebelumnya</a>
            @endif
            @foreach ($elements as $element)
                @if (is_string($element))<span class="btn btn-sm" aria-disabled="true">{{ $element }}</span>@endif
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="btn btn-sm btn-dark num" aria-current="page">{{ $page }}</span>
                        @else
                            <a class="btn btn-sm num" href="{{ $url }}" aria-label="Halaman {{ $page }}">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach
            @if ($paginator->hasMorePages())
                <a class="btn btn-sm" href="{{ $paginator->nextPageUrl() }}" rel="next">Berikutnya</a>
            @else
                <span class="btn btn-sm" aria-disabled="true">Berikutnya</span>
            @endif
        </div>
    </nav>
@endif
