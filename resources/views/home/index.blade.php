@extends('layouts.app')

@section('title', 'SMK PGRI 3 Denpasar | Sekolah Vokasi Unggul')

@section('content')

{{-- =====================================================
     HERO
===================================================== --}}

<section class="hero-section">

    @if($heroSlides->count() > 0)

        {{--
            Catatan perbaikan hero:

            1. Banner dibuat lebar penuh tanpa
               overflow horizontal.
            2. Tinggi banner memakai clamp() +
               vh supaya mengikuti ukuran layar.
            3. Gambar memakai <picture> dengan
               varian WebP (mobile / tablet /
               desktop) supaya cepat dimuat dan
               tidak ada layout shift.
            4. Overlay memakai gradien yang
               gelap di sisi teks dan transparan
               ke arah subjek foto, bukan hitam
               rata.
            5. Teks dibatasi max-width supaya
               tidak menutupi wajah / objek utama.
            6. Tombol panah diposisikan di dalam
               area banner supaya tidak terpotong.
        --}}

        <div id="heroCarousel"
             class="carousel slide carousel-fade hero-carousel"
             data-bs-ride="carousel"
             data-bs-interval="6500"
             data-bs-touch="true"
             data-bs-pause="hover">

            {{--
                INDICATOR SLIDE (DESKTOP)

                Di luar carousel, menempel di
                tengah bawah banner.

                Disembunyikan di mobile & tablet
                (<992px) karena di sana indikator
                dipakai versi yang ada di dalam
                blok navy tiap slide.
            --}}

            <div class="carousel-indicators hero-indicators hero-indicators--desktop">

                @foreach($heroSlides as $index => $slide)

                    <button type="button"
                            data-bs-target="#heroCarousel"
                            data-bs-slide-to="{{ $index }}"
                            class="{{ $index === 0 ? 'active' : '' }}"
                            aria-current="{{ $index === 0 ? 'true' : 'false' }}"
                            aria-label="Slide {{ $index + 1 }}: {{ $slide->title }}">
                    </button>

                @endforeach

            </div>

            {{-- SLIDER --}}

            <div class="carousel-inner">

                @foreach($heroSlides as $index => $slide)

                    @php
                        /*
                         | Varian WebP untuk slide ini.
                         | Kalau variannya belum dibuat,
                         | <picture> otomatis memakai
                         | gambar JPG asli sebagai
                         | cadangan.
                         */
                        $sumber = \App\Support\HeroImage::sources($slide);
                    @endphp

                    <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">

                        {{--
                            AREA GAMBAR

                            Wrapper berisi gambar + overlay.

                            position:relative + overflow:hidden
                            supaya gambar tidak keluar dari
                            area banner dan TIDAK bergerak
                            ke atas saat halaman di-scroll
                            (tidak ada parallax).
                        --}}
                        <div class="hero-media">

                            <picture>

                                @if(isset($sumber['desktop']))
                                    <source srcset="{{ $sumber['desktop'] }}"
                                            media="(min-width: 1200px)"
                                            type="image/webp">
                                @endif

                                @if(isset($sumber['tablet']))
                                    <source srcset="{{ $sumber['tablet'] }}"
                                            media="(min-width: 768px)"
                                            type="image/webp">
                                @endif

                                @if(isset($sumber['mobile']))
                                    <source srcset="{{ $sumber['mobile'] }}"
                                            media="(max-width: 767px)"
                                            type="image/webp">
                                @endif

                                <img src="{{ \App\Support\HeroImage::original($slide) }}"
                                     class="hero-image"
                                     alt="{{ $slide->title }}"
                                     width="1920"
                                     height="1080"
                                     loading="{{ $index === 0 ? 'eager' : 'lazy' }}"
                                     fetchpriority="{{ $index === 0 ? 'high' : 'auto' }}"
                                     decoding="async"
                                     style="{{ $slide->image_style }}">

                            </picture>

                            {{--
                                OVERLAY GRADIENT
                                Gelap di sisi teks (kiri),
                                transparan ke arah subjek foto.
                            --}}
                            <div class="hero-overlay"
                                 aria-hidden="true"></div>

                        </div>

                        {{--
                            TEXT

                            .hero-container yang sama
                            dipakai navbar, teks banner,
                            dan indikator slide. Jadi
                            ketiganya berada di garis tepi
                            kiri yang sama.
                        --}}
                        <div class="carousel-caption hero-caption">

                            <div class="hero-container">

                                <div class="hero-caption-inner">

                                    @if($slide->subtitle)
                                        <span class="hero-subtitle">
                                            {{ $slide->subtitle }}
                                        </span>
                                    @endif

                                    @php
                                        /*
                                         | Aksen emas pada KATA KUNCI di
                                         | judul.
                                         |
                                         | Teksnya di-escape dulu supaya
                                         | tetap aman, baru kata kunci
                                         | dibungkus span.
                                         |
                                         | Isi teks TIDAK diubah, hanya
                                         | warnanya.
                                         */
                                        $judulHero = e($slide->title);

                                        foreach ([
                                            'Berkarya',
                                            'Kompetensi',
                                            'Prestasi',
                                            'Masa Depan',
                                        ] as $kataKunci) {
                                            $judulHero = preg_replace(
                                                '/\b(' .
                                                preg_quote(
                                                    $kataKunci,
                                                    '/'
                                                ) .
                                                ')\b/u',
                                                '<span class="hero-title-accent">$1</span>',
                                                $judulHero
                                            );
                                        }
                                    @endphp

                                    <h1 class="hero-title">
                                        {!! $judulHero !!}
                                    </h1>

                                    @if($slide->description)
                                        <p class="hero-description">
                                            {{ $slide->description }}
                                        </p>
                                    @endif

                                    @if($slide->button_text && $slide->button_url)

                                        <a href="{{ $slide->button_url }}"
                                           class="btn btn-primary btn-lg hero-button">
                                            {{ $slide->button_text }}
                                        </a>

                                    @endif

                                    {{--
                                        INDIKATOR SLIDE (MOBILE & TABLET)

                                        Di dalam blok navy, di bagian
                                        paling bawah, dengan alur
                                        NORMAL (bukan absolute).

                                        Set ini disembunyikan di
                                        desktop; di desktop dipakai
                                        .hero-indicators--desktop
                                        yang ada di luar carousel.

                                        Kenapa ada di setiap slide?
                                        Karena blok teks (navy) ikut
                                        per-slide. Indikator harus
                                        berada DI DALAM blok itu
                                        supaya tidak pernah
                                        menimpa paragraf.
                                    --}}
                                    <div class="carousel-indicators hero-indicators hero-indicators--mobile">

                                        @foreach($heroSlides as $ind => $indSlide)

                                            <button type="button"
                                                    data-bs-target="#heroCarousel"
                                                    data-bs-slide-to="{{ $ind }}"
                                                    class="{{ $ind === 0 ? 'active' : '' }}"
                                                    aria-current="{{ $ind === 0 ? 'true' : 'false' }}"
                                                    aria-label="Slide {{ $ind + 1 }}: {{ $indSlide->title }}">
                                            </button>

                                        @endforeach

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

            {{-- PREVIOUS --}}
            <button class="carousel-control-prev hero-control hero-control-prev"
                    type="button"
                    data-bs-target="#heroCarousel"
                    data-bs-slide="prev"
                    aria-label="Slide sebelumnya">

                <i class="bi bi-chevron-left"></i>

                <span class="visually-hidden">
                    Previous
                </span>

            </button>

            {{-- NEXT --}}
            <button class="carousel-control-next hero-control hero-control-next"
                    type="button"
                    data-bs-target="#heroCarousel"
                    data-bs-slide="next"
                    aria-label="Slide berikutnya">

                <i class="bi bi-chevron-right"></i>

                <span class="visually-hidden">
                    Next
                </span>

            </button>

        </div>

    @else

        {{-- JIKA BELUM ADA SLIDER --}}
        <div class="hero-empty">

            <div class="container text-center">

                <h1>
                    SMK PGRI 3 DENPASAR
                </h1>

                <p>
                    Belum ada Hero Slider yang aktif.
                </p>

            </div>

        </div>  

    @endif

