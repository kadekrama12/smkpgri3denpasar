@extends('layouts.app')

@php

    $specialNavbar = 'partials.navbar-kuliner';

@endphp

@section('title', 'Alumni - SMK PGRI 3 Denpasar')

@section('content')


{{-- =====================================================
     HERO ALUMNI
===================================================== --}}

<section class="alumni-hero">

    <div class="alumni-hero-overlay"></div>

    <div class="container">

        <div class="alumni-hero-content">

            <div class="section-label">
                JEJAK ALUMNI
            </div>

            <h1>
                Alumni
                <span>
                    SMK PGRI 3 Denpasar
                </span>
            </h1>

            <p>

                Mereka yang pernah belajar, tumbuh,
                dan berkarya bersama SMK PGRI 3 Denpasar.

            </p>

        </div>

    </div>

</section>



{{-- =====================================================
     INTRO
===================================================== --}}

<section class="alumni-intro">

    <div class="container">

        <div class="text-center">

            <div class="section-label">
                CERITA MEREKA
            </div>

            <h2 class="section-title">

                Dari sekolah menuju
                <span>
                    masa depan.
                </span>

            </h2>

            <p class="section-description mx-auto">

                Setiap alumni memiliki perjalanan yang berbeda.
                Ada yang melanjutkan pendidikan, bekerja di industri,
                maupun membangun usaha sendiri. Semua berawal dari
                pengalaman dan pembelajaran di SMK PGRI 3 Denpasar.

            </p>

        </div>

    </div>

</section>



{{-- =====================================================
     FILTER ALUMNI
===================================================== --}}

<section class="alumni-section">

    <div class="container">


        <div class="alumni-filter">

            <button
                class="alumni-filter-btn active"
                data-filter="all"
            >
                Semua Alumni
            </button>


            <button
                class="alumni-filter-btn"
                data-filter="perhotelan"
            >
                Perhotelan
            </button>


            <button
                class="alumni-filter-btn"
                data-filter="kuliner"
            >
                Kuliner
            </button>

        </div>



        {{-- =================================================
             ALUMNI GRID
        ================================================== --}}

        <div class="row g-4 alumni-grid">


            {{-- ALUMNI 1 --}}

            <div
                class="col-lg-4 col-md-6 alumni-item"
                data-category="perhotelan"
            >

                <div class="alumni-card">

                    <div class="alumni-photo">

                        <img
                            src="{{ asset('assets/images/alumni/alumni-1.jpg') }}"
                            alt="Foto Alumni"
                        >

                        <div class="alumni-batch">
                            Angkatan 2021
                        </div>

                    </div>


                    <div class="alumni-content">

                        <div class="alumni-major">
                            PERHOTELAN
                        </div>


                        <h3>
                            Nama Alumni 1
                        </h3>


                        <div class="alumni-career">

                            <i class="bi bi-briefcase-fill"></i>

                            <span>
                                Front Office Staff
                                -
                                Hotel di Bali
                            </span>

                        </div>


                        <div class="alumni-testimonial">

                            <i class="bi bi-quote"></i>

                            <p>

                                Selama bersekolah di SMK PGRI 3 Denpasar,
                                saya mendapatkan banyak pengalaman,
                                terutama dalam praktik dan bekerja sama
                                dengan teman. Pembelajaran yang saya
                                dapatkan sangat membantu ketika memasuki
                                dunia kerja.

                            </p>

                        </div>

                    </div>

                </div>

            </div>



            {{-- ALUMNI 2 --}}

            <div
                class="col-lg-4 col-md-6 alumni-item"
                data-category="kuliner"
            >

                <div class="alumni-card">

                    <div class="alumni-photo">

                        <img
                            src="{{ asset('assets/images/alumni/alumni-2.jpg') }}"
                            alt="Foto Alumni"
                        >

                        <div class="alumni-batch">
                            Angkatan 2022
                        </div>

                    </div>


                    <div class="alumni-content">

                        <div class="alumni-major">
                            KULINER
                        </div>


                        <h3>
                            Nama Alumni 2
                        </h3>


                        <div class="alumni-career">

                            <i class="bi bi-mortarboard-fill"></i>

                            <span>
                                Mahasiswa
                                -
                                Perguruan Tinggi
                            </span>

                        </div>


                        <div class="alumni-testimonial">

                            <i class="bi bi-quote"></i>

                            <p>

                                Sekolah memberikan saya dasar
                                keterampilan yang sangat berguna
                                untuk melanjutkan pendidikan.
                                Saya belajar bukan hanya tentang
                                memasak, tetapi juga disiplin,
                                tanggung jawab, dan kreativitas.

                            </p>

                        </div>

                    </div>

                </div>

            </div>



            {{-- ALUMNI 3 --}}

            <div
                class="col-lg-4 col-md-6 alumni-item"
                data-category="perhotelan"
            >

                <div class="alumni-card">

                    <div class="alumni-photo">

                        <img
                            src="{{ asset('assets/images/alumni/alumni-3.jpg') }}"
                            alt="Foto Alumni"
                        >

                        <div class="alumni-batch">
                            Angkatan 2020
                        </div>

                    </div>


                    <div class="alumni-content">

                        <div class="alumni-major">
                            PERHOTELAN
                        </div>


                        <h3>
                            Nama Alumni 3
                        </h3>


                        <div class="alumni-career">

                            <i class="bi bi-briefcase-fill"></i>

                            <span>
                                Hotel Staff
                                -
                                Hospitality Industry
                            </span>

                        </div>


                        <div class="alumni-testimonial">

                            <i class="bi bi-quote"></i>

                            <p>

                                Guru-guru memberikan banyak pengalaman
                                yang membuat saya lebih percaya diri.
                                Praktik dan kegiatan sekolah menjadi
                                bekal penting ketika saya mulai bekerja
                                di industri hospitality.

                            </p>

                        </div>

                    </div>

                </div>

            </div>



            {{-- ALUMNI 4 --}}

            <div
                class="col-lg-4 col-md-6 alumni-item"
                data-category="kuliner"
            >

                <div class="alumni-card">

                    <div class="alumni-photo">

                        <img
                            src="{{ asset('assets/images/alumni/alumni-4.jpg') }}"
                            alt="Foto Alumni"
                        >

                        <div class="alumni-batch">
                            Angkatan 2021
                        </div>

                    </div>


                    <div class="alumni-content">

                        <div class="alumni-major">
                            KULINER
                        </div>


                        <h3>
                            Nama Alumni 4
                        </h3>


                        <div class="alumni-career">

                            <i class="bi bi-shop"></i>

                            <span>
                                Entrepreneur
                                -
                                Usaha Kuliner
                            </span>

                        </div>


                        <div class="alumni-testimonial">

                            <i class="bi bi-quote"></i>

                            <p>

                                Saya belajar banyak hal di sekolah,
                                terutama tentang bagaimana mengolah
                                makanan dengan baik dan bagaimana
                                membangun kreativitas. Pengalaman
                                tersebut menjadi modal untuk memulai
                                usaha kuliner saya sendiri.

                            </p>

                        </div>

                    </div>

                </div>

            </div>



            {{-- ALUMNI 5 --}}

            <div
                class="col-lg-4 col-md-6 alumni-item"
                data-category="perhotelan"
            >

                <div class="alumni-card">

                    <div class="alumni-photo">

                        <img
                            src="{{ asset('assets/images/alumni/alumni-5.jpg') }}"
                            alt="Foto Alumni"
                        >

                        <div class="alumni-batch">
                            Angkatan 2022
                        </div>

                    </div>


                    <div class="alumni-content">

                        <div class="alumni-major">
                            PERHOTELAN
                        </div>


                        <h3>
                            Nama Alumni 5
                        </h3>


                        <div class="alumni-career">

                            <i class="bi bi-briefcase-fill"></i>

                            <span>
                                Guest Service
                                -
                                Hotel & Resort
                            </span>

                        </div>


                        <div class="alumni-testimonial">

                            <i class="bi bi-quote"></i>

                            <p>

                                Saya sangat bersyukur pernah belajar
                                di SMK PGRI 3 Denpasar. Banyak pengalaman
                                yang membentuk saya menjadi lebih
                                disiplin, percaya diri, dan siap
                                menghadapi dunia kerja.

                            </p>

                        </div>

                    </div>

                </div>

            </div>



            {{-- ALUMNI 6 --}}

            <div
                class="col-lg-4 col-md-6 alumni-item"
                data-category="kuliner"
            >

                <div class="alumni-card">

                    <div class="alumni-photo">

                        <img
                            src="{{ asset('assets/images/alumni/alumni-6.jpg') }}"
                            alt="Foto Alumni"
                        >

                        <div class="alumni-batch">
                            Angkatan 2020
                        </div>

                    </div>


                    <div class="alumni-content">

                        <div class="alumni-major">
                            KULINER
                        </div>


                        <h3>
                            Nama Alumni 6
                        </h3>


                        <div class="alumni-career">

                            <i class="bi bi-mortarboard-fill"></i>

                            <span>
                                Mahasiswa
                                -
                                Program Studi Kuliner
                            </span>

                        </div>


                        <div class="alumni-testimonial">

                            <i class="bi bi-quote"></i>

                            <p>

                                Pengalaman praktik selama sekolah
                                membuat saya lebih memahami dunia
                                kuliner. Saya juga belajar bahwa
                                ketelitian, kebersihan, dan kreativitas
                                sangat penting dalam bidang ini.

                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>



