@extends('layouts.admin')

@section('title', 'Prakrin')

@section('content')

<div class="container-fluid">

    <x-admin.page-header
        title="Prakrin"
        subtitle="Kelola informasi kegiatan Praktek Kerja Industri."
        :back="route('admin.dashboard')"
        back-label="Dashboard" />


    <x-admin.alert />


    <x-admin.tabs :items="[
        ['label' => 'Tentang', 'url' => route('admin.prakerin.index'), 'active' => true],
        ['label' => 'Alur Kegiatan', 'url' => route('admin.prakerin.alur.index')],
        ['label' => 'Dokumen', 'url' => route('admin.prakerin.dokumen.index')],
    ]" />


    <div class="card border-0 shadow-sm">

        <div class="card-body p-4">

            <form action="{{ route('admin.prakerin.info.update') }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="row g-3">

                    <div class="col-12">

                        <label class="form-label fw-semibold">
                            Judul
                            <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="judul"
                               class="form-control @error('judul') is-invalid @enderror"
                               value="{{ old('judul', $info->judul ?? '') }}"
                               placeholder="Contoh: Tentang Prakerin"
                               required>

                        @error('judul')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    <div class="col-12">

                        <label class="form-label fw-semibold">
                            Deskripsi
                            <span class="text-danger">*</span>
                        </label>

                        <textarea name="deskripsi"
                                  rows="8"
                                  class="form-control @error('deskripsi') is-invalid @enderror"
                                  placeholder="Penjelasan singkat tentang kegiatan prakerin.">{{ old('deskripsi', $info->deskripsi ?? '') }}</textarea>

                        @error('deskripsi')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                        <div class="form-text">
                            Teks ini ditampilkan di bagian "Tentang Prakerin"
                            pada halaman publik.
                        </div>

                    </div>

                </div>


                <button type="submit"
                        class="btn btn-primary mt-3">
                    <i class="bi bi-save me-1"></i>
                    Simpan Tentang Prakerin
                </button>

            </form>

        </div>

    </div>

</div>

@endsection