</section>

{{-- =====================================================
     TENTANG
===================================================== --}}

<section class="about-section py-5">

    <div class="container">

        @if($schoolProfile)

            <div class="row align-items-center g-5">

                {{-- Media --}}
                {{--
                Urutan tampilan:

                Mobile & tablet : TEKS dulu,
                baru video di bawahnya.

                Desktop (lg)    : VIDEO di kiri,
                teks di kanan.

                Diatur dengan class
                order-* dari Bootstrap.
--}}
<div class="col-lg-5 order-2 order-lg-1">

                    @php
                        /*
                         | Ambil ID video dari link YouTube
                         | dengan berbagai format.
                         */
                        $ytId = null;

                        if ($schoolProfile->youtube_url) {
                            preg_match(
                                '/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/|live\/)|youtu\.be\/)([^&?\/\s]+)/',
                                $schoolProfile->youtube_url,
                                $ytMatch
                            );

                            $ytId = $ytMatch[1] ?? null;
                        }
                    @endphp

                    @if ($ytId)

                        {{-- Video YouTube --}}
                        <div class="about-video-wrapper">

                            <div class="ratio ratio-16x9
                                        rounded-4
                                        overflow-hidden
                                        shadow">

                                <iframe
                                    src="https://www.youtube.com/embed/{{ $ytId }}"
                                    title="Video Profil SMK PGRI 3 Denpasar"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                    referrerpolicy="strict-origin-when-cross-origin"
                                    allowfullscreen>
                                </iframe>

                            </div>

                        </div>

                    @elseif ($schoolProfile->image)

                        <div class="about-image-wrapper">

                            <img src="{{ asset('storage/' . $schoolProfile->image) }}"
                                 alt="{{ $schoolProfile->title }}"
                                 class="img-fluid rounded-4 shadow">

                        </div>

                    @else

                        <div class="about-image-placeholder
                                    rounded-4 shadow-sm
                                    d-flex align-items-center
                                    justify-content-center">

                            <div class="text-center">

                                <i class="bi bi-building display-3"></i>

                                <p class="mt-2 mb-0">
                                    SMK PGRI 3 Denpasar
                                </p>

                            </div>

                        </div>

                    @endif

                </div>

                {{-- Content --}}
                <div class="col-lg-7 order-1 order-lg-2">

                    <div class="section-label">
                        PROFIL SEKOLAH
                    </div>

                    <h2 class="section-title mb-4">

                        {{ $schoolProfile->title }}

                    </h2>

                    <div class="about-description">

                        {{--
                            Deskripsi diisi dari editor Quill,
                            jadi isinya sudah berupa HTML.

                            Perataan teks (justify, center,
                            right) ikut dibawa ke sini,
                            supaya hasilnya sama persis
                            dengan yang dilihat di editor.
                        --}}
                        @richtext($schoolProfile->description)

                    </div>

                    <div class="mt-4">

                       <a href="{{ route('tentang.profil') }}" class="btn btn-primary">
    Selengkapnya
    <i class="bi bi-arrow-right ms-2"></i>
