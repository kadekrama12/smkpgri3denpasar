@extends('layouts.app')

@section('title', 'Detail Lowongan - ' . $lowongan->posisi . ' - SMK PGRI 3 Denpasar')

@section('content')


<section class="about-page-hero">

    <div class="about-page-hero-overlay"></div>

    <div class="container">

        <div class="about-page-hero-content">

            <x-breadcrumb :items="[
                ['label' => 'Humas', 'url' => null],
                ['label' => 'BKK', 'url' => route('humas.bkk')],
                ['label' => 'Detail Lowongan', 'url' => null],
            ]" />

            <div class="section-label">
                INFO LOWONGAN KERJA
            </div>

            <h1>
                {{ $lowongan->posisi }}
            </h1>

            <p>
                {{ $lowongan->perusahaan }}
            </p>

        </div>

    </div>

</section>


<section class="humas-section">

    <div class="container">

        <div class="humas-detail-card">

            <div class="humas-lowongan-meta">

                <span class="humas-badge">
                    {{ $lowongan->tipe_kerja }}
                </span>

                @if ($lowongan->jurusan)
                    <span class="humas-badge is-soft">
                        {{ $lowongan->jurusan }}
                    </span>
                @endif

                @if ($lowongan->batas_waktu)
                    <span class="humas-badge">
                        Batas:
                        {{ $lowongan->batas_waktu->format('d M Y') }}
                    </span>
                @endif

            </div>

            @if ($lowongan->daftar_skill)
                <div class="humas-lowongan-meta">
                    @foreach ($lowongan->daftar_skill as $skill)
                        <span class="humas-skill">
                            {{ $skill }}
                        </span>
                    @endforeach
                </div>
            @endif

            @if ($lowongan->deskripsi)
                <p class="humas-detail-deskripsi">
                    {{ $lowongan->deskripsi }}
                </p>
            @endif

            <div class="mt-4 d-flex flex-wrap gap-2">

                @if ($lowongan->link_detail)
                    <a href="{{ $lowongan->link_detail }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="btn btn-primary">
                        <i class="bi bi-box-arrow-up-right me-1"></i>
                        Buka Detail Lowongan
                    </a>
                @endif

                <a href="{{ route('humas.bkk') }}"
                   class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>
                    Kembali ke BKK
                </a>

            </div>

        </div>

    </div>

</section>


@endsection
