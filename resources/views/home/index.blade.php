@extends('layouts.app')

@section('title', 'SMK PGRI 3 Denpasar | Sekolah Vokasi Unggul')

@section('content')


{{-- =====================================================
     HERO
===================================================== --}}

<section id="home" class="hero-section">

    <div class="hero-overlay"></div>

    <div class="container-fluid p-0">

    <div id="schoolSlider" class="carousel slide carousel-fade" data-bs-ride="carousel">

        {{-- Indicator --}}
        <div class="carousel-indicators">

            <button type="button"
                    data-bs-target="#schoolSlider"
                    data-bs-slide-to="0"
                    class="active"
                    aria-current="true">
            </button>

            <button type="button"
                    data-bs-target="#schoolSlider"
                    data-bs-slide-to="1">
            </button>

            <button type="button"
                    data-bs-target="#schoolSlider"
                    data-bs-slide-to="2">
            </button>

            <button type="button"
                    data-bs-target="#schoolSlider"
                    data-bs-slide-to="3">
            </button>

        </div>


        {{-- Slider --}}
        <div class="carousel-inner">

            {{-- SLIDE 1 --}}
            <div class="carousel-item active">

                <img
                    src="{{ asset('assets/images/slider/slider1.jpg') }}"
                    class="d-block w-100 school-slider-image"
                    alt="SMK PGRI 3 Denpasar"
                >

                <div class="carousel-caption school-slider-caption">

                    <span class="slider-small-text">
                        SELAMAT DATANG DI
                    </span>

                    <h1>
                        SMK PGRI 3 DENPASAR
                    </h1>

                    <p>
                        Sekolah Menengah Kejuruan
                        untuk generasi unggul dan berkarakter.
                    </p>

                    <a href="#tentang"
                       class="btn btn-primary slider-button">

                        Kenali Kami
                        <i class="bi bi-arrow-right"></i>

                    </a>

                </div>

            </div>


            {{-- SLIDE 2 --}}
            <div class="carousel-item">

                <img
                    src="{{ asset('assets/images/slider/slider2.jpg') }}"
                    class="d-block w-100 school-slider-image"
                    alt="SMK PGRI 3 Denpasar"
                >

                <div class="carousel-caption school-slider-caption">

                    <span class="slider-small-text">
                        SMK PGRI 3 DENPASAR
                    </span>

                    <h1>
                        BELAJAR.
                        BERKARYA.
                        BERPRESTASI.
                    </h1>

                    <p>
                        Mempersiapkan siswa menjadi
                        tenaga profesional dan kompeten.
                    </p>

                    <a href="#program"
                       class="btn btn-primary slider-button">

                        Program Keahlian
                        <i class="bi bi-arrow-right"></i>

                    </a>

                </div>

            </div>


            {{-- SLIDE 3 --}}
            <div class="carousel-item">

                <img
                    src="{{ asset('assets/images/slider/slider3.jpg') }}"
                    class="d-block w-100 school-slider-image"
                    alt="SMK PGRI 3 Denpasar"
                >

                <div class="carousel-caption school-slider-caption">

                    <span class="slider-small-text">
                        GENERASI MASA DEPAN
                    </span>

                    <h1>
                        UNGGUL,
                        TERAMPIL & BERKARAKTER
                    </h1>

                    <p>
                        Mengembangkan potensi siswa
                        melalui pendidikan berkualitas.
                    </p>

                    <a href="#keunggulan"
                       class="btn btn-primary slider-button">

                        Keunggulan Kami
                        <i class="bi bi-arrow-right"></i>

                    </a>

                </div>

            </div>


            {{-- SLIDE 4 --}}
            <div class="carousel-item">

                <img
                    src="{{ asset('assets/images/slider/slider4.jpg') }}"
                    class="d-block w-100 school-slider-image"
                    alt="SMK PGRI 3 Denpasar"
                >

                <div class="carousel-caption school-slider-caption">

                    <span class="slider-small-text">
                        SMK PGRI 3 DENPASAR
                    </span>

                    <h1>
                        MASA DEPAN
                        DIMULAI DARI SINI
                    </h1>

                    <p>
                        Bersama membangun pendidikan
                        dan masa depan yang lebih baik.
                    </p>

                    <a href="#kontak"
                       class="btn btn-primary slider-button">

                        Hubungi Kami
                        <i class="bi bi-arrow-right"></i>

                    </a>

                </div>

            </div>

        </div>


        {{-- Previous --}}
        <button
            class="carousel-control-prev"
            type="button"
            data-bs-target="#schoolSlider"
            data-bs-slide="prev">

            <span class="carousel-control-prev-icon"></span>

            <span class="visually-hidden">
                Previous
            </span>

        </button>


        {{-- Next --}}
        <button
            class="carousel-control-next"
            type="button"
            data-bs-target="#schoolSlider"
            data-bs-slide="next">

            <span class="carousel-control-next-icon"></span>

            <span class="visually-hidden">
                Next
            </span>

        </button>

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
                    Kenali ketentuan seragam siswa SMK PGRI 3 Denpasar
                    dari hari Senin hingga Jumat.
                </p>

            </div>

        </div>


        <div class="uniform-slider">

            {{-- IMAGE --}}

            <div class="uniform-image-wrapper">

                <img
                    id="uniformImage"
                    src="{{ asset('assets/images/uniform/senin.jpeg') }}"
                    alt="Seragam Senin SMK PGRI 3 Denpasar"
                    class="uniform-image"
                >


                {{-- PREVIOUS --}}

                <button
                    type="button"
                    class="uniform-arrow uniform-prev"
                    id="uniformPrev">

                    <i class="bi bi-chevron-left"></i>

                </button>


                {{-- NEXT --}}

                <button
                    type="button"
                    class="uniform-arrow uniform-next"
                    id="uniformNext">

                    <i class="bi bi-chevron-right"></i>

                </button>


                {{-- DAY LABEL --}}

                <div class="uniform-day-card">

                    <span id="uniformDayNumber">
                        01
                    </span>

                    <div>

                        <small>
                            HARI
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

                    <button
                        class="uniform-day-btn active"
                        data-day="0">

                        <span>
                            SEN
                        </span>

                        <small>
                            01
                        </small>

                    </button>


                    <button
                        class="uniform-day-btn"
                        data-day="1">

                        <span>
                            SEL
                        </span>

                        <small>
                            02
                        </small>

                    </button>


                    <button
                        class="uniform-day-btn"
                        data-day="2">

                        <span>
                            RAB
                        </span>

                        <small>
                            03
                        </small>

                    </button>


                    <button
                        class="uniform-day-btn"
                        data-day="3">

                        <span>
                            KAM
                        </span>

                        <small>
                            04
                        </small>

                    </button>


                    <button
                        class="uniform-day-btn"
                        data-day="4">

                        <span>
                            JUM
                        </span>

                        <small>
                            05
                        </small>

                    </button>
                    <button
                        class="uniform-day-btn"
                        data-day="3">

                        <span>
                            SAB
                        </span>

                        <small>
                            06
                        </small>

                    </button>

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
     360 SCHOOL TOUR
