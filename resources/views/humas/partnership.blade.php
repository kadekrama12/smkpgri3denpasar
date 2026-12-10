@extends('layouts.app')

@section('title', 'Partnership / Kerja Sama - SMK PGRI 3 Denpasar')

@section('content')


{{-- =====================================================
     HERO
===================================================== --}}

<section class="about-page-hero">

    <div class="about-page-hero-overlay"></div>

    <div class="container">

        <div class="about-page-hero-content">

            <x-breadcrumb :items="[
                ['label' => 'Humas', 'url' => null],
                ['label' => 'Partnership', 'url' => null],
            ]" />

            <div class="section-label">
                HUMAS
            </div>

            <h1>
                Partnership /
                <span>Kerja Sama</span>
            </h1>

            <p>
                Daftar mitra industri, dunia usaha, dan
                perguruan tinggi yang bekerja sama dengan
                SMK PGRI 3 Denpasar.
            </p>

        </div>

    </div>

</section>


{{-- =====================================================
     DAFTAR MITRA
===================================================== --}}

<section class="humas-section">

    <div class="container">

        @if (count($semuaKategori) > 1)

            {{-- ---------- FILTER KATEGORI ---------- --}}

            <div class="humas-chips">

                <a href="{{ route('humas.partnership') }}"
                   class="humas-chip {{ ! $kategori ? 'active' : '' }}">
                    Semua
                </a>

                @foreach ($semuaKategori as $satu)

                    <a href="{{ route('humas.partnership', ['kategori' => $satu]) }}"
                       class="humas-chip {{ $kategori === $satu ? 'active' : '' }}">
                        {{ $satu }}
                    </a>

                @endforeach

            </div>

        @endif


        @if ($mitra->isEmpty())

            <div class="empty-state">

                <i class="bi bi-buildings"></i>

                <h2>Data mitra belum tersedia.</h2>

                <p>
                    Daftar mitra kerja sama sekolah akan tampil
                    di sini setelah ditambahkan melalui
                    Dashboard Admin.
                </p>

            </div>

        @else

            <div class="humas-mitra-grid">

                {{--
                    | Judul section disembunyikan supaya urutan
                    | heading tetap benar (h1 -> h2 -> h3).
                --}}
                <h2 class="visually-hidden">
                    Daftar Mitra Kerja Sama
                </h2>

                @foreach ($mitra as $item)

                    <article class="humas-mitra-card">

                        <div class="humas-mitra-logo">
                            <img src="{{ asset('storage/' . $item->logo) }}"
                                 alt="{{ $item->name }}"
                                 loading="lazy">
                        </div>

                        <h3>
                            {{ $item->name }}
                        </h3>

                        @if ($item->kategori)
                            <span class="humas-mitra-kategori">
                                {{ $item->kategori }}
                            </span>
                        @endif

                        @if ($item->deskripsi)
                            <p class="humas-mitra-deskripsi">
                                {{ Str::limit(
                                    $item->deskripsi,
                                    90
                                ) }}
                            </p>
                        @endif

                        @if ($item->url)
                            <a href="{{ $item->url }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="humas-mitra-link">
                                Kunjungi Website
                                <i class="bi bi-box-arrow-up-right"></i>
                            </a>
                        @endif

                    </article>

                @endforeach

            </div>


            @if ($mitra->hasPages())

                <div class="mt-5 d-flex justify-content-center">
                    {{ $mitra->links() }}
                </div>

            @endif

        @endif

    </div>

</section>


@endsection