</a>

                    </div>

                </div>

            </div>

        @endif

    </div>

</section>

{{-- =====================================================
     STATISTIK
===================================================== --}}

<section class="statistics-section">

    <div class="container">

        <div class="section-header text-center mb-5">

            <div class="section-label justify-content-center">
                ANGKA KAMI
            </div>

            <h2 class="section-title">
                Pencapaian
                <span>sekolah kami.</span>
            </h2>

        </div>

        <div class="row statistics-wrapper">

            <div class="col-6 col-lg-3">

                <div class="stat-item">

                    <i class="bi bi-people-fill"></i>

                    <strong
                            data-count-to="1000"
                            data-count-sep="dot"
                            data-count-suffix="+"
                            data-count-duration="1600">1.000+</strong>

                    <span>Siswa & Alumni</span>

                </div>

            </div>

            <div class="col-6 col-lg-3">

                <div class="stat-item">

                    <i class="bi bi-person-workspace"></i>

                    <strong
                            data-count-to="50"
                            data-count-sep="plain"
                            data-count-suffix="+"
                            data-count-duration="1600">50+</strong>

                    <span>Guru & Staff</span>

                </div>

            </div>

            <div class="col-6 col-lg-3">

                <div class="stat-item">

                    <i class="bi bi-mortarboard-fill"></i>

                    <strong
                            data-count-to="2"
                            data-count-sep="plain"
                            data-count-duration="1600">2</strong>

                    <span>Program Keahlian</span>

                </div>

            </div>

            <div class="col-6 col-lg-3">

                <div class="stat-item">

                    <i class="bi bi-trophy-fill"></i>

                    <strong
                            data-count-to="100"
                            data-count-sep="plain"
                            data-count-suffix="+"
                            data-count-duration="1600">100+</strong>

                    <span>Prestasi</span>

                </div>

            </div>

        </div>

    </div>

