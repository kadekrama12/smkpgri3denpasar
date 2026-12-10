{{--
 |--------------------------------------------------------------------------
 | Pagination kustom SMK PGRI 3 Denpasar
 |--------------------------------------------------------------------------
 |
 | Mengganti tampilan pagination bawaan Laravel
 | (Tailwind + Bahasa Inggris).
 |
 | Alasan:
 | 1. ARIA valid. Tampilan bawaan memakai
 |    <span aria-label="..."> pada elemen
 |    generik, padahal aria-label hanya
 |    sah pada elemen yang punya peran
 |    (role). Itu memicu pelanggaran
 |    aria-prohibited-attr.
 | 2. Bahasa Indonesia.
 | 3. Styling konsisten dengan
 |    design-system.css.
 |
 | Struktur class dipertahankan agar CSS
 | halaman (news-pagination, alumni-pagination,
 | fasilitas-pagination, kesiswaan-pagination)
 | tetap bekerja tanpa perubahan.
 |
--}}
@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman"
         class="pagination-nav">

        {{-- Tombol halaman sebelumnya --}}
        @if ($paginator->onFirstPage())
            <span class="pagination-link is-disabled"
                  aria-disabled="true">&laquo;</span>
        @else
            <a class="pagination-link"
               href="{{ $paginator->previousPageUrl() }}"
               rel="prev"
               aria-label="Halaman sebelumnya">&laquo;</a>
        @endif

        {{-- Nomor halaman --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="pagination-ellipsis">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="pagination-link is-current"
                              aria-current="page">{{ $page }}</span>
                    @else
                        <a class="pagination-link"
                           href="{{ $url }}"
                           aria-label="Ke halaman {{ $page }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Tombol halaman berikutnya --}}
        @if ($paginator->hasMorePages())
            <a class="pagination-link"
               href="{{ $paginator->nextPageUrl() }}"
               rel="next"
               aria-label="Halaman berikutnya">&raquo;</a>
        @else
            <span class="pagination-link is-disabled"
                  aria-disabled="true">&raquo;</span>
        @endif

    </nav>
@endif
