@extends('layouts.admin')

@section('title', 'Visi & Misi')

@section('content')

<div class="container-fluid">

    <x-admin.page-header
        title="Visi & Misi"
        subtitle="Arah dan tujuan SMK PGRI 3 DENPASAR."
        :back="route('admin.dashboard')"
        back-label="Dashboard">

        <x-slot:actions>
            <a href="{{ route('admin.visi.edit') }}"
               class="btn btn-primary">
                <i class="bi bi-pencil-square me-1"></i>
                {{ $visiMisi ? 'Edit' : 'Isi Sekarang' }}
            </a>
        </x-slot:actions>

    </x-admin.page-header>


    <x-admin.alert />


    @if (!$visiMisi)

        <x-admin.empty
            icon="bullseye"
            title="Visi & Misi Belum Diisi"
            subtitle="Tetapkan visi dan misi sekolah agar tampil di halaman depan."
            :action="route('admin.visi.edit')"
            action-label="Isi Visi & Misi" />

    @else

        <div class="row g-4">

            {{-- VISI --}}
            <div class="col-lg-6">

                <div class="card border-0 shadow-sm h-100">

                    <div class="card-body p-4">

                        <span class="badge bg-primary mb-3">
                            VISI
                        </span>

                        <h5 class="fw-bold mb-3">
                            {{ $visiMisi->title }}
                        </h5>

                        @if ($visiMisi->subtitle)
                            <p class="text-muted">
                                {{ $visiMisi->subtitle }}
                            </p>
                        @endif

                        @if ($visiMisi->visi)
                            <div class="profile-description">
                                {!! nl2br(e($visiMisi->visi)) !!}
                            </div>
                        @else
                            <p class="text-muted mb-0">
                                Isi visi belum diisi.
                            </p>
                        @endif

                    </div>

                </div>

            </div>


            {{-- MISI --}}
            <div class="col-lg-6">

                <div class="card border-0 shadow-sm h-100">

                    <div class="card-body p-4">

                        <span class="badge bg-success mb-3">
                            MISI
                        </span>

                        @if ($visiMisi->misi)
                            <div class="profile-description">
                                {!! nl2br(e($visiMisi->misi)) !!}
                            </div>
                        @else
                            <p class="text-muted mb-0">
                                Isi misi belum diisi.
                            </p>
                        @endif

                    </div>

                </div>

            </div>

        </div>

    @endif

</div>

@endsection