{{-- =====================================================
     ALUMNI CTA
===================================================== --}}

<section class="alumni-cta">

    <div class="container">

        <div class="alumni-cta-content text-center">

            <div class="section-label">
                KELUARGA BESAR ALUMNI
            </div>

            <h2>
                Sekali menjadi bagian sekolah,
                selamanya menjadi bagian keluarga.
            </h2>

            <p>

                Jejak dan cerita alumni menjadi inspirasi
                bagi generasi berikutnya di SMK PGRI 3 Denpasar.

            </p>

        </div>

    </div>

</section>


@endsection



@push('scripts')

<script>

document.addEventListener(
    'DOMContentLoaded',
    function () {

        const buttons =
            document.querySelectorAll(
                '.alumni-filter-btn'
            );

        const items =
            document.querySelectorAll(
                '.alumni-item'
            );


        buttons.forEach(function (button) {

            button.addEventListener(
                'click',
                function () {

                    const filter =
                        this.dataset.filter;


                    buttons.forEach(function (btn) {

                        btn.classList.remove('active');

                    });


                    this.classList.add('active');


                    items.forEach(function (item) {

                        const category =
                            item.dataset.category;


                        if (
                            filter === 'all' ||
                            category === filter
                        ) {

                            item.style.display = '';

                            setTimeout(
                                function () {

                                    item.classList.add(
                                        'alumni-visible'
                                    );

                                },
                                10
                            );

                        } else {

                            item.classList.remove(
                                'alumni-visible'
                            );

                            item.style.display = 'none';

                        }

                    });

                }
            );

        });

    }

);

</script>

@endpush