</section>

{{-- =====================================================
     PROGRAM KEAHLIAN
===================================================== --}}

<section class="program-section" id="program">

    <div class="container">

        {{-- HEADER --}}
        <div class="program-heading text-center">

            <div class="section-label">
                PROGRAM KEAHLIAN
            </div>

            <h2 class="section-title">
                Pilih keahlian untuk
                <span>masa depanmu.</span>
            </h2>

            <p class="section-description mx-auto">
                SMK PGRI 3 Denpasar menyediakan program keahlian
                yang berfokus pada keterampilan industri pariwisata
                dan kuliner.
            </p>

        </div>

        {{-- PROGRAM: dari Dashboard --}}
        <div class="row g-4 justify-content-center">

            @forelse ($programs as $index => $program)

                <div class="col-lg-5 col-md-6">

                    <div class="program-card">

                        <div class="program-image">

                            @if ($program->image)
                                <img src="{{ asset('storage/' . $program->image) }}"
                                     alt="{{ $program->title }}">
                            @endif

                            <div class="program-number">
                                {{ str_pad(
                                    $index + 1, 2, '0', STR_PAD_LEFT
                                ) }}
                            </div>

                        </div>

                        <div class="program-content">

                            <div class="program-icon">

                                <i class="bi {{ $program->icon ?: 'bi-mortarboard' }}"></i>

                            </div>

                            <h3>
                                {{ $program->title }}
                            </h3>

                            @if ($program->description)
                                <p>
                                    {{ Str::limit(
                                        strip_tags(
                                            $program->description
                                        ),
                                        160
                                    ) }}
                                </p>
                            @endif

                            <a href="{{ route('program.show', $program->slug) }}"
                               class="program-link">

                                Selengkapnya

                                <i class="bi bi-arrow-right"></i>

                            </a>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12">

                    <div class="empty-state">

                        <i class="bi bi-mortarboard"></i>

                        <h5>Program Keahlian Belum Ditambahkan</h5>

                        <p>
                            Program keahlian akan tampil di sini
                            setelah ditambahkan melalui
                            Dashboard Admin.
                        </p>

                    </div>

                </div>

            @endforelse

        </div>

    </div>

</section>

{{-- =====================================================
     SLIDER SERAGAM SENIN - SABTU
===================================================== --}}

