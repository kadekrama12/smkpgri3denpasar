@extends('layouts.app')

@php

    $specialNavbar = 'partials.navbar-kuliner';

@endphp

@section('title', 'Perhotelan - SMK PGRI 3 Denpasar')

@section('content')

{{-- =====================================================
     HERO PERHOTELAN
===================================================== --}}

<section class="major-hero">

    <div class="major-hero-overlay"></div>

    <div class="container">

        <div class="major-hero-content">

            <div class="major-breadcrumb">

                <a href="{{ url('/') }}">
                    Home
                </a>

                <i class="bi bi-chevron-right"></i>

                <span>
                    Perhotelan
                </span>

            </div>


            <div class="major-label">

                PROGRAM KEAHLIAN

            </div>


            <h1>
                Perhotelan
            </h1>


            <p>
                Membangun kompetensi profesional di bidang
                pelayanan dan industri perhotelan untuk
                mempersiapkan generasi unggul dan siap kerja.
            </p>


            <div class="major-hero-buttons">

                <a href="#tentang-perhotelan"
                   class="btn btn-primary">

                    Pelajari Program

                    <i class="bi bi-arrow-down"></i>

                </a>


                <a href="#karier"
                   class="btn btn-outline-light">

                    Prospek Karier

                </a>

            </div>

        </div>

    </div>

</section>



{{-- =====================================================
     TENTANG PERHOTELAN
===================================================== --}}

<section
    class="major-about"
    id="tentang-perhotelan">

    <div class="container">

        <div class="row align-items-center g-5">

            <div class="col-lg-6">

                <div class="major-image">

                    <img
                        src="{{ asset('assets/images/program/perhotelan.jpg') }}"
                        alt="Program Keahlian Perhotelan SMK PGRI 3 Denpasar"
                    >

                    <div class="major-image-badge">

                        <strong>
                            PERHOTELAN
                        </strong>

                        <span>
                            SMK PGRI 3 DENPASAR
                        </span>

                    </div>

                </div>

            </div>


            <div class="col-lg-6">

                <div class="section-label">
                    TENTANG PROGRAM
                </div>


                <h2 class="section-title">

                    Mempersiapkan tenaga profesional
                    <span>
                        di industri perhotelan.
                    </span>

                </h2>


                <p class="major-text">

                    Program Keahlian Perhotelan SMK PGRI 3 Denpasar
                    merupakan program pendidikan yang membekali
                    peserta didik dengan pengetahuan, keterampilan,
                    dan sikap profesional dalam bidang perhotelan
                    dan pelayanan.

                </p>


                <p class="major-text">

                    Peserta didik diberikan pengalaman belajar yang
                    mengintegrasikan teori dan praktik sehingga
                    mampu memahami standar pelayanan,
                    operasional hotel, komunikasi dengan tamu,
                    serta berbagai kegiatan yang berkaitan dengan
                    industri hospitality.

                </p>


                <div class="major-check-list">

                    <div>

                        <i class="bi bi-check-circle-fill"></i>

                        <span>
                            Pembelajaran berbasis praktik
                        </span>

                    </div>


                    <div>

                        <i class="bi bi-check-circle-fill"></i>

                        <span>
                            Pengembangan keterampilan pelayanan
                        </span>

                    </div>


                    <div>

                        <i class="bi bi-check-circle-fill"></i>

                        <span>
                            Pembentukan sikap profesional
                        </span>

                    </div>


                    <div>

                        <i class="bi bi-check-circle-fill"></i>

                        <span>
                            Persiapan menghadapi dunia industri
                        </span>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>



{{-- =====================================================
     KOMPETENSI
===================================================== --}}

<section class="competency-section">

    <div class="container">

        <div class="text-center competency-heading">

            <div class="section-label">
                KOMPETENSI PEMBELAJARAN
            </div>

            <h2 class="section-title">

                Apa yang akan
                <span>
                    dipelajari?
                </span>

            </h2>

            <p class="section-description mx-auto">

                Peserta didik mendapatkan berbagai kompetensi
                yang berkaitan dengan pelayanan dan operasional
                industri perhotelan.

            </p>

        </div>


        <div class="row g-4">

            {{-- FRONT OFFICE --}}

            <div class="col-lg-4 col-md-6">

                <div class="competency-card">

                    <div class="competency-icon">

                        <i class="bi bi-person-badge"></i>

                    </div>

                    <h3>
                        Front Office
                    </h3>

                    <p>

                        Mempelajari pelayanan tamu,
                        reservasi, check-in, check-out,
                        komunikasi, serta kegiatan
                        operasional kantor depan hotel.

                    </p>

                </div>

            </div>


            {{-- HOUSEKEEPING --}}

            <div class="col-lg-4 col-md-6">

                <div class="competency-card">

                    <div class="competency-icon">

                        <i class="bi bi-house-door"></i>

                    </div>

                    <h3>
                        Housekeeping
                    </h3>

                    <p>

                        Mempelajari penataan kamar,
                        kebersihan area hotel,
                        perawatan fasilitas, dan
                        standar pelayanan housekeeping.

                    </p>

                </div>

            </div>


            {{-- GUEST SERVICE --}}

            <div class="col-lg-4 col-md-6">

                <div class="competency-card">

                    <div class="competency-icon">

                        <i class="bi bi-people"></i>

                    </div>

                    <h3>
                        Guest Service
                    </h3>

                    <p>

                        Mengembangkan kemampuan komunikasi,
                        pelayanan tamu, penanganan kebutuhan
                        tamu, dan membangun pengalaman
                        pelayanan yang baik.

                    </p>

                </div>

            </div>


            {{-- RESERVATION --}}

            <div class="col-lg-4 col-md-6">

                <div class="competency-card">

                    <div class="competency-icon">

                        <i class="bi bi-calendar-check"></i>

                    </div>

                    <h3>
                        Reservation
                    </h3>

                    <p>

                        Memahami proses pemesanan kamar,
                        pencatatan reservasi, komunikasi
                        dengan pelanggan, serta pengelolaan
                        data pemesanan.

                    </p>

                </div>

            </div>


            {{-- COMMUNICATION --}}

            <div class="col-lg-4 col-md-6">

                <div class="competency-card">

                    <div class="competency-icon">

                        <i class="bi bi-chat-dots"></i>

                    </div>

                    <h3>
                        Hospitality Communication
                    </h3>

                    <p>

                        Melatih kemampuan komunikasi,
                        etika pelayanan, bahasa yang baik,
                        dan sikap profesional dalam
                        menghadapi tamu.

                    </p>

                </div>

            </div>


            {{-- HOTEL OPERATION --}}

            <div class="col-lg-4 col-md-6">

                <div class="competency-card">

                    <div class="competency-icon">

                        <i class="bi bi-building"></i>

                    </div>

                    <h3>
                        Hotel Operation
                    </h3>

                    <p>

                        Mengenal berbagai aktivitas
                        operasional hotel dan bagaimana
                        setiap bagian bekerja sama dalam
                        memberikan pelayanan kepada tamu.

                    </p>

                </div>

            </div>

        </div>

    </div>

