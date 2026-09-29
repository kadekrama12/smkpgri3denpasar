@extends('layouts.app')

@php

    $specialNavbar = 'partials.navbar-kuliner';

@endphp

@section('title', 'Kuliner - SMK PGRI 3 Denpasar')

@section('content')

{{-- =====================================================
     HERO KULINER
===================================================== --}}

<section class="major-hero culinary-hero">

    <div class="major-hero-overlay"></div>

    <div class="container">

        <div class="major-hero-content">

            <div class="major-breadcrumb">

                <a href="{{ url('') }}">
                    Home
                </a>

                <i class="bi bi-chevron-right"></i>

                <span>
                    Kuliner
                </span>

            </div>


            <div class="major-label">
                PROGRAM KEAHLIAN
            </div>


            <h1>
                Kuliner
            </h1>


            <p>
                Mengembangkan kreativitas, keterampilan, dan
                profesionalisme dalam bidang pengolahan makanan
                dan minuman untuk mempersiapkan generasi yang
                kompeten di industri kuliner.
            </p>


            <div class="major-hero-buttons">

                <a href="#tentang-kuliner"
                   class="btn btn-primary">

                    Pelajari Program

                    <i class="bi bi-arrow-down"></i>

                </a>


                <a href="#karier-kuliner"
                   class="btn btn-outline-light">

                    Prospek Karier

                </a>

            </div>

        </div>

    </div>

</section>



{{-- =====================================================
     TENTANG KULINER
===================================================== --}}

<section
    class="major-about"
    id="tentang-kuliner">

    <div class="container">

        <div class="row align-items-center g-5">

            <div class="col-lg-6">

                <div class="major-image">

                    <img
                        src="{{ asset('assets/images/program/kuliner.jpg') }}"
                        alt="Program Keahlian Kuliner SMK PGRI 3 Denpasar"
                    >

                    <div class="major-image-badge">

                        <strong>
                            KULINER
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

                    Mengembangkan keterampilan
                    <span>
                        di dunia kuliner.
                    </span>

                </h2>


                <p class="major-text">

                    Program Keahlian Kuliner SMK PGRI 3 Denpasar
                    merupakan program pendidikan yang membekali
                    peserta didik dengan pengetahuan dan keterampilan
                    dalam pengolahan makanan dan minuman serta
                    pelayanan di bidang kuliner.

                </p>


                <p class="major-text">

                    Peserta didik tidak hanya belajar mengenai teknik
                    memasak, tetapi juga memahami pemilihan bahan,
                    pengolahan makanan, penyajian, kebersihan dan
                    sanitasi, pengelolaan dapur, hingga pengembangan
                    kreativitas dan peluang usaha di bidang kuliner.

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
                            Teknik pengolahan makanan dan minuman
                        </span>

                    </div>


                    <div>

                        <i class="bi bi-check-circle-fill"></i>

                        <span>
                            Kreativitas dalam penyajian makanan
                        </span>

                    </div>


                    <div>

                        <i class="bi bi-check-circle-fill"></i>

                        <span>
                            Penerapan kebersihan dan sanitasi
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

                Peserta didik mendapatkan berbagai keterampilan
                yang berkaitan dengan pengolahan makanan,
                minuman, pelayanan, dan pengelolaan usaha kuliner.

            </p>

        </div>


        <div class="row g-4">


            {{-- PENGOLAHAN MAKANAN --}}

            <div class="col-lg-4 col-md-6">

                <div class="competency-card">

                    <div class="competency-icon">

                        <i class="bi bi-egg-fried"></i>

                    </div>

                    <h3>
                        Pengolahan Makanan
                    </h3>

                    <p>

                        Mempelajari berbagai teknik pengolahan
                        bahan makanan menjadi hidangan yang
                        berkualitas, aman, dan memiliki cita rasa
                        yang baik.

                    </p>

                </div>

            </div>



            {{-- PASTRY --}}

            <div class="col-lg-4 col-md-6">

                <div class="competency-card">

                    <div class="competency-icon">

                        <i class="bi bi-cake2"></i>

                    </div>

                    <h3>
                        Pastry & Bakery
                    </h3>

                    <p>

                        Mengenal teknik pembuatan berbagai produk
                        pastry dan bakery, mulai dari persiapan bahan,
                        proses pengolahan hingga penyajian.

                    </p>

                </div>

            </div>



            {{-- MINUMAN --}}

            <div class="col-lg-4 col-md-6">

                <div class="competency-card">

                    <div class="competency-icon">

                        <i class="bi bi-cup-straw"></i>

                    </div>

                    <h3>
                        Pengolahan Minuman
                    </h3>

                    <p>

                        Mempelajari pembuatan dan penyajian berbagai
                        jenis minuman dengan memperhatikan rasa,
                        tampilan, kebersihan, dan standar pelayanan.

                    </p>

                </div>

            </div>



            {{-- FOOD PRESENTATION --}}

            <div class="col-lg-4 col-md-6">

                <div class="competency-card">

                    <div class="competency-icon">

                        <i class="bi bi-stars"></i>

                    </div>

                    <h3>
                        Food Presentation
                    </h3>

                    <p>

                        Mengembangkan kreativitas dalam menata dan
                        menyajikan makanan agar memiliki tampilan
                        yang menarik dan menggugah selera.

                    </p>

                </div>

            </div>



            {{-- SANITASI --}}

            <div class="col-lg-4 col-md-6">

                <div class="competency-card">

                    <div class="competency-icon">

                        <i class="bi bi-shield-check"></i>

                    </div>

                    <h3>
                        Hygiene & Sanitasi
                    </h3>

                    <p>

                        Menerapkan prinsip kebersihan, keamanan
                        pangan, sanitasi peralatan, serta menjaga
                        kebersihan lingkungan kerja dapur.

                    </p>

                </div>

            </div>



            {{-- KITCHEN OPERATION --}}

            <div class="col-lg-4 col-md-6">

                <div class="competency-card">

                    <div class="competency-icon">

                        <i class="bi bi-shop"></i>

                    </div>

                    <h3>
                        Kitchen Operation
                    </h3>

                    <p>

                        Mengenal pengelolaan dapur, persiapan kerja,
                        penggunaan peralatan, pembagian tugas, dan
                        alur kerja dalam operasional kuliner.

                    </p>

                </div>

            </div>

        </div>

    </div>

