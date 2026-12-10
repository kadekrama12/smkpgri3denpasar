@extends('layouts.app')

@section('title', 'BKK / Bursa Kerja Khusus - SMK PGRI 3 Denpasar')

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
                ['label' => 'BKK', 'url' => null],
            ]" />

            <div class="section-label">
                HUMAS
            </div>

            <h1>
                Bursa Kerja
                <span>Khusus</span>
            </h1>

            <p>
                Informasi Bursa Kerja Khusus (BKK) SMK PGRI 3
                Denpasar, termasuk lowongan kerja untuk
                tamatan sekolah.
            </p>

        </div>

    </div>

</section>


<section class="humas-section">

    <div class="container">

        {{-- =====================================================
             A. TENTANG BKK
        ===================================================== --}}

        <div class="humas-bagian">

            <div class="section-label">
                TENTANG BKK
            </div>

            <h2 class="humas-judul-bagian">
                {{ $info?->judul ?? 'Bursa Kerja Khusus (BKK)' }}
            </h2>

            <p class="humas-deskripsi-bagian">
                {{ $info?->deskripsi ?? 'Informasi BKK belum tersedia.' }}
            </p>

        </div>


        {{-- =====================================================
             B. TUJUAN & FUNGSI
        ===================================================== --}}

        <div class="humas-bagian">

            <div class="section-label">
                TUJUAN &amp; FUNGSI
            </div>

            <h2 class="humas-judul-bagian">
                Peran BKK bagi tamatan
            </h2>

            @if ($fungsi->isEmpty())

                <div class="empty-state">

                    <i class="bi bi-bullseye"></i>

                    <h2>Tujuan &amp; fungsi belum tersedia.</h2>

                    <p>
                        Data fungsi BKK akan tampil di sini setelah
                        ditambahkan melalui Dashboard Admin.
                    </p>

                </div>

            @else

                <div class="humas-fungsi-grid">

                    @foreach ($fungsi as $item)

                        <article class="humas-fungsi-card">

                            <span class="humas-fungsi-icon">
                                <i class="bi {{ $item->ikon }}"></i>
                            </span>

                            <h3>
                                {{ $item->judul }}
                            </h3>

                            <p>
                                {{ $item->deskripsi }}
                            </p>

                        </article>

                    @endforeach

                </div>

            @endif

        </div>


        {{-- =====================================================
             C. INFO LOWONGAN KERJA
        ===================================================== --}}

        <div class="humas-bagian">

            <div class="section-label">
                INFO LOWONGAN KERJA
            </div>

            <h2 class="humas-judul-bagian">
                Lowongan untuk tamatan
            </h2>

            {{-- ---------- FILTER ---------- --}}

            <form method="GET"
                  action="{{ route('humas.bkk') }}"
                  class="humas-filter-bar">

                <input type="search"
                       name="q"
                       value="{{ $keyword }}"
                       class="form-control humas-filter-cari"
                       placeholder="Cari posisi atau perusahaan...">

                <select name="tipe"
                        class="form-select"
                        aria-label="Filter tipe kerja">
                    <option value="">
                        Semua tipe kerja
                    </option>

                    @foreach (config('humas.tipe_kerja', []) as $satu)
                        <option value="{{ $satu }}"
                                @selected($tipe === $satu)>
                            {{ $satu }}
                        </option>
                    @endforeach
                </select>

                <select name="jurusan"
                        class="form-select"
                        aria-label="Filter jurusan">
                    <option value="">
                        Semua jurusan
                    </option>

                    @foreach (config('humas.jurusan', []) as $satu)
                        <option value="{{ $satu }}"
                                @selected($jurusan === $satu)>
                            {{ $satu }}
                        </option>
                    @endforeach
                </select>

                <button type="submit"
                        class="btn btn-primary btn-sm">
                    <i class="bi bi-funnel me-1"></i>
                    Terapkan
                </button>

                @if ($keyword || $tipe || $jurusan)
                    <a href="{{ route('humas.bkk') }}"
                       class="btn btn-outline-secondary btn-sm">
                        Reset
                    </a>
                @endif

            </form>


            @if ($lowongan->isEmpty())

                <div class="empty-state">

                    <i class="bi bi-briefcase"></i>

                    <h2>Belum ada lowongan saat ini.</h2>

                    <p>
                        Lowongan kerja yang tersedia untuk tamatan
                        akan tampil di sini.
                    </p>

                </div>

            @else

                <div class="humas-lowongan-grid">

                    @foreach ($lowongan as $item)

                        <article class="humas-lowongan-card">

                            <div class="humas-lowongan-head">

                                <span class="humas-lowongan-logo">
                                    @if ($item->logo_perusahaan)
                                        <img src="{{ asset('storage/' . $item->logo_perusahaan) }}"
                                             alt="{{ $item->perusahaan }}"
                                             loading="lazy">
                                    @else
                                        <i class="bi bi-building"></i>
                                    @endif
                                </span>

                                <div>
                                    <h3>
                                        {{ $item->posisi }}
                                    </h3>

                                    <span class="humas-lowongan-perusahaan">
                                        {{ $item->perusahaan }}
                                    </span>
                                </div>

                            </div>

                            <div class="humas-lowongan-meta">

                                <span class="humas-badge">
                                    {{ $item->tipe_kerja }}
                                </span>

                                @if ($item->jurusan)
                                    <span class="humas-badge is-soft">
                                        {{ $item->jurusan }}
                                    </span>
                                @endif

                                @if ($item->kedaluwarsa)
                                    <span class="humas-badge is-ditutup">
                                        Ditutup
                                    </span>
                                @endif

                            </div>

                            @if ($item->daftar_skill)
                                <div class="humas-lowongan-meta">
                                    @foreach ($item->daftar_skill as $skill)
                                        <span class="humas-skill">
                                            {{ $skill }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif

                            @if ($item->deskripsi)
                                <p class="humas-lowongan-deskripsi">
                                    {{ Str::limit(
                                        $item->deskripsi,
                                        180
                                    ) }}
                                </p>
                            @endif

                            <div class="humas-lowongan-foot">

                                @if ($item->batas_waktu)
                                    <span class="humas-batas-waktu">
                                        <i class="bi bi-calendar-event me-1"></i>
                                        Batas:
                                        {{ $item->batas_waktu->format('d M Y') }}
                                    </span>
                                @else
                                    <span class="humas-batas-waktu">
                                        <i class="bi bi-infinity me-1"></i>
                                        Tanpa batas waktu
                                    </span>
                                @endif

                                <a href="{{ $item->link_detail
                                        ? $item->link_detail
                                        : route('humas.bkk.lowongan', $item) }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="btn btn-primary btn-sm">
                                    Detail Lowongan
                                    <i class="bi bi-box-arrow-up-right ms-1"></i>
                                </a>

                            </div>

                        </article>

                    @endforeach

                </div>


                @if ($lowongan->hasPages())

                    <div class="mt-5 d-flex justify-content-center">
                        {{ $lowongan->links() }}
                    </div>

                @endif

            @endif

        </div>

    </div>

</section>


@endsection
