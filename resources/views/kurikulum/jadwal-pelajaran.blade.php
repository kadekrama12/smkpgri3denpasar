@extends('layouts.app')

@section('title', 'Jadwal Pelajaran - SMK PGRI 3 Denpasar')

@section('content')


{{-- =====================================================
     HERO
===================================================== --}}

<section class="about-page-hero">

    <div class="about-page-hero-overlay"></div>

    <div class="container">

        <div class="about-page-hero-content">

            <div class="section-label">
                KURIKULUM
            </div>

            <h1>
                Jadwal
                <span>Pelajaran</span>
            </h1>

            <p>
                Jadwal pelajaran kelas X, XI, XII, serta jadwal
                praktik jurusan perhotelan dan kuliner
                SMK PGRI 3 Denpasar.
            </p>

        </div>

    </div>

</section>


{{-- =====================================================
     DAFTAR JADWAL
===================================================== --}}

<section class="dokumen-section">

    <div class="container">

        {{-- ---------- TAB KATEGORI ---------- --}}

        <div class="dokumen-tabs"
             role="tablist"
             aria-label="Kategori jadwal pelajaran">

            @foreach ($daftarKategori as $key => $data)

                <a href="{{ route('kurikulum.jadwal-pelajaran', ['kategori' => $key]) }}"
                   class="dokumen-tab {{ $kategori === $key ? 'active' : '' }}"
                   role="tab"
                   aria-selected="{{ $kategori === $key ? 'true' : 'false' }}">

                    <i class="bi {{ $data['icon'] }}"></i>

                    <span>
                        {{ $data['ringkas'] }}
                    </span>

                    <small>
                        {{ $jumlahKategori[$key] ?? 0 }}
                    </small>

                </a>

            @endforeach

        </div>


        @if ($files->isEmpty())

            {{-- ---------- BELUM ADA FILE ---------- --}}

            <div class="empty-state">

                <i class="bi bi-calendar-x"></i>

                <h2>Jadwal belum tersedia</h2>

                <p>
                    File jadwal untuk kategori ini belum
                    diunggah. Silakan cek kembali nanti
                    atau hubungi sekolah.
                </p>

            </div>

        @else

            {{-- ---------- DAFTAR FILE TERBARU ---------- --}}

            <div class="dokumen-file-list">

                @foreach ($files as $file)

                    <article class="dokumen-file-card">

                        <span class="dokumen-file-icon">
                            <i class="bi bi-file-earmark-pdf"></i>
                        </span>

                        <div class="dokumen-file-info">

                            <strong>
                                {{ $file->judul }}
                            </strong>

                            <small>
                                {{ $file->tahun_ajaran }}

                                @if ($file->semester)
                                    <span class="dokumen-file-dot">•</span>
                                    {{ $file->semester }}
                                @endif

                                <span class="dokumen-file-dot">•</span>
                                Diperbarui
                                {{ $file->updated_at->format('d M Y') }}
                            </small>

                        </div>

                        <div class="dokumen-file-actions">

                            <a href="{{ $file->url }}"
                               target="_blank"
                               rel="noopener"
                               class="dokumen-file-btn">
                                <i class="bi bi-eye"></i>
                                Lihat
                            </a>

                            <a href="{{ $file->url }}"
                               download
                               class="dokumen-file-btn is-primary">
                                <i class="bi bi-download"></i>
                                Unduh
                            </a>

                        </div>

                    </article>

                @endforeach

            </div>


            @if ($files->hasPages())

                <div class="mt-4 d-flex justify-content-center">
                    {{ $files->links() }}
                </div>

            @endif


            {{-- ---------- VIEWER PDF (DESKTOP) ---------- --}}

            @if ($terbaru)

                <div class="dokumen-viewer">

                    <div class="dokumen-viewer-head">

                        <div>

                            <div class="section-label">
                                DOKUMEN TERBARU
                            </div>

                            <h2 class="dokumen-viewer-title">
                                {{ $terbaru->judul }}
                            </h2>

                            <p class="dokumen-viewer-meta">
                                {{ $terbaru->tahun_ajaran }}

                                @if ($terbaru->semester)
                                    <span class="dokumen-file-dot">•</span>
                                    {{ $terbaru->semester }}
                                @endif

                                <span class="dokumen-file-dot">•</span>
                                {{ $terbaru->ukuran }}
                            </p>

                        </div>

                        <div class="dokumen-viewer-actions">

                            <a href="{{ $terbaru->url }}"
                               download
                               class="btn btn-primary">
                                <i class="bi bi-download me-1"></i>
                                Unduh PDF
                            </a>

                            <a href="{{ $terbaru->url }}"
                               target="_blank"
                               rel="noopener"
                               class="btn btn-outline-primary">
                                <i class="bi bi-box-arrow-up-right me-1"></i>
                                Buka di tab baru
                            </a>

                        </div>

                    </div>

                    <div class="dokumen-viewer-frame">
                        <iframe src="{{ $terbaru->url }}#toolbar=1"
                                title="Pratinjau {{ $terbaru->judul }}"
                                loading="lazy"></iframe>
                    </div>

                    <p class="dokumen-viewer-note">
                        <i class="bi bi-info-circle me-1"></i>
                        Bila PDF tidak tampil di perangkat ini,
                        gunakan tombol "Buka di tab baru".
                    </p>

                </div>

            @endif

        @endif

    </div>

</section>


@endsection
