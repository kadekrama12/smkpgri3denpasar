@extends('layouts.app')

@section('title', 'Visi & Misi - SMK PGRI 3 Denpasar')

@section('content')


{{-- =====================================================
     HERO VISI MISI
===================================================== --}}

<section class="about-page-hero @if ($visiMisi && $visiMisi->image) about-page-hero--image @endif">

    {{--
        | Latar banner memakai gambar yang
        | diunggah di dashboard (field "image"
        | pada modul Visi & Misi).
        |
        | Gambar ini dekoratif, jadi tidak
        | dibaca screen reader.
    --}}
    @if ($visiMisi && $visiMisi->image)

        <img class="about-page-hero-bg"
             src="{{ asset('storage/' . $visiMisi->image) }}"
             alt=""
             aria-hidden="true"
             loading="eager"
             decoding="async">

    @endif

    <div class="about-page-hero-overlay"></div>

    <div class="container">

        <div class="about-page-hero-content">

            <h1>
                <span>Visi</span>
                & Misi
            </h1>

            <p>
                Visi, misi, dan tujuan sekolah
                yang kami tegakkan setiap hari.
            </p>

        </div>

    </div>

</section>


{{-- =====================================================
     VISI
===================================================== --}}

@if ($visiMisi && $visiMisi->visi)

    <section class="vision-section">

        <div class="container">

            <div class="vision-card">

                {{--
                    | Ikon di kiri. Gambar sekolah
                    | dipakai sebagai latar banner
                    | di atas, bukan di dalam kartu.
                --}}
                <div class="vision-icon">
                    <i class="bi bi-bullseye"></i>
                </div>

                <div class="vision-body">

                    <div class="section-label">
                        VISI
                    </div>

                    <h2>
                        {{ $visiMisi->title }}
                    </h2>

                    @if ($visiMisi->subtitle)
                        <p class="vision-subtitle">
                            {{ $visiMisi->subtitle }}
                        </p>
                    @endif

                    <div class="vision-text">
                        {!! nl2br(e($visiMisi->visi)) !!}
                    </div>

                </div>

            </div>

        </div>

    </section>

@endif


{{-- =====================================================
     MISI
===================================================== --}}

@if ($visiMisi && $visiMisi->misi)

    <section class="mission-section">

        <div class="container">

            <div class="text-center history-header">

                <div class="section-label">
                    MISI
                </div>

                <h2 class="section-title">
                    Langkah nyata
                    <span>menuju cita-cita.</span>
                </h2>

                <p class="section-description mx-auto">
                    Komitmen yang kami jalankan
                    setiap hari untuk setiap siswa.
                </p>

            </div>


            {{--
                Misi ditampilkan sebagai daftar
                bernomor. Isinya sudah dinormalkan
                menjadi array di AboutController.
            --}}
            <div class="mission-text mx-auto">

                <ol class="misi-list">
                    @foreach ($misiItems as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ol>

            </div>

        </div>

    </section>

@endif


{{-- =====================================================
     KOSONG
===================================================== --}}

@if (!$visiMisi || (! $visiMisi->visi && ! $visiMisi->misi))

    <section class="vision-section">

        <div class="container">

            <div class="text-center py-5">

                <i class="bi bi-bullseye
                          display-4 text-muted"></i>

                <h2 class="section-title mt-3">
                    Visi & Misi Belum Ditambahkan
                </h2>

                <p class="text-muted mb-4">
                    Visi dan misi sekolah dapat dikelola
                    melalui Dashboard Admin.
                </p>

                <a href="{{ route('tentang.profil') }}"
                   class="btn btn-primary">
                    Kembali ke Profil
                </a>

            </div>

        </div>

    </section>

@endif


{{-- =====================================================
     CTA
===================================================== --}}

<section class="cta-section">

    <div class="container">

        <div class="cta-wrapper">

            <div class="text-center">

                <div class="section-label text-white-50">
                    BERGABUNG
                </div>

                <h2 class="text-white mt-2 mb-3">
                    Jadilah bagian dari
                    perjalanan sekolah ini.
                </h2>

                <a href="{{ route('home') }}"
                   class="btn btn-light btn-lg rounded-pill px-4">
                    Kembali ke Beranda
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>

            </div>

        </div>

    </div>

</section>


@endsection