</section>



{{-- =====================================================
     FASILITAS
===================================================== --}}

<section class="facility-section">

    <div class="container">

        <div class="row align-items-center g-5">

            <div class="col-lg-5">

                <div class="section-label">
                    PEMBELAJARAN
                </div>

                <h2 class="section-title">

                    Belajar melalui
                    <span>
                        praktik nyata.
                    </span>

                </h2>

                <p class="section-description">

                    Pembelajaran Perhotelan dirancang agar
                    peserta didik tidak hanya memahami teori,
                    tetapi juga mampu menerapkannya dalam
                    situasi praktik.

                </p>

            </div>


            <div class="col-lg-7">

                <div class="row g-3">

                    <div class="col-md-6">

                        <div class="facility-card">

                            <i class="bi bi-building"></i>

                            <h4>
                                Simulasi Hotel
                            </h4>

                            <p>
                                Pembelajaran melalui simulasi
                                lingkungan kerja hotel.
                            </p>

                        </div>

                    </div>


                    <div class="col-md-6">

                        <div class="facility-card">

                            <i class="bi bi-person-workspace"></i>

                            <h4>
                                Praktik Pelayanan
                            </h4>

                            <p>
                                Melatih keterampilan pelayanan
                                dan komunikasi dengan tamu.
                            </p>

                        </div>

                    </div>


                    <div class="col-md-6">

                        <div class="facility-card">

                            <i class="bi bi-briefcase"></i>

                            <h4>
                                Pengalaman Industri
                            </h4>

                            <p>
                                Mempersiapkan peserta didik
                                menghadapi lingkungan kerja.
                            </p>

                        </div>

                    </div>


                    <div class="col-md-6">

                        <div class="facility-card">

                            <i class="bi bi-award"></i>

                            <h4>
                                Sikap Profesional
                            </h4>

                            <p>
                                Membentuk disiplin, tanggung
                                jawab, etika dan hospitality.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>



{{-- =====================================================
     PROSPEK KARIER
===================================================== --}}

<section
    class="career-section"
    id="karier">

    <div class="container">

        <div class="text-center career-heading">

            <div class="section-label">
                PROSPEK KARIER
            </div>

            <h2 class="section-title">

                Setelah lulus,
                <span>
                    bisa menjadi apa?
                </span>

            </h2>

            <p class="section-description mx-auto">

                Kompetensi yang diperoleh dapat menjadi dasar
                untuk melanjutkan pendidikan maupun memasuki
                berbagai bidang pekerjaan di industri hospitality.

            </p>

        </div>


        <div class="row g-4 justify-content-center">

            <div class="col-lg-3 col-md-6">

                <div class="career-card">

                    <i class="bi bi-person-workspace"></i>

                    <h4>
                        Front Office
                    </h4>

                    <p>
                        Pelayanan dan operasional kantor depan.
                    </p>

                </div>

            </div>


            <div class="col-lg-3 col-md-6">

                <div class="career-card">

                    <i class="bi bi-house-heart"></i>

                    <h4>
                        Housekeeping
                    </h4>

                    <p>
                        Pengelolaan kebersihan dan kenyamanan hotel.
                    </p>

                </div>

            </div>


            <div class="col-lg-3 col-md-6">

                <div class="career-card">

                    <i class="bi bi-headset"></i>

                    <h4>
                        Guest Service
                    </h4>

                    <p>
                        Memberikan pelayanan dan membantu kebutuhan tamu.
                    </p>

                </div>

            </div>


            <div class="col-lg-3 col-md-6">

                <div class="career-card">

                    <i class="bi bi-briefcase"></i>

                    <h4>
                        Hospitality
                    </h4>

                    <p>
                        Berkarier di berbagai bidang industri hospitality.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>


{{-- =====================================================
     PARALLAX CTA
===================================================== --}}

<section class="culinary-parallax">

    <div class="culinary-parallax-overlay"></div>

    <div class="container">

        <div class="culinary-parallax-content">

            <div class="section-label">
                SMK PGRI 3 DENPASAR
            </div>


            <h2>
                Jadikan kreativitasmu
                <br>
                sebagai keahlian.
            </h2>


            <p>
                Belajar, berkarya, dan kembangkan potensi
                di dunia kuliner bersama SMK PGRI 3 Denpasar.
            </p>

        </div>

    </div>

</section>


@endsection