<section class="uniform-section">

    <div class="container">

        <div class="uniform-heading">

            <div>

                <div class="section-label">
                    SERAGAM SEKOLAH
                </div>

                <h2 class="section-title">
                    Gaya seragam
                    <span>
                        setiap hari.
                    </span>
                </h2>

                <p class="section-description">
                    Kenali ketentuan seragam dan jadwal
                    kegiatan siswa SMK PGRI 3 Denpasar.
                </p>

            </div>

        </div>

        <div class="uniform-slider">

            {{-- IMAGE --}}

            <div class="uniform-image-wrapper">

                @if (! empty($seragam) && ! empty($seragam[0]['image']))

                    @php
                        /*
                         | Varian WebP responsif untuk
                         | foto seragam.
                         */
                        $seragamVarian = $seragam[0]['variants'] ?? [];
                    @endphp

                    <picture>

                        @if (isset($seragamVarian['desktop']))
                            <source
                                srcset="{{ $seragamVarian['desktop'] }}"
                                media="(min-width: 1200px)"
                                type="image/webp">
                        @endif

                        @if (isset($seragamVarian['tablet']))
                            <source
                                srcset="{{ $seragamVarian['tablet'] }}"
                                media="(min-width: 768px)"
                                type="image/webp">
                        @endif

                        @if (isset($seragamVarian['mobile']))
                            <source
                                srcset="{{ $seragamVarian['mobile'] }}"
                                media="(max-width: 767px)"
                                type="image/webp">
                        @endif

                        <img
                            id="uniformImage"
                            src="{{ $seragam[0]['image'] }}"
                            alt="Seragam {{ $seragam[0]['day'] }}"
                            class="uniform-image"
                            width="{{ $seragam[0]['width'] ?? 4000 }}"
                            height="{{ $seragam[0]['height'] ?? 6000 }}"
                            loading="eager"
                            fetchpriority="high"
                            decoding="async"
                            style="object-position: {{ $seragam[0]['object_position'] ?? 'center center' }};"
                        >

                    </picture>

                @else
                    {{-- Foto belum diunggah, tampilkan
                         placeholder supaya tidak ada
                         gambar rusak --}}
                    <div id="uniformImage"
                         class="uniform-image uniform-image-placeholder">

                        <i class="bi bi-image"></i>

                        <span>Foto belum diunggah</span>

                    </div>
                @endif

                {{-- PREVIOUS --}}

                <button
                    type="button"
                    class="uniform-arrow uniform-prev"
                    id="uniformPrev"
                    aria-label="Seragam sebelumnya">

                    <i class="bi bi-chevron-left"></i>

                </button>

                {{-- NEXT --}}

                <button
                    type="button"
                    class="uniform-arrow uniform-next"
                    id="uniformNext"
                    aria-label="Seragam berikutnya">

                    <i class="bi bi-chevron-right"></i>

                </button>

                {{-- DAY LABEL --}}

                <div class="uniform-day-card">

                    <span id="uniformDayNumber">
                        01
                    </span>

                    <div>

                        <small>
                            KATEGORI
                        </small>

                        <strong id="uniformDay">
                            SENIN
                        </strong>

                    </div>

                </div>

            </div>

            {{-- RIGHT CONTENT --}}

            <div class="uniform-content">

                <div class="uniform-mini-label">
                    JADWAL SERAGAM
                </div>

                <h3 id="uniformTitle">
                    Seragam Senin
                </h3>

                <p id="uniformDescription">

                    Seragam formal sekolah yang digunakan
                    pada hari Senin.

                </p>

                {{-- DAY BUTTONS --}}

                <div class="uniform-days">

                    @forelse ($seragam as $index => $item)

                        <button
                            class="uniform-day-btn {{ $index === 0 ? 'active' : '' }}"
                            data-day="{{ $index }}"
                            title="{{ $item['day'] }}">

                            <span>
                                {{ $item['short'] }}
                            </span>

                            <small>
                                {{ $item['number'] }}
                            </small>

                        </button>

                    @empty

                        <p class="text-muted small mb-0">
                            Belum ada data seragam.
                        </p>

                    @endforelse

                </div>

                <div class="uniform-note">

                    <i class="bi bi-info-circle"></i>

                    <span>
                        Geser tombol atau pilih hari untuk melihat
                        seragam lainnya.
                    </span>

                </div>

            </div>

        </div>

    </div>

</section>


{{-- =====================================================
     KEUNGGULAN
===================================================== --}}

<section class="advantages-section">

    <div class="container">

        <div class="row g-5 align-items-center">

            <div class="col-lg-5">

                <div class="section-label">
                    MENGAPA KAMI?
                </div>

                <h2 class="section-title">

                    Lebih dari sekolah.

                    <span>
                        Tempat berkembang.
                    </span>

                </h2>

                <p class="section-description">

                    Kami percaya setiap siswa memiliki
                    potensi yang berbeda.

                </p>

            </div>

            <div class="col-lg-7">

                <div class="row g-4">

                    @php

                        $advantages = [

                            [
                                'icon' => 'bi-lightbulb-fill',
                                'title' => 'Kreatif & Inovatif',
                                'text' => 'Mendorong siswa berpikir kreatif dan menghasilkan karya.'
                            ],

                            [
                                'icon' => 'bi-tools',
                                'title' => 'Berbasis Praktik',
                                'text' => 'Pembelajaran melalui praktik dan proyek nyata.'
                            ],

                            [
                                'icon' => 'bi-people-fill',
                                'title' => 'Kolaboratif',
                                'text' => 'Membangun kemampuan komunikasi dan kerja sama.'
                            ],

                            [
                                'icon' => 'bi-graph-up-arrow',
                                'title' => 'Siap Masa Depan',
                                'text' => 'Kompetensi relevan dengan perkembangan zaman.'
                            ]

                        ];

                    @endphp

                    @foreach($advantages as $advantage)

                        <div class="col-md-6">

                            <div class="advantage-card">

                                <div class="advantage-icon">

                                    <i class="bi {{ $advantage['icon'] }}"></i>

                                </div>

                                <h3>
                                    {{ $advantage['title'] }}
                                </h3>

                                <p>
                                    {{ $advantage['text'] }}
                                </p>

                            </div>

                        </div>

                    @endforeach

                </div>

            </div>

        </div>

    </div>

