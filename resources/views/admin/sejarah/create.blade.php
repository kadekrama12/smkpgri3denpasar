@extends('layouts.admin')

@section('title', 'Tambah Riwayat')

@section('content')

<div class="container-fluid">

    <x-admin.page-header
        title="Tambah Riwayat"
        subtitle="Tambahkan satu milestone perjalanan sekolah."
        :back="route('admin.sejarah.index')"
        back-label="Kembali" />


    <x-admin.alert />


    <form action="{{ route('admin.sejarah.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="row g-4">

            <div class="col-lg-8">

                <div class="card border-0 shadow-sm">

                    <div class="card-body p-4">

                        <div class="row g-3">

                            <div class="col-md-8">

                                <label class="form-label fw-semibold">
                                    Judul
                                    <span class="text-danger">*</span>
                                </label>

                                <input type="text"
                                       name="title"
                                       class="form-control @error('title') is-invalid @enderror"
                                       value="{{ old('title') }}"
                                       placeholder="Contoh: Berdiri dan mulai beroperasi"
                                       required>

                                @error('title')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            <div class="col-md-4">

                                <label class="form-label fw-semibold">
                                    Tahun
                                </label>

                                <input type="text"
                                       name="tahun"
                                       class="form-control @error('tahun') is-invalid @enderror"
                                       value="{{ old('tahun') }}"
                                       placeholder="Contoh: 1990">

                                @error('tahun')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            <div class="col-12">

                                <label class="form-label fw-semibold">
                                    Deskripsi
                                </label>

                                <textarea name="description"
                                          rows="6"
                                          class="form-control @error('description') is-invalid @enderror"
                                          placeholder="Ceritakan Perjalanan sekolah pada periode ini">{{ old('description') }}</textarea>

                                @error('description')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            <div class="col-md-6">

                                <label class="form-label fw-semibold">
                                    Urutan Tampil
                                </label>

                                <input type="number"
                                       name="sort_order"
                                       class="form-control"
                                       value="{{ old('sort_order', 0) }}"
                                       min="0">

                                <div class="form-text">
                                    Angka kecil tampil lebih dulu.
                                </div>

                            </div>


                            <div class="col-md-6 d-flex align-items-end">

                                <div class="form-check form-switch mb-2">
                                    <input type="checkbox"
                                           class="form-check-input"
                                           name="is_active"
                                           id="is_active"
                                           value="1"
                                           {{ old('is_active', true) ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold"
                                           for="is_active">
                                        Tampilkan
                                    </label>
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>


            <div class="col-lg-4">

                <div class="card border-0 shadow-sm"
                     style="position: sticky; top: 100px;">

                    <div class="card-body p-4">

                        <x-admin.image-upload
                            name="image"
                            label="Gambar Riwayat" />


                        <button type="submit"
                                class="btn btn-primary w-100">
                            <i class="bi bi-save me-1"></i>
                            Simpan Riwayat
                        </button>

                        <a href="{{ route('admin.sejarah.index') }}"
                           class="btn btn-light w-100 mt-2">
                            Batal
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </form>

</div>

@endsection