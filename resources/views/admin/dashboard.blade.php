@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

<div class="container-fluid">

    {{-- =========================================================
         HERO
    ========================================================== --}}

    <div class="dash-hero mb-4">

        <div class="row align-items-center g-4">

            <div class="col-lg-8">

                <span class="dash-hero-badge">
                    <i class="bi bi-shield-check"></i>
                    {{ strtoupper(
                        auth()->user()->role_label
                    ) }}
                </span>

                <h2>
                    Halo, {{ auth()->user()->name }}! 👋
                </h2>

                <p>
                    @if (auth()->user()?->isOsis())
                        Kelola konten Berita SMK PGRI 3 DENPASAR
                        dari satu tempat. Pilih modul di bawah untuk
                        mulai mengelola.
                    @else
                        Kelola seluruh konten website SMK PGRI 3 DENPASAR
                        dari satu tempat. Pilih modul di bawah untuk
                        mulai mengelola.
                    @endif
                </p>

            </div>


            <div class="col-lg-4">

                <div class="dash-hero-date">

                    <small>Hari ini</small>

                    <strong>
                        {{ now()->translatedFormat('l') }}
                    </strong>

                    <strong style="font-size: 15px;">
                        {{ now()->translatedFormat('d F Y') }}
                    </strong>

                </div>

            </div>

        </div>

    </div>


    {{-- =========================================================
         STATISTIK
    ========================================================== --}}

    <div class="d-flex flex-wrap justify-content-between
                align-items-end gap-2 mb-3">

        <div>

            <h4 class="fw-bold mb-1">
                Statistik Konten
            </h4>

            <p class="text-muted mb-0">
                Total {{ number_format($totalContent, 0, ',', '.') }}
                @if (auth()->user()?->isOsis())
                    berita tersimpan.
                @else
                    konten tersimpan di seluruh modul.
                @endif
            </p>

        </div>

    </div>


    <div class="row g-3 mb-4">

        @foreach ($stats as $stat)

            <div class="col-6 col-lg-3">

                <a href="{{ route($stat['route']) }}"
                   class="text-decoration-none">

                    <div class="card dash-stat">

                        <div class="card-body">

                            <div class="d-flex
                                        justify-content-between
                                        align-items-start">

                                <div>

                                    <div class="dash-stat-label">
                                        {{ $stat['label'] }}
                                    </div>

                                    <div class="dash-stat-value
                                                text-{{ $stat['color'] }}">
                                        {{ $stat['value'] }}
                                    </div>

                                </div>


                                <div class="dash-stat-icon
                                            bg-{{ $stat['color'] }}
                                            bg-opacity-10
                                            text-{{ $stat['color'] }}">

                                    <i class="bi {{ $stat['icon'] }}"></i>

                                </div>

                            </div>

                        </div>

                    </div>

                </a>

            </div>

        @endforeach

    </div>


    <div class="row g-4">

        {{-- =====================================================
             MODUL
        ===================================================== --}}

        <div class="col-xl-8">

            <div class="card border-0 shadow-sm mb-4">

                <div class="card-body p-4">

                    <h5 class="fw-bold mb-1">
                        Modul Konten
                    </h5>

                    <p class="text-muted mb-4">
                        @if (auth()->user()?->isOsis())
                            Modul yang bisa Anda kelola.
                        @else
                            Semua modul yang tersedia di dashboard.
                        @endif
                    </p>


                    <div class="row g-3">

                        @foreach ($modules as $module)

                            <div class="col-md-6">

                                <a href="{{ route($module['route']) }}"
                                   class="dash-module">

                                    <div class="dash-module-icon
                                                bg-{{ $module['color'] }}
                                                bg-opacity-10
                                                text-{{ $module['color'] }}">

                                        <i class="bi {{ $module['icon'] }}"></i>

                                    </div>

                                    <div class="flex-grow-1
                                                min-width-0">

                                        <h6 class="dash-module-title">
                                            {{ $module['title'] }}
                                        </h6>

                                        <p class="dash-module-desc">
                                            {{ $module['desc'] }}
                                        </p>

                                    </div>

                                    <span class="dash-module-count">
                                        {{ $module['count'] }}
                                    </span>

                                    <i class="bi bi-chevron-right
                                              dash-module-arrow"></i>

                                </a>

                            </div>

                        @endforeach

                    </div>

                </div>

            </div>


            {{-- =================================================
                 AKTIVITAS TERBARU
            ================================================= --}}

            <div class="card border-0 shadow-sm">

                <div class="card-body p-4">

                    <h5 class="fw-bold mb-1">
                        Aktivitas Terbaru
                    </h5>

                    <p class="text-muted mb-3">
                        Data yang baru ditambahkan.
                    </p>


                    @forelse ($activities as $activity)

                        <div class="dash-activity-item">

                            <div class="dash-activity-icon
                                        bg-{{ $activity['color'] }}
                                        bg-opacity-10
                                        text-{{ $activity['color'] }}">

                                <i class="bi {{ $activity['icon'] }}"></i>

                            </div>

                            <div class="flex-grow-1
                                        min-width-0">

                                <div class="dash-activity-title">
                                    {{ $activity['title'] }}
                                </div>

                                <div class="dash-activity-time">
                                    {{ $activity['label'] }}
                                    &middot;
                                    {{ \Illuminate\Support\Carbon::parse($activity['time'])->diffForHumans() }}
                                </div>

                            </div>

                        </div>

                    @empty

                        <div class="text-center py-4">

                            <i class="bi bi-inbox
                                      display-6 text-muted"></i>

                            <p class="text-muted mt-2 mb-0">
                                Belum ada aktivitas.
                                Mulai tambahkan konten
                                melalui modul di atas.
                            </p>

                        </div>

                    @endforelse

                </div>

            </div>

        </div>


        {{-- =====================================================
             SIDEBAR KANAN
        ===================================================== --}}

        <div class="col-xl-4">

            {{-- KELENGKAPAN --}}

            <div class="card border-0 shadow-sm mb-4">

                <div class="card-body p-4">

                    <div class="d-flex justify-content-between
                                align-items-center mb-3">

                        <h5 class="fw-bold mb-0">
                            Kelengkapan
                        </h5>

                        <span class="badge bg-primary">
                            {{ $progress['overall'] }}%
                        </span>

                    </div>

                    <p class="text-muted mb-4">
                        Modul yang belum terisi masih kosong
                        dan belum tampil di halaman depan.
                    </p>


                    <div class="mb-3">

                        <div class="d-flex justify-content-between
                                    mb-1">

                            <span class="text-muted small">
                                {{ $progress['overall'] }}% modul terisi
                            </span>

                        </div>

                        <div class="dash-progress">

                            <div class="dash-progress-bar
                                        bg-primary"
                                 style="width: {{ $progress['overall'] }}%">
                            </div>

                        </div>

                    </div>


                    <div class="mt-4">

                        @foreach ($progress['items'] as $item)

                            <a href="{{ route($item['route']) }}"
                               class="text-decoration-none">

                                <div class="d-flex
                                            justify-content-between
                                            align-items-center
                                            py-2">

                                    <span class="small
                                                 {{ $item['total'] > 0 ? 'text-dark fw-semibold' : 'text-muted' }}">
                                        @if ($item['total'] > 0)
                                            <i class="bi bi-check-circle-fill
                                                      text-success me-1"></i>
                                        @else
                                            <i class="bi bi-circle
                                                      text-muted me-1"></i>
                                        @endif

                                        {{ $item['label'] }}
                                    </span>

                                    <span class="badge
                                                 {{ $item['total'] > 0 ? 'bg-success-subtle text-success' : 'bg-light text-muted' }}">
                                        {{ $item['total'] }}
                                    </span>

                                </div>

                            </a>

                        @endforeach

                    </div>

                </div>

            </div>


            {{-- AKSES CEPAT --}}

            <div class="card border-0 shadow-sm">

                <div class="card-body p-4">

                    <h5 class="fw-bold mb-3">
                        Aksi Cepat
                    </h5>

                    <div class="d-grid gap-2">

                        <a href="{{ route('admin.beranda.hero.create') }}"
                           class="btn btn-primary text-start">
                            <i class="bi bi-plus-circle me-2"></i>
                            Tambah Hero Slider
                        </a>

                        <a href="{{ route('admin.berita.create') }}"
                           class="btn btn-outline-primary text-start">
                            <i class="bi bi-newspaper me-2"></i>
                            Tambah Berita
                        </a>

                        <a href="{{ route('admin.galeri.create') }}"
                           class="btn btn-outline-info text-start">
                            <i class="bi bi-image me-2"></i>
                            Upload Galeri
                        </a>


                        <a href="{{ route('admin.pengaturan.edit') }}"
                           class="btn btn-outline-secondary text-start">
                            <i class="bi bi-gear me-2"></i>
                            Pengaturan Situs
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
