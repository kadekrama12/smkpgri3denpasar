@extends('layouts.admin')

@section('title', 'Edit Riwayat')

@section('content')

<div class="container-fluid">

    <x-admin.page-header
        title="Edit Riwayat"
        :subtitle="$item->title"
        :back="route('admin.sejarah.index')"
        back-label="Kembali" />


    <x-admin.alert />


    <form action="{{ route('admin.sejarah.update', $item) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')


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
                                       value="{{ old('title', $item->title) }}"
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
                                       value="{{ old('tahun', $item->tahun) }}">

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
                                          class="form-control @error('description') is-invalid @enderror">{{ old('description', $item->description) }}</textarea>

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
                                       value="{{ old('sort_order', $item->sort_order) }}"
                                       min="0">

                            </div>


                            <div class="col-md-6 d-flex align-items-end">

                                <div class="form-check form-switch mb-2">
                                    <input type="checkbox"
                                           class="form-check-input"
                                           name="is_active"
                                           id="is_active"
                                           value="1"
                                           {{ old('is_active', $item->is_active) ? 'checked' : '' }}>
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
                            label="Gambar Riwayat"
                            :value="$item->image" />


                        <button type="submit"
                                class="btn btn-primary w-100">
                            <i class="bi bi-save me-1"></i>
                            Perbarui Riwayat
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


    {{-- =========================================================
         HAPUS
         | Form hapus sengaja diletakkan DI LUAR form
         | update di atas. HTML tidak mengizinkan
         | form bersarang.
    ========================================================== --}}

    <div class="card border-0 shadow-sm border-danger">

        <div class="card-body p-4">

            <h6 class="fw-bold text-danger mb-2">
                <i class="bi bi-exclamation-triangle me-2"></i>
                Hapus Riwayat
            </h6>

            <p class="text-muted mb-3">
                Data yang sudah dihapus tidak dapat dikembalikan.
            </p>

            <form action="{{ route('admin.sejarah.destroy', $item) }}"
                  method="POST"
                  onsubmit="return confirm('Yakin ingin menghapus riwayat ini?');">

                @csrf
                @method('DELETE')

                <button type="submit"
                        class="btn btn-outline-danger">
                    <i class="bi bi-trash me-1"></i>
                    Hapus Riwayat
                </button>

            </form>

        </div>

    </div>

</div>

@endsection