@extends('layouts.app')

@section('title', 'Berita - SMK PGRI 3 Denpasar')

@section('content')


{{--
    Padding atas tidak ditulis manual.
    Ruang untuk navbar fixed ditangani
    oleh .needs-nav-offset (nav-offset.js)
    + var(--space-section).
--}}

<section class="news-section">

    <div class="container">

        <div class="section-header mb-5">

            <div>

                <div class="section-label">
                    INFORMASI TERBARU
                </div>

                <h1 class="section-title">
                    Kabar terbaru
                    sekolah.
                </h1>

            </div>

            <a href="{{ route('home') }}#berita"
               class="btn btn-outline-primary rounded-pill">
                Lihat di Beranda
            </a>

        </div>


        <div class="row g-4">

            @forelse ($items as $item)

                <div class="col-md-6 col-lg-4">

                    <article class="news-card">

                        @if ($item->image)
                            <a href="{{ route('berita.show', $item->slug) }}">
                                <img src="{{ asset('storage/' . $item->image) }}"
                                     alt="{{ $item->title }}">
                            </a>
                        @endif

                        <div class="news-content">

                            <div class="news-date">
                                {{ $item->published_at
                                    ? $item->published_at->translatedFormat('d F Y')
                                    : strtoupper($item->kategori ?? 'BERITA') }}
                            </div>

                            <h2>
                                {{ $item->title }}
                            </h2>

                            <p>
                                {{ \App\Support\RichText::ringkas(
                                    $item->excerpt
                                        ?: ($item->content ?? ''),
                                    120
                                ) }}
                            </p>

                            <a href="{{ route('berita.show', $item->slug) }}">

                                Baca Selengkapnya

                                <i class="bi bi-arrow-right"></i>

                            </a>

                        </div>

                    </article>

                </div>

            @empty

                <div class="col-12">

                    <div class="text-center py-5">

                        <i class="bi bi-newspaper
                                  display-4 text-muted"></i>

                        <h3 class="mt-3">
                            Belum Ada Berita
                        </h3>

                        <p class="text-muted">
                            Berita sekolah dapat dikelola
                            melalui Dashboard Admin.
                        </p>

                    </div>

                </div>

            @endforelse

        </div>


        @if ($items->hasPages())

            <div class="mt-5 d-flex justify-content-center">
                {{ $items->links() }}
            </div>

        @endif

    </div>

</section>


@endsection