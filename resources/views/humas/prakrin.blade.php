@extends('layouts.app')

@section('title', 'Prakrin / Prakerin - SMK PGRI 3 Denpasar')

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
                ['label' => 'Prakrin', 'url' => null],
            ]" />

            <div class="section-label">
                HUMAS
            </div>

            <h1>
                Prakerin
                <span>Praktik Kerja Industri</span>
            </h1>

            <p>
                Informasi kegiatan Praktek Kerja Industri
                (Prakerin) siswa SMK PGRI 3 Denpasar.
            </p>

        </div>

    </div>

</section>


<section class="humas-section">

    <div class="container">

        {{-- =====================================================
             A. TENTANG PRAKERIN
        ===================================================== --}}

        <div class="humas-bagian">

            <div class="section-label">
                TENTANG PRAKERIN
            </div>

            <h2 class="humas-judul-bagian">
                {{ $info?->judul ?? 'Praktek Kerja Industri (Prakerin)' }}
            </h2>

            <p class="humas-deskripsi-bagian">
                {{ $info?->deskripsi ?? 'Informasi prakerin belum tersedia.' }}
            </p>

        </div>


        {{-- =====================================================
             B. ALUR KEGIATAN
        ===================================================== --}}

        <div class="humas-bagian">

            <div class="section-label">
                ALUR KEGIATAN
            </div>

            <h2 class="humas-judul-bagian">
                Tahapan kegiatan prakerin
            </h2>

            @if ($alur->isEmpty())

                <div class="empty-state">

                    <i class="bi bi-list-ol"></i>

                    <h2>Alur kegiatan belum tersedia.</h2>

                    <p>
                        Tahapan prakerin akan tampil di sini setelah
                        ditambahkan melalui Dashboard Admin.
                    </p>

                </div>

            @else

                <div class="humas-alur">

                    @foreach ($alur as $item)

                        <article class="humas-alur-item">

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
             C. DOKUMEN PRAKERIN
        ===================================================== --}}

        <div class="humas-bagian">

            <div class="section-label">
                DOKUMEN PRAKERIN
            </div>

            <h2 class="humas-judul-bagian">
                Dokumen pendukung kegiatan
            </h2>

            @if ($dokumen->isEmpty())

                <div class="empty-state">

                    <i class="bi bi-file-earmark-x"></i>

                    <h2>Dokumen belum tersedia.</h2>

                    <p>
                        Dokumen prakerin akan tampil di sini setelah
                        diunggah melalui Dashboard Admin.
                    </p>

                </div>

            @else

                <div class="humas-dokumen-grid">

                    @foreach ($dokumen as $item)

                        <article class="humas-dokumen-card">

                            <span class="humas-dokumen-icon">
                                <i class="bi bi-file-earmark-text"></i>
                            </span>

                            <h3>
                                {{ $item->judul }}
                            </h3>

                            @if ($item->deskripsi)
                                <p>
                                    {{ $item->deskripsi }}
                                </p>
                            @endif

                            <div class="humas-dokumen-meta">

                                @if ($item->tipe_label)
                                    <span class="humas-badge">
                                        {{ $item->tipe_label }}
                                    </span>
                                @endif

                                <span class="humas-badge is-soft">
                                    {{ $item->sumber === 'upload'
                                        ? 'File'
                                        : 'Tautan' }}
                                </span>

                            </div>

                            <a href="{{ $item->tautan }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="btn btn-primary btn-sm">
                                <i class="bi bi-download me-1"></i>
                                {{ $item->tombol_teks ?: 'Download' }}
                            </a>

                        </article>

                    @endforeach

                </div>

            @endif

        </div>

    </div>

</section>


@endsection