===================================================== --}}

<section class="tour-section">

    <div class="container">

        <div class="row align-items-center g-5">

            <div class="col-lg-5">

                <div class="section-label">
                    VIRTUAL TOUR
                </div>

                <h2 class="section-title">

                    Jelajahi sekolah

                    <span>
                        dari mana saja.
                    </span>

                </h2>

                <p class="section-description">

                    Putar tampilan 360° untuk melihat
                    lingkungan SMK PGRI 3 Denpasar.

                </p>

            </div>


            <div class="col-lg-7">

                <div class="tour-viewer-wrapper">

                    <div
                        id="school360"
                        class="tour-viewer">
                    </div>

                    <div class="tour-overlay">

                        <div class="tour-badge">

                            <i class="bi bi-badge-vr"></i>

                            360° VIRTUAL TOUR

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>



{{-- =====================================================
     STATISTIK
===================================================== --}}

<section class="statistics-section">

    <div class="container">

        <div class="row statistics-wrapper">

            <div class="col-6 col-lg-3">

                <div class="stat-item">

                    <i class="bi bi-people-fill"></i>

                    <strong>1.000+</strong>

                    <span>Siswa & Alumni</span>

                </div>

            </div>


            <div class="col-6 col-lg-3">

                <div class="stat-item">

                    <i class="bi bi-person-workspace"></i>

                    <strong>50+</strong>

                    <span>Guru & Staff</span>

                </div>

            </div>


            <div class="col-6 col-lg-3">

                <div class="stat-item">

                    <i class="bi bi-mortarboard-fill"></i>

                    <strong>3+</strong>

                    <span>Program Keahlian</span>

                </div>

            </div>


            <div class="col-6 col-lg-3">

                <div class="stat-item">

                    <i class="bi bi-trophy-fill"></i>

                    <strong>100+</strong>

                    <span>Prestasi</span>

                </div>

            </div>

        </div>

    </div>