</section>

{{-- =====================================================
     BERITA
===================================================== --}}

<section id="berita"
         class="news-section">

    <div class="container">

        <div class="section-header">

            <div>

                <div class="section-label">
                    BERITA TERBARU
                </div>

                <h2 class="section-title">
                    Kabar terbaru sekolah.
                </h2>

            </div>

            <!-- <a href="#"
               class="btn btn-outline-primary rounded-pill">

                Lihat Semua

            </a> -->

        </div>

        <div class="row g-4 mt-2">

            @forelse ($berita as $item)

                <div class="col-md-6 col-lg-4">

                    <article class="news-card">

                        @if ($item->image)
                            <img src="{{ asset('storage/' . $item->image) }}"
                                 alt="{{ $item->title }}">
                        @endif

                        <div class="news-content">

                            <div class="news-date">
                                {{ $item->published_at
                                    ? $item->published_at->translatedFormat('M Y')
                                    : strtoupper($item->kategori ?? 'BERITA') }}
                            </div>

                            <h3>
                                {{ $item->title }}
                            </h3>

                            <p>
                                {{ \App\Support\RichText::ringkas(
                                    $item->excerpt
                                        ?: ($item->content ?? ''),
                                    110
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

                    <div class="empty-state">

                        <i class="bi bi-newspaper"></i>

                        <h5>Belum Ada Berita</h5>

                        <p>
                            Kabar terbaru sekolah akan tampil di sini
                            setelah ditambahkan melalui Dashboard Admin.
                        </p>

                    </div>

                </div>

            @endforelse

        </div>

        {{-- PAGINASI BERITA --}}

        @if ($berita->hasPages())
            <nav class="berita-pagination"
                 aria-label="Navigasi halaman berita">

                {{ $berita->onEachSide(1)->links() }}

            </nav>
        @endif

    </div>

</section>

{{-- =====================================================
     GALERI
===================================================== --}}

<section id="galeri"
         class="gallery-section">

    <div class="container">

        <div class="section-header">

            <div>

                <div class="section-label">
                    GALERI
                </div>

                <h2 class="section-title">
                    Momen yang bermakna.
                </h2>

            </div>

        </div>

        {{--
                Galeri memakai slider (bukan grid)
                karena jumlah foto dari Dashboard
                Admin bisa sangat banyak.
            --}}
            @if ($galeri->count() > 0)

            <div class="gallery-slider"
                 data-gallery-slider>

                <div class="gallery-track"
                     data-gallery-track
                     tabindex="0"
                     role="group"
                     aria-label="Galeri foto sekolah, dapat digeser">

                    @foreach ($galeri as $item)

                        <figure class="gallery-slide">

                            <img src="{{ asset('storage/' . $item->image) }}"
                                 alt="{{ $item->title }}"
                                 loading="lazy">

                            @if ($item->album || $item->caption)
                                <figcaption>
                                    @if ($item->album)
                                        <span class="gallery-album">
                                            {{ $item->album }}
                                        </span>
                                    @endif

                                    @if ($item->caption)
                                        <small>
                                            {{ Str::limit(
                                                $item->caption, 80
                                            ) }}
                                        </small>
                                    @endif
                                </figcaption>
                            @endif

                        </figure>

                    @endforeach

                </div>

                {{-- PANAH --}}
                <button class="gallery-arrow gallery-prev"
                        data-gallery-prev
                        type="button"
                        aria-label="Foto sebelumnya">
                    <i class="bi bi-chevron-left"></i>
                </button>

                <button class="gallery-arrow gallery-next"
                        data-gallery-next
                        type="button"
                        aria-label="Foto berikutnya">
                    <i class="bi bi-chevron-right"></i>
                </button>

                {{-- TITIK INDIKATOR --}}
                <div class="gallery-dots"
                     data-gallery-dots></div>

            </div>

        @else

            <div class="empty-state">

                <i class="bi bi-images"></i>

                <h5>Galeri Belum Terisi</h5>

                <p>
                    Foto kegiatan sekolah akan tampil di sini
                    setelah diunggah melalui Dashboard Admin.
                </p>

            </div>

        @endif

    </div>

</section>

{{-- =====================================================
     PARTNERSHIP DUNIA INDUSTRI
===================================================== --}}

<section class="industry-partnership">

    <div class="container">

        <div class="partnership-header text-center">

            <div class="section-label">
                PARTNERSHIP
            </div>

            <h2 class="section-title">

                Partnership
                <span>
                    Dunia Industri
                </span>

            </h2>

            <p class="section-description mx-auto">

                Membangun kolaborasi dengan dunia industri
                untuk mendukung pengalaman belajar dan
                kesiapan peserta didik menghadapi dunia kerja.

            </p>

        </div>

        {{--
            MARQUEE LOGO MITRA

            Berjalan otomatis dari kanan
            ke kiri dan tidak pernah berhenti.

            Isi logo digandakan dua kali
            supaya saat dauannya keluar di
            sisi kanan, sudah ada lagi
            salinan yang masuk dari kiri.
            Akibatnya gerakan tidak pernah
            terlihat melompat atau kosong.
        --}}

        <div class="partnership-marquee">

            <div class="partnership-track">

                @forelse ($partnership as $mitra)

                    {{-- Salinan 1 --}}

                    <div class="partnership-item">

                        @if ($mitra->url)
                            <a href="{{ $mitra->url }}"
                               target="_blank"
                               rel="noopener noreferrer">

                                <img src="{{ asset('storage/' . $mitra->logo) }}"
                                     alt="{{ $mitra->name }}">

                            </a>
                        @else
                            <img src="{{ asset('storage/' . $mitra->logo) }}"
                                 alt="{{ $mitra->name }}">
                        @endif

                    </div>

                    {{-- Salinan 2 untuk mengulang
                         gerakan tanpa jeda --}}

                    <div class="partnership-item"
                         aria-hidden="true">

                        @if ($mitra->url)
                            <a href="{{ $mitra->url }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               tabindex="-1">

                                <img src="{{ asset('storage/' . $mitra->logo) }}"
                                     alt="">

                            </a>
                        @else
                            <img src="{{ asset('storage/' . $mitra->logo) }}"
                                 alt="">
                        @endif

                    </div>

                @empty

                    <div class="partnership-item">
                        <p class="mb-0">
                            Belum ada mitra industri.
                        </p>
                    </div>

                @endforelse

            </div>

        </div>

    </div>

</section>

{{-- =====================================================
     CTA
===================================================== --}}

<section id="kontak"
         class="cta-section">

    <div class="container">

        <div class="cta-wrapper">

            <div class="row align-items-center">

                <div class="col-lg-8">

                    <div class="section-label text-white-50">

                        BERGABUNG BERSAMA KAMI

                    </div>

                    <h2 class="text-white">

                        Siap menjadi generasi
                        yang siap berkarya
                        dan menghadapi masa depan?

                    </h2>

                    <p class="text-white-50">

                        Kenali lebih dekat SMK PGRI 3 Denpasar.

                    </p>

                </div>

                <div class="col-lg-4 text-lg-end">

                    <a href="#"
                       class="btn btn-light btn-lg rounded-pill px-4">

                        Hubungi Kami

                        <i class="bi bi-arrow-right ms-2"></i>

                    </a>

                </div>

            </div>

        </div>

    </div>

</section>


{{-- =====================================================
     DATA SERAGAM UNTUK SLIDER JS
     | Harus dicetak sebelum script.js dimuat
     | oleh layouts/app.blade.php.
===================================================== --}}

<script type="application/json" id="uniformData">
    @json($seragam)
</script>

@endsection

