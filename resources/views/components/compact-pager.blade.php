@props(['paginator', 'noun' => 'data'])

@php
    $halamanSekarang = $paginator->currentPage();
    $halamanTerakhir = $paginator->lastPage();
    $awal = max(1, $halamanSekarang - 2);
    $akhir = min($halamanTerakhir, $halamanSekarang + 2);
@endphp

<div class="lh-foot">

    <p>
        Menampilkan
        <strong>{{ $paginator->firstItem() }}</strong>
        sampai
        <strong>{{ $paginator->lastItem() }}</strong>
        dari
        <strong>{{ $paginator->total() }}</strong>
        {{ $noun }}
    </p>

    <nav class="lh-pager" aria-label="Pagination">

        @if ($paginator->onFirstPage())
            <span class="lh-pg off">Previous</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="lh-pg">Previous</a>
        @endif

        @if ($awal > 1)
            <a href="{{ $paginator->url(1) }}" class="lh-pg num">1</a>
            @if ($awal > 2)
                <span class="lh-dots">&hellip;</span>
            @endif
        @endif

        @for ($halaman = $awal; $halaman <= $akhir; $halaman++)
            @if ($halaman === $halamanSekarang)
                <span class="lh-pg num on">{{ $halaman }}</span>
            @else
                <a href="{{ $paginator->url($halaman) }}" class="lh-pg num">{{ $halaman }}</a>
            @endif
        @endfor

        @if ($akhir < $halamanTerakhir)
            @if ($akhir < $halamanTerakhir - 1)
                <span class="lh-dots">&hellip;</span>
            @endif
            <a href="{{ $paginator->url($halamanTerakhir) }}" class="lh-pg num">{{ $halamanTerakhir }}</a>
        @endif

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="lh-pg">Next</a>
        @else
            <span class="lh-pg off">Next</span>
        @endif

    </nav>

</div>
