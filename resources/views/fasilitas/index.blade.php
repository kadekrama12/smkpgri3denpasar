@extends('layouts.app')

@section('title', 'Fasilitas - SMK PGRI 3 Denpasar')

@section('content')


{{-- =====================================================
     HERO
===================================================== --}}

<section class="about-page-hero">

    <div class="about-page-hero-overlay"></div>

    <div class="container">

        <div class="about-page-hero-content">

            <div class="section-label">
                SARANA DAN PRASARANA
            </div>

            <h1>
                Fasilitas
                <span>Sekolah</span>
            </h1>

            <p>
                Fasilitas pendukung yang tersedia
                untuk mendukung kegiatan belajar
                dan mengajar di SMK PGRI 3 Denpasar.
            </p>

        </div>

    </div>

</section>


{{-- =====================================================
     DAFTAR FASILITAS
===================================================== --}}

<section class="fasilitas-section">

    <div class="container">

        <div class="text-center mb-5">

            <div class="section-label">
                DAFTAR FASILITAS
            </div>

            <h2 class="section-title">
                Sarana yang
                <span>mendukung belajar.</span>
            </h2>

        </div>


        @if ($items->isEmpty())

            <div class="empty-state">

                <i class="bi bi-building"></i>

                <h5>Fasilitas Belum Ditambahkan</h5>

                <p>
                    Daftar fasilitas akan tampil di sini
                    setelah ditambahkan melalui
                    Dashboard Admin.
                </p>

            </div>

        @else

            <div class="row g-4">

                @foreach ($items as $item)

                    <div class="col-lg-4 col-md-6">

                        <div class="fasilitas-card">

                            <div class="fasilitas-foto">

                                <img src="{{ asset('storage/' . $item->image) }}"
                                     alt="{{ $item->nama }}">

                            </div>

                            <div class="fasilitas-isi">

                                <h3>
                                    {{ $item->nama }}
                                </h3>

                                @if ($item->deskripsi)
                                    <p>
                                        {{ $item->deskripsi }}
                                    </p>
                                @endif

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>


            {{-- PAGINASI --}}

            @if ($items->hasPages())

                <nav class="fasilitas-pagination"
                     aria-label="Navigasi halaman fasilitas">

                    {{ $items->onEachSide(1)->links() }}

                </nav>

            @endif

        @endif

    </div>

</section>


@endsection