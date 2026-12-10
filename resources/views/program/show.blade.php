@extends('layouts.app')

@section('title', $program->title . ' - SMK PGRI 3 Denpasar')

@section('content')


{{-- =====================================================
     HERO
===================================================== --}}

<section class="major-hero"
         @if ($program->hero_image)
             style="background-image:
                linear-gradient(90deg,
                    rgba(15,23,42,.95),
                    rgba(15,23,42,.55),
                    rgba(15,23,42,.2)),
                url('{{ asset('storage/' . $program->hero_image) }}');"
         @endif>

    <div class="container">

        <div class="major-hero-content">

            <div class="major-breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <i class="bi bi-chevron-right"></i>
                <span>{{ $program->title }}</span>
            </div>

            <div class="major-label">
                PROGRAM KEAHLIAN
            </div>

            <h1>
                {{ $program->title }}
            </h1>

            @if ($program->tagline)
                <p>{{ $program->tagline }}</p>
            @endif

        </div>

    </div>

</section>


{{-- =====================================================
     TENTANG
===================================================== --}}

<section class="major-about">

    <div class="container">

        <div class="row align-items-center g-5">

            <div class="col-lg-6">

                @php
                    /*
                     | Foto utama dan foto tambahan
                     | digabung jadi satu daftar
                     | supaya bisa ditampilkan
                     | sebagai slider.
                     */
                    $fotoProgram = array_values(
                        array_filter(
                            array_merge(
                                [$program->image ?? null],
                                $program->images ?? []
                            )
                        )
                    );
                @endphp

                @if (count($fotoProgram) > 0)

                    @if (count($fotoProgram) > 1)

                        <div class="program-photo-slider"
                             data-program-slider>

                            <div class="program-photo-track"
                                 data-program-track
                                 tabindex="0"
                                 role="group"
                                 aria-label="Galeri foto program, dapat digeser">

                                @foreach ($fotoProgram as $foto)
                                    <div class="program-photo-item">
                                        <img src="{{ asset('storage/' . $foto) }}"
                                             alt="{{ $program->title }}">
                                    </div>
                                @endforeach

                            </div>

                            <button class="program-photo-arrow program-photo-prev"
                                    type="button"
                                    data-program-prev
                                    aria-label="Foto sebelumnya">
                                <i class="bi bi-chevron-left"></i>
                            </button>

                            <button class="program-photo-arrow program-photo-next"
                                    type="button"
                                    data-program-next
                                    aria-label="Foto berikutnya">
                                <i class="bi bi-chevron-right"></i>
                            </button>

                            <div class="program-photo-counter"
                                 data-program-counter></div>

                        </div>

                    @else

                        <div class="major-image">
                            <img src="{{ asset('storage/' . $fotoProgram[0]) }}"
                                 alt="{{ $program->title }}">
                        </div>

                    @endif

                @endif

            </div>


            <div class="col-lg-6">

                <div class="section-label">
                    TENTANG PROGRAM
                </div>

                <h2 class="section-title">
                    Persiapan profesi
                    <span>yang aplikatif.</span>
                </h2>

                @if ($program->description)
                    <p class="major-text">
                        {!! nl2br(e($program->description)) !!}
                    </p>
                @endif

                @if ($program->overview)
                    <div class="major-text">
                        {!! nl2br(e($program->overview)) !!}
                    </div>
                @endif

                @if (! empty($program->kompetensi))
                    <div class="major-check-list">
                        @foreach ($program->kompetensi as $item)
                            <div>
                                <i class="bi bi-check-circle-fill"></i>
                                <span>{{ $item }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif

            </div>

        </div>

    </div>

</section>


{{-- =====================================================
     KOMPETENSI
===================================================== --}}

@if (! empty($program->kompetensi))

    <section class="competency-section">

        <div class="container">

            <div class="text-center competency-heading">

                <div class="section-label">
                    KOMPETENSI PEMBELAJARAN
                </div>

                <h2 class="section-title">
                    Apa yang akan
                    <span>dipelajari?</span>
                </h2>

            </div>


            <div class="row g-4 justify-content-center">

                @foreach ($program->kompetensi as $index => $item)
                    <div class="col-md-6 col-lg-4">
                        <div class="competency-card">
                            <div class="competency-icon">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <h3>{{ $item }}</h3>
                        </div>
                    </div>
                @endforeach

            </div>

        </div>

    </section>

@endif


{{-- =====================================================
     FASILITAS & KARIER
===================================================== --}}

@if (! empty($program->fasilitas) || ! empty($program->karier))

    <section class="facility-section">

        <div class="container">

            <div class="row g-4">

                @if (! empty($program->fasilitas))
                    <div class="col-lg-6">
                        <div class="section-label">FASILITAS</div>
                        <h2 class="section-title mb-4">
                            Sarana yang
                            <span>mendukung.</span>
                        </h2>

                        <div class="row g-3">
                            @foreach ($program->fasilitas as $item)
                                <div class="col-md-6">
                                    <div class="facility-card">
                                        <i class="bi bi-building"></i>
                                        <h3>{{ $item }}</h3>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if (! empty($program->karier))
                    <div class="col-lg-6">
                        <div class="section-label">KARIER</div>
                        <h2 class="section-title mb-4">
                            Peluang di
                            <span>industri.</span>
                        </h2>

                        <div class="row g-3">
                            @foreach ($program->karier as $item)
                                <div class="col-md-6">
                                    <div class="facility-card">
                                        <i class="bi bi-briefcase"></i>
                                        <h3>{{ $item }}</h3>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

            </div>

        </div>

    </section>

@endif


{{-- =====================================================
     CTA
===================================================== --}}

<section class="major-cta">

    <div class="container">

        <div class="major-cta-content text-center">

            <h2 class="text-white">
                Tertarik dengan
                {{ $program->title }}?
            </h2>

            <a href="{{ route('home') }}#kontak"
               class="btn btn-light btn-lg rounded-pill px-4">
                Hubungi Kami
                <i class="bi bi-arrow-right ms-2"></i>
            </a>

        </div>

    </div>

</section>


@endsection