</section>



{{-- =====================================================
     TENTANG
===================================================== --}}

<section id="tentang" class="about-section">

    <div class="container">

        <div class="row align-items-center g-5">

            <div class="col-lg-6">

                <div class="about-image-wrapper">

                    <img
                        src="https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1200&q=85"
                        class="about-image"
                        alt="Kegiatan Sekolah"
                    >

                </div>

            </div>


            <div class="col-lg-6">

                <div class="section-label">
                    TENTANG SEKOLAH
                </div>

                <h2 class="section-title">

                    Sekolah untuk

                    <span>
                        bertumbuh
                    </span>

                    bukan sekadar belajar.

                </h2>

                <p class="section-description">

                    SMK PGRI 3 Denpasar merupakan lingkungan
                    pendidikan vokasi yang mendorong siswa
                    mengembangkan kompetensi teknis, karakter,
                    kreativitas dan kemandirian.

                </p>


                <div class="about-feature">

                    <div class="feature-icon">

                        <i class="bi bi-check-lg"></i>

                    </div>

                    <div>

                        <h5>
                            Pembelajaran Berbasis Praktik
                        </h5>

                        <p>
                            Belajar melalui praktik dan proyek
                            nyata.
                        </p>

                    </div>

                </div>


                <div class="about-feature">

                    <div class="feature-icon">

                        <i class="bi bi-check-lg"></i>

                    </div>

                    <div>

                        <h5>
                            Pengembangan Karakter
                        </h5>

                        <p>
                            Membentuk siswa disiplin,
                            bertanggung jawab dan percaya diri.
                        </p>

                    </div>

                </div>


                <div class="about-feature">

                    <div class="feature-icon">

                        <i class="bi bi-check-lg"></i>

                    </div>

                    <div>

                        <h5>
                            Siap Menghadapi Dunia Industri
                        </h5>

                        <p>
                            Kompetensi relevan dengan perkembangan
                            teknologi dan industri.
                        </p>

                    </div>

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


        {{-- PROGRAM --}}
        <div class="row g-4 justify-content-center">

            {{-- PERHOTELAN --}}
            <div class="col-lg-5 col-md-6">

                <div class="program-card">

                    <div class="program-image">

                        <img
                            src="{{ asset('assets/images/program/perhotelan.jpg') }}"
                            alt="Program Keahlian Perhotelan"
                        >

                        <div class="program-number">
                            01
                        </div>

                    </div>


                    <div class="program-content">

                        <div class="program-icon">

                            <i class="bi bi-building"></i>

                        </div>

                        <h3>
                            Perhotelan
                        </h3>

                        <p>
                            Mempelajari berbagai keterampilan
                            dalam industri perhotelan, mulai dari
                            pelayanan tamu, front office,
                            housekeeping, hingga pengelolaan
                            operasional hotel.
                        </p>

                        <a href="{{ route('program.perhotelan') }}"
                           class="program-link">

                            Selengkapnya

                            <i class="bi bi-arrow-right"></i>

                        </a>

                    </div>

                </div>

            </div>


            {{-- KULINER --}}
            <div class="col-lg-5 col-md-6">

                <div class="program-card">

                    <div class="program-image">

                        <img
                            src="{{ asset('assets/images/program/kuliner.jpg') }}"
                            alt="Program Keahlian Kuliner"
                        >

                        <div class="program-number">
                            02
                        </div>

                    </div>


                    <div class="program-content">

                        <div class="program-icon">

                            <i class="bi bi-egg-fried"></i>

                        </div>

                        <h3>
                            Kuliner
                        </h3>

                        <p>
                            Mempelajari teknik pengolahan makanan
                            dan minuman, tata boga, penyajian,
                            pengembangan produk kuliner,
                            serta pengelolaan usaha di bidang
                            kuliner.
                        </p>

                        <a href="{{ route('program.kuliner') }}"
                           class="program-link">

                            Selengkapnya

                            <i class="bi bi-arrow-right"></i>

                        </a>

                    </div>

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

                                <h5>
                                    {{ $advantage['title'] }}
                                </h5>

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

            <a href="#"
               class="btn btn-outline-primary rounded-pill">

                Lihat Semua

            </a>

        </div>


        <div class="row g-4 mt-2">


            @for($i = 1; $i <= 3; $i++)

                <div class="col-md-6 col-lg-4">

                    <article class="news-card">

                        <img
                            src="https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=900&q=80"
                            alt="Berita sekolah"
                        >

                        <div class="news-content">

                            <div class="news-date">
                                AGUSTUS 2026
                            </div>

                            <h5>

                                Kegiatan dan Informasi
                                Terbaru SMK PGRI 3 Denpasar

                            </h5>

                            <p>

                                Informasi terbaru seputar
                                kegiatan dan perkembangan sekolah.

                            </p>

                            <a href="#">

                                Baca Selengkapnya

                                <i class="bi bi-arrow-right"></i>

                            </a>

                        </div>

                    </article>

                </div>

            @endfor

        </div>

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


        <div class="gallery-grid">

            @for($i = 1; $i <= 5; $i++)

                <div class="gallery-item
                    {{ $i === 1 ? 'large' : '' }}">

                    <img
                        src="https://images.unsplash.com/photo-1529390079861-591de354faf5?auto=format&fit=crop&w=1200&q=80"
                        alt="Galeri sekolah"
                    >

                </div>

            @endfor

        </div>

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


        {{-- SLIDER LOGO --}}

        <div class="partnership-slider-wrapper">

            <button
                class="partnership-button partnership-prev"
                type="button"
                aria-label="Logo sebelumnya"
            >

                <i class="bi bi-chevron-left"></i>

            </button>


            <div class="partnership-slider">

                <div class="partnership-track">


                    {{-- LOGO 1 --}}

                    <div class="partnership-item">

                        <img
                            src="{{ asset('assets/images/partnership/logo-1.png') }}"
                            alt="Partner Dunia Industri"
                        >

                    </div>


                    {{-- LOGO 2 --}}

                    <div class="partnership-item">

                        <img
                            src="{{ asset('assets/images/partnership/kuliner.jpg') }}"
                            alt="Partner Dunia Industri"
                        >

                    </div>


                    {{-- LOGO 3 --}}

                    <div class="partnership-item">

                        <img
                            src="{{ asset('assets/images/partnership/perhotelan.jpg') }}"
                            alt="Partner Dunia Industri"
                        >

                    </div>


                    {{-- LOGO 4 --}}

                    <div class="partnership-item">

                        <img
                            src="{{ asset('assets/images/partnership/logo-4.png') }}"
                            alt="Partner Dunia Industri"
                        >

                    </div>


                    {{-- LOGO 5 --}}

                    <div class="partnership-item">

                        <img
                            src="{{ asset('assets/images/partnership/logo-5.png') }}"
                            alt="Partner Dunia Industri"
                        >

                    </div>


                    {{-- LOGO 6 --}}

                    <div class="partnership-item">

                        <img
                            src="{{ asset('assets/images/partnership/logo-6.png') }}"
                            alt="Partner Dunia Industri"
                        >

                    </div>


                    {{-- LOGO 7 --}}

                    <div class="partnership-item">

                        <img
                            src="{{ asset('assets/images/partnership/logo-7.png') }}"
                            alt="Partner Dunia Industri"
                        >

                    </div>


                    {{-- LOGO 8 --}}

                    <div class="partnership-item">

                        <img
                            src="{{ asset('assets/images/partnership/logo-8.png') }}"
                            alt="Partner Dunia Industri"
                        >

                    </div>

                </div>

            </div>


            <button
                class="partnership-button partnership-next"
                type="button"
                aria-label="Logo berikutnya"
            >

                <i class="bi bi-chevron-right"></i>

            </button>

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


@endsection