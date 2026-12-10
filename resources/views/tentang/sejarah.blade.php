@extends('layouts.app')

@section('title', 'Sejarah Sekolah - SMK PGRI 3 Denpasar')

@section('content')


{{-- =====================================================
     HERO SEJARAH
===================================================== --}}

<section class="about-page-hero">

    <div class="about-page-hero-overlay"></div>

    <div class="container">

        <div class="about-page-hero-content">

            <div class="section-label">
                PERJALANAN KAMI
            </div>

            <h1>
                Sejarah
                <span>Sekolah</span>
            </h1>

            <p>
                Jejak perjalanan SMK PGRI 3 Denpasar
                dalam membentuk generasi unggul.
            </p>

        </div>

    </div>

</section>


{{-- =====================================================
     TIMELINE
===================================================== --}}

<section class="history-section">

    <div class="container">

        <div class="history-header text-center">

            <div class="section-label">
                MILESTONE
            </div>

            <h2 class="section-title">
                Perjalanan dari
                <span>masa ke masa.</span>
            </h2>

            <p class="section-description mx-auto">
                Setiap tahap adalah bukti dedikasi sekolah
                terhadap pendidikan anak.
            </p>

        </div>


        @forelse ($items as $item)

            <div class="timeline">

                <div class="timeline-item">

                    <div class="timeline-dot">
                        <i class="bi bi-building"></i>
                    </div>

                    <div class="timeline-content">

                        @if ($item->tahun)
                            <div class="timeline-number">
                                {{ $item->tahun }}
                            </div>
                        @endif

                        <h3>
                            {{ $item->title }}
                        </h3>

                        @if ($item->image)
                            <img src="{{ asset('storage/' . $item->image) }}"
                                 alt="{{ $item->title }}"
                                 class="rounded-4 mb-3 w-100"
                                 style="max-height: 380px;
                                        object-fit: cover;">
                        @endif

                        @if ($item->description)
                            <div class="history-text">
                                {!! nl2br(e($item->description)) !!}
                            </div>
                        @endif

                    </div>

                </div>

            </div>

        @empty

            <div class="text-center py-5">

                <i class="bi bi-hourglass-split
                          display-4 text-muted"></i>

                <h3 class="mt-3">
                    Riwayat Belum Ditambahkan
                </h3>

                <p class="text-muted">
                    Sejarah sekolah dapat dikelola
                    melalui Dashboard Admin.
                </p>

                <a href="{{ route('tentang.profil') }}"
                   class="btn btn-primary mt-2">
                    Kembali ke Profil
                </a>

            </div>

        @endforelse

    </div>

</section>


{{-- =====================================================
     CTA
===================================================== --}}

<section class="cta-section">

    <div class="container">

        <div class="cta-wrapper">

            <div class="text-center">

                <div class="section-label text-white-50">
                    LANJUTKAN
                </div>

                <h2 class="text-white mt-2 mb-3">
                    Kenali lebih dekat
                    SMK PGRI 3 Denpasar.
                </h2>

                <a href="{{ route('tentang.profil') }}"
                   class="btn btn-light btn-lg rounded-pill px-4">
                    Lihat Profil Sekolah
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>

            </div>

        </div>

    </div>

</section>


@endsection