</section>



{{-- =====================================================
     PEMBELAJARAN PRAKTIK
===================================================== --}}

<section class="facility-section">

    <div class="container">

        <div class="row align-items-center g-5">

            <div class="col-lg-5">

                <div class="section-label">
                    PEMBELAJARAN
                </div>

                <h2 class="section-title">

                    Dari dapur sekolah
                    <span>
                        menuju dunia industri.
                    </span>

                </h2>

                <p class="section-description">

                    Pembelajaran Kuliner mengutamakan keseimbangan
                    antara pengetahuan dan praktik sehingga peserta
                    didik dapat mengembangkan keterampilan memasak,
                    kreativitas, kedisiplinan, dan tanggung jawab.

                </p>

            </div>


            <div class="col-lg-7">

                <div class="row g-3">


                    <div class="col-md-6">

                        <div class="facility-card">

                            <i class="bi bi-fire"></i>

                            <h4>
                                Praktik Memasak
                            </h4>

                            <p>
                                Melatih berbagai teknik dasar dan
                                lanjutan dalam pengolahan makanan.
                            </p>

                        </div>

                    </div>



                    <div class="col-md-6">

                        <div class="facility-card">

                            <i class="bi bi-cake2"></i>

                            <h4>
                                Pastry & Bakery
                            </h4>

                            <p>
                                Mengembangkan keterampilan dalam
                                pembuatan produk pastry dan bakery.
                            </p>

                        </div>

                    </div>



                    <div class="col-md-6">

                        <div class="facility-card">

                            <i class="bi bi-palette"></i>

                            <h4>
                                Food Styling
                            </h4>

                            <p>
                                Mengembangkan kreativitas dalam
                                penyajian dan penataan makanan.
                            </p>

                        </div>

                    </div>



                    <div class="col-md-6">

                        <div class="facility-card">

                            <i class="bi bi-shop-window"></i>

                            <h4>
                                Kewirausahaan
                            </h4>

                            <p>
                                Mengenal peluang usaha dan pengelolaan
                                bisnis di bidang kuliner.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>



