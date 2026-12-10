@extends('layouts.admin')

@section('title', 'Kelola Beranda')

@section('content')

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold mb-1">
                Kelola Beranda
            </h2>

            <p class="text-muted mb-0">
                Kelola seluruh konten yang tampil pada halaman utama
                website SMK PGRI 3 DENPASAR.
            </p>
        </div>

        <a href="{{ route('admin.dashboard') }}"
           class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left me-1"></i>

            Kembali ke Dashboard

        </a>

    </div>


    {{-- INFORMASI --}}
    <div class="alert alert-primary border-0 shadow-sm">

        <div class="d-flex">

            <i class="bi bi-info-circle fs-4 me-3"></i>

            <div>

                <strong>
                    Pengelolaan Halaman Beranda
                </strong>

                <div class="small mt-1">
                    Dari halaman ini administrator dapat mengelola
                    konten yang tampil pada halaman utama website.
                </div>

            </div>

        </div>

    </div>


    {{-- MODUL BERANDA --}}
    <div class="row g-4">


        {{-- HERO SLIDER --}}
        <div class="col-md-6 col-xl-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex align-items-center mb-3">

                        <div class="bg-primary bg-opacity-10
                                    text-primary rounded-3 p-3 me-3">

                            <i class="bi bi-images fs-3"></i>

                        </div>

                        <div>

                            <h5 class="fw-bold mb-1">
                                Hero Slider
                            </h5>

                            <small class="text-muted">
                                Slider utama halaman depan
                            </small>

                        </div>

                    </div>


                    <p class="text-muted">

                        Kelola gambar, judul, deskripsi dan tombol
                        yang tampil pada bagian paling atas halaman
                        Beranda.

                    </p>


                    <a href="{{ route('admin.beranda.hero.index') }}"
   class="btn btn-primary w-100">

    <i class="bi bi-gear me-1"></i>

    Kelola Hero Slider

</a>

                </div>

            </div>

        </div>


        {{-- PROFIL --}}
        <div class="col-md-6 col-xl-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex align-items-center mb-3">

                        <div class="bg-success bg-opacity-10
                                    text-success rounded-3 p-3 me-3">

                            <i class="bi bi-building fs-3"></i>

                        </div>

                        <div>

                            <h5 class="fw-bold mb-1">
                                Profil Singkat
                            </h5>

                            <small class="text-muted">
                                Tentang sekolah
                            </small>

                        </div>

                    </div>


                    <p class="text-muted">

                        Kelola informasi singkat sekolah
                        yang ditampilkan pada halaman Beranda.

                    </p>


                     <a href="{{ route('admin.beranda.profil.index') }}"
               class="btn btn-primary w-100">

                <i class="bi bi-gear me-1"></i>
                Kelola Profil Singkat

            </a>

                </div>

            </div>

        </div>


        {{-- PROGRAM --}}
        <div class="col-md-6 col-xl-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex align-items-center mb-3">

                        <div class="bg-warning bg-opacity-10
                                    text-warning rounded-3 p-3 me-3">

                            <i class="bi bi-mortarboard fs-3"></i>

                        </div>

                        <div>

                            <h5 class="fw-bold mb-1">
                                Program Keahlian
                            </h5>

                            <small class="text-muted">
                                Perhotelan & Kuliner
                            </small>

                        </div>

                    </div>


                    <p class="text-muted">

                        Kelola program keahlian yang ditampilkan
                        pada halaman utama.

                    </p>


                    <a href="{{ route('admin.program.index') }}"
                       class="btn btn-outline-warning w-100">

                        <i class="bi bi-gear me-1"></i>

                        Kelola Program Keahlian

                    </a>

                </div>

            </div>

        </div>


        {{-- PARTNERSHIP --}}
        <div class="col-md-6 col-xl-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex align-items-center mb-3">

                        <div class="bg-info bg-opacity-10
                                    text-info rounded-3 p-3 me-3">

                            <i class="bi bi-handshake fs-3"></i>

                        </div>

                        <div>

                            <h5 class="fw-bold mb-1">
                                Partnership
                            </h5>

                            <small class="text-muted">
                                Dunia industri
                            </small>

                        </div>

                    </div>


                    <p class="text-muted">

                        Kelola logo perusahaan dan mitra
                        industri sekolah.

                    </p>


                    <a href="{{ route('admin.partnership.index') }}"
                       class="btn btn-outline-info w-100">

                        <i class="bi bi-gear me-1"></i>

                        Kelola Partnership

                    </a>

                </div>

            </div>

        </div>


        {{-- SERAGAM --}}
        <div class="col-md-6 col-xl-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex align-items-center mb-3">

                        <div class="bg-danger bg-opacity-10
                                    text-danger rounded-3 p-3 me-3">

                            <i class="bi bi-person-bounding-box fs-3"></i>

                        </div>

                        <div>

                            <h5 class="fw-bold mb-1">
                                Seragam
                            </h5>

                            <small class="text-muted">
                                Senin sampai Jumat
                            </small>

                        </div>

                    </div>


                    <p class="text-muted">

                        Kelola foto seragam siswa
                        yang ditampilkan pada halaman Beranda.

                    </p>


                    <a href="{{ route('admin.seragam.index') }}"
                       class="btn btn-outline-danger w-100">

                        <i class="bi bi-gear me-1"></i>

                        Kelola Seragam

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection