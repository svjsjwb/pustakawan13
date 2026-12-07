@if ($paginator->hasPages())
    <nav class="ucat-pagination-nav ucat-pagination-desktop" role="navigation" aria-label="Navigasi Halaman Katalog">
        {{-- Tombol Previous --}}
        @if ($paginator->onFirstPage())
            <span class="ucat-page-btn disabled" aria-disabled="true">Previous</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="ucat-page-btn" rel="prev">Previous</a>
        @endif

        {{-- Nomor Halaman --}}
        @foreach ($elements as $element)
            {{-- "Three Dots" Separator --}}
            @if (is_string($element))
                <span class="ucat-page-dots" aria-disabled="true">{{ $element }}</span>
            @endif

            {{-- Array Halaman --}}
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="ucat-page-btn active" aria-current="page">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="ucat-page-btn">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Tombol Next --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="ucat-page-btn" rel="next">Next</a>
        @else
            <span class="ucat-page-btn disabled" aria-disabled="true">Next</span>
        @endif
    </nav>

    @php
        $mobileCurrentPage = $paginator->currentPage();
        $mobileLastPage = $paginator->lastPage();
        $mobileLeadingPages = min(5, $mobileLastPage);
    @endphp
    <nav class="ucat-pagination-nav ucat-pagination-mobile" role="navigation" aria-label="Navigasi Halaman Katalog mobile">
        @if ($paginator->onFirstPage())
            <span class="ucat-page-btn disabled pagination-edge" aria-disabled="true">Previous</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="ucat-page-btn pagination-edge" rel="prev">Previous</a>
        @endif

        @for ($page = 1; $page <= $mobileLeadingPages; $page++)
            @if ($page === $mobileCurrentPage)
                <span class="ucat-page-btn active" aria-current="page">{{ $page }}</span>
            @else
                <a href="{{ $paginator->url($page) }}" class="ucat-page-btn">{{ $page }}</a>
            @endif
        @endfor

        @if ($mobileLastPage > $mobileLeadingPages)
            @if ($mobileCurrentPage > $mobileLeadingPages || $mobileLastPage > $mobileLeadingPages + 1)
                <span class="ucat-page-dots" aria-hidden="true">&hellip;</span>
            @endif

            @if ($mobileCurrentPage > $mobileLeadingPages && $mobileCurrentPage < $mobileLastPage)
                <span class="ucat-page-btn active" aria-current="page">{{ $mobileCurrentPage }}</span>
                @if ($mobileCurrentPage < $mobileLastPage - 1)
                    <span class="ucat-page-dots" aria-hidden="true">&hellip;</span>
                @endif
            @endif

            @if ($mobileLastPage === $mobileCurrentPage)
                <span class="ucat-page-btn active" aria-current="page">{{ $mobileLastPage }}</span>
            @else
                <a href="{{ $paginator->url($mobileLastPage) }}" class="ucat-page-btn">{{ $mobileLastPage }}</a>
            @endif
        @endif

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="ucat-page-btn pagination-edge" rel="next">Next</a>
        @else
            <span class="ucat-page-btn disabled pagination-edge" aria-disabled="true">Next</span>
        @endif
    </nav>
@endif
