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

            <x-breadcrumb :items="[
                ['label' => 'Humas', 'url' => null],
                ['label' => 'Alumni', 'url' => null],
            ]" />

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

            @foreach ($items->pluck('program')->filter()->unique() as $program)
                <button
                    class="alumni-filter-btn"
                    data-filter="{{ Str::slug($program) }}"
                >
                    {{ Str::headline($program) }}
                </button>
            @endforeach

        </div>



        {{-- =================================================
             ALUMNI GRID
        ================================================== --}}

        <div class="row g-4 alumni-grid">

            @forelse ($items as $item)

                <div
                    class="col-lg-4 col-md-6 alumni-item"
                    data-category="{{ Str::slug($item->program) }}"
                >

                    <div class="alumni-card">

                        <div class="alumni-photo">

                            @if ($item->foto)
                                <img
                                    src="{{ asset('storage/' . $item->foto) }}"
                                    alt="{{ $item->nama }}"
                                >
                            @endif

                            @if ($item->tahun_lulus)
                                <div class="alumni-batch">
                                    Angkatan {{ $item->tahun_lulus }}
                                </div>
                            @endif

                        </div>


                        <div class="alumni-content">

                            @if ($item->program)
                                <div class="alumni-major">
                                    {{ Str::upper($item->program) }}
                                </div>
                            @endif


                            <h3>
                                {{ $item->nama }}
                            </h3>


                            @if ($item->jabatan || $item->perusahaan)
                                <div class="alumni-career">

                                    <i class="bi bi-briefcase-fill"></i>

                                    <span>
                                        {{ collect([
                                            $item->jabatan,
                                            $item->perusahaan,
                                        ])->filter()->join(' - ') }}
                                    </span>

                                </div>
                            @endif


                            @if ($item->testimoni)
                                <div class="alumni-testimonial">

                                    <i class="bi bi-quote"></i>

                                    <p>
                                        {{ $item->testimoni }}
                                    </p>

                                </div>
                            @endif

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12">

                    <div class="text-center py-5">

                        <i class="bi bi-people
                                  display-4 text-muted"></i>

                        <h3 class="mt-3">
                            Belum Ada Data Alumni
                        </h3>

                        <p class="text-muted">
                            Data alumni dapat dikelola
                            melalui Dashboard Admin.
                        </p>

                    </div>

                </div>

            @endforelse

        </div>


        {{-- PAGINASI --}}

        @if ($items->hasPages())

            {{-- PAGINASI
                 Hanya muncul kalau data
                 lebih dari 6.
            --}}
            <nav class="alumni-pagination"
                 aria-label="Navigasi halaman alumni">

                {{ $items->onEachSide(1)->links() }}

            </nav>

        @endif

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