{{-- =====================================================
     KEUNGGULAN
===================================================== --}}

<section class="culinary-advantage">

    <div class="container">

        <div class="text-center competency-heading">

            <div class="section-label">
                KEUNGGULAN PROGRAM
            </div>

            <h2 class="section-title">

                Belajar kuliner dengan
                <span>
                    kreativitas.
                </span>

            </h2>

        </div>


        <div class="row g-4">


            <div class="col-lg-3 col-md-6">

                <div class="advantage-card">

                    <div class="advantage-number">
                        01
                    </div>

                    <h4>
                        Kreatif
                    </h4>

                    <p>
                        Mengembangkan ide dan kreativitas
                        dalam menciptakan produk kuliner.
                    </p>

                </div>

            </div>



            <div class="col-lg-3 col-md-6">

                <div class="advantage-card">

                    <div class="advantage-number">
                        02
                    </div>

                    <h4>
                        Terampil
                    </h4>

                    <p>
                        Menguasai keterampilan pengolahan
                        makanan dan minuman.
                    </p>

                </div>

            </div>



            <div class="col-lg-3 col-md-6">

                <div class="advantage-card">

                    <div class="advantage-number">
                        03
                    </div>

                    <h4>
                        Profesional
                    </h4>

                    <p>
                        Membentuk sikap kerja yang disiplin,
                        bertanggung jawab, dan profesional.
                    </p>

                </div>

            </div>



            <div class="col-lg-3 col-md-6">

                <div class="advantage-card">

                    <div class="advantage-number">
                        04
                    </div>

                    <h4>
                        Entrepreneur
                    </h4>

                    <p>
                        Mendorong peserta didik mengenal dan
                        mengembangkan peluang usaha kuliner.
                    </p>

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
    id="karier-kuliner">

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

                Kompetensi Kuliner dapat menjadi bekal untuk
                bekerja di industri makanan dan minuman,
                melanjutkan pendidikan, maupun membangun
                usaha sendiri.

            </p>

        </div>


        <div class="row g-4 justify-content-center">


            {{-- CHEF --}}

            <div class="col-lg-3 col-md-6">

                <div class="career-card">

                    <i class="bi bi-fire"></i>

                    <h4>
                        Chef / Cook
                    </h4>

                    <p>
                        Bekerja dalam pengolahan dan
                        produksi makanan.
                    </p>

                </div>

            </div>



            {{-- PASTRY --}}

            <div class="col-lg-3 col-md-6">

                <div class="career-card">

                    <i class="bi bi-cake2"></i>

                    <h4>
                        Pastry Chef
                    </h4>

                    <p>
                        Mengembangkan produk pastry,
                        bakery, dan dessert.
                    </p>

                </div>

            </div>



            {{-- F&B --}}

            <div class="col-lg-3 col-md-6">

                <div class="career-card">

                    <i class="bi bi-cup-hot"></i>

                    <h4>
                        Food & Beverage
                    </h4>

                    <p>
                        Berkarier di bidang makanan dan
                        minuman pada industri hospitality.
                    </p>

                </div>

            </div>



            {{-- ENTREPRENEUR --}}

            <div class="col-lg-3 col-md-6">

                <div class="career-card">

                    <i class="bi bi-shop"></i>

                    <h4>
                        Wirausaha Kuliner
                    </h4>

                    <p>
                        Mengembangkan bisnis makanan,
                        minuman, bakery, atau catering.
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