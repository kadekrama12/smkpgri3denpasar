@extends('layouts.admin')

@section('title', 'Tambah Langkah Prakerin')

@section('content')

<div class="container-fluid">

    <x-admin.page-header
        title="Tambah Langkah Kegiatan"
        subtitle="Tambahkan satu tahap kegiatan prakerin."
        :back="route('admin.prakerin.alur.index')"
        back-label="Kembali" />


    <x-admin.alert />


    <x-admin.tabs :items="[
        ['label' => 'Tentang', 'url' => route('admin.prakerin.index')],
        ['label' => 'Alur Kegiatan', 'url' => route('admin.prakerin.alur.index'), 'active' => true],
        ['label' => 'Dokumen', 'url' => route('admin.prakerin.dokumen.index')],
    ]" />


    <div class="card border-0 shadow-sm">

        <div class="card-body p-4">

            <form action="{{ route('admin.prakerin.alur.store') }}"
                  method="POST">

                @csrf

                <div class="row g-3">

                    <div class="col-md-4">

                        <label class="form-label fw-semibold">
                            Urutan
                        </label>

                        <input type="number"
                               name="urutan"
                               class="form-control @error('urutan') is-invalid @enderror"
                               value="{{ old('urutan', 0) }}"
                               min="0">

                        @error('urutan')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    <div class="col-md-8">

                        <label class="form-label fw-semibold">
                            Judul Langkah
                            <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="judul"
                               class="form-control @error('judul') is-invalid @enderror"
                               value="{{ old('judul') }}"
                               placeholder="Contoh: Persiapan &amp; Pembekalan"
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
                                  rows="4"
                                  class="form-control @error('deskripsi') is-invalid @enderror"
                                  placeholder="Penjelasan singkat langkah kegiatan.">{{ old('deskripsi') }}</textarea>

                        @error('deskripsi')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    <div class="col-12">

                        <div class="form-check form-switch">
                            <input type="checkbox"
                                   class="form-check-input"
                                   name="is_active"
                                   id="is_active"
                                   value="1"
                                   {{ old('is_active', true) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold"
                                   for="is_active">
                                Tampilkan di halaman publik
                            </label>
                        </div>

                    </div>

                </div>


                <button type="submit"
                        class="btn btn-primary mt-3">
                    <i class="bi bi-save me-1"></i>
                    Simpan Langkah
                </button>

                <a href="{{ route('admin.prakerin.alur.index') }}"
                   class="btn btn-light mt-3">
                    Batal
                </a>

            </form>

        </div>

    </div>

</div>

@endsection
