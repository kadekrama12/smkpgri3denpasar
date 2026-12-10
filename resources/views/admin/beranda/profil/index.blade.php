@extends('layouts.admin')

@section('title', 'Profil Singkat')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

        <div>

            <h3 class="fw-bold mb-1">
                Profil Singkat
            </h3>

            <p class="text-muted mb-0">
                Kelola informasi profil singkat yang ditampilkan di halaman Beranda.
            </p>

        </div>


        <a href="{{ route('admin.beranda') }}"
           class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Beranda

        </a>

    </div>


    {{-- Alert sukses --}}
    @if (session('success'))

        <div class="alert alert-success border-0 shadow-sm">

            <i class="bi bi-check-circle me-2"></i>

            {{ session('success') }}

        </div>

    @endif


    {{-- Alert info --}}
    @if (session('info'))

        <div class="alert alert-info border-0 shadow-sm">

            <i class="bi bi-info-circle me-2"></i>

            {{ session('info') }}

        </div>

    @endif


    @if (!$profile)

        {{-- Belum ada profil --}}
        <div class="card border-0 shadow-sm">

            <div class="card-body text-center py-5">

                <div class="mb-3">

                    <i class="bi bi-file-earmark-text display-3 text-muted"></i>

                </div>

                <h5 class="fw-bold">
                    Profil Singkat Belum Dibuat
                </h5>

                <p class="text-muted">
                    Silakan tambahkan Profil Singkat sekolah.
                </p>


                @if (auth()->user()?->bolehFitur('create'))

                <a href="{{ route('admin.beranda.profil.create') }}"
                   class="btn btn-primary">

                    <i class="bi bi-plus-circle me-1"></i>

                    Tambah Profil Singkat

                </a>

                @endif

            </div>

        </div>

    @else

        {{-- Profil tersedia --}}
        <div class="card border-0 shadow-sm">

            <div class="card-body p-4">


                {{-- Header Card --}}
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">

                    <div>

                        <span class="badge
                            {{ $profile->is_active
                                ? 'bg-success-subtle text-success'
                                : 'bg-secondary-subtle text-secondary' }}
                            mb-2">

                            <i class="bi
                                {{ $profile->is_active
                                    ? 'bi-check-circle'
                                    : 'bi-x-circle' }}
                                me-1">
                            </i>

                            {{ $profile->is_active ? 'Aktif' : 'Nonaktif' }}

                        </span>


                        <h4 class="fw-bold mb-1">

                            {{ $profile->title }}

                        </h4>


                        <small class="text-muted">

                            Terakhir diperbarui:
                            {{ $profile->updated_at->format('d M Y, H:i') }}

                        </small>

                    </div>


                    {{-- Action --}}
                    <div class="d-flex flex-wrap gap-2">

                        <a href="{{ route('admin.beranda.profil.edit', ['profile' => $profile->id]) }}"
                           class="btn btn-primary">

                            <i class="bi bi-pencil-square me-1"></i>

                            Edit

                        </a>


                        <form action="{{ route('admin.beranda.profil.toggle', ['profile' => $profile->id]) }}"
                              method="POST">

                            @csrf
                            @method('PATCH')

                            <button type="submit"
                                    class="btn btn-outline-warning">

                                <i class="bi bi-power me-1"></i>

                                {{ $profile->is_active
                                    ? 'Nonaktifkan'
                                    : 'Aktifkan' }}

                            </button>

                        </form>


                        <form action="{{ route('admin.beranda.profil.destroy', ['profile' => $profile->id]) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus Profil Singkat ini?');">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-outline-danger">

                                <i class="bi bi-trash me-1"></i>

                                Hapus

                            </button>

                        </form>

                    </div>

                </div>


                <hr>


                {{-- Deskripsi --}}
                <div class="mb-5">

                    <h6 class="fw-bold mb-3">

                        <i class="bi bi-text-paragraph me-2"></i>

                        Deskripsi

                    </h6>


                    <div class="p-4 bg-light rounded-4">

                        {{-- Pratinjau isi dari editor Quill --}}
                        @richtext($profile->description)

                    </div>

                </div>


                {{-- YouTube --}}
                <div>

                    <h6 class="fw-bold mb-3">

                        <i class="bi bi-youtube text-danger me-2"></i>

                        Video Profil YouTube

                    </h6>


                    @if($profile->youtube_url)

                        @php

                            preg_match(
                                '/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([^&?\/\s]+)/',
                                $profile->youtube_url,
                                $matches
                            );

                            $youtubeId = $matches[1] ?? null;

                        @endphp


                        @if($youtubeId)

                            <div class="ratio ratio-16x9"
                                 style="max-width: 800px;">

                                <iframe
                                    src="https://www.youtube.com/embed/{{ $youtubeId }}"
                                    title="Video Profil SMK PGRI 3 Denpasar"
                                    allowfullscreen
                                    class="rounded-4">
                                </iframe>

                            </div>

                            <div class="mt-3">

                                <a href="{{ $profile->youtube_url }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="btn btn-outline-danger">

                                    <i class="bi bi-youtube me-1"></i>

                                    Buka di YouTube

                                </a>

                            </div>

                        @else

                            <div class="alert alert-warning">

                                Link YouTube tidak valid.

                            </div>

                        @endif

                    @else

                        <div class="alert alert-light border">

                            <i class="bi bi-info-circle me-2"></i>

                            Belum ada video YouTube yang ditambahkan.

                        </div>

                    @endif

                </div>

            </div>

        </div>

    @endif

</div>

@endsection