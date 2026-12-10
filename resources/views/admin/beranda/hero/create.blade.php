@extends('layouts.admin')

@section('title', 'Tambah Hero Slider')

@section('content')

<div class="container-fluid">

    <div class="mb-4">

        <h2 class="fw-bold">
            Tambah Hero Slider
        </h2>

        <p class="text-muted">
            Tambahkan slider baru untuk halaman Beranda.
        </p>

    </div>


    <form
        action="{{ route('admin.beranda.hero.store') }}"
        method="POST"
        enctype="multipart/form-data"
    >

        @csrf

        <div class="card border-0 shadow-sm">

            <div class="card-body">

                <div class="row g-4">

                    <div class="col-lg-8">

                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                Judul
                            </label>

                            <input
                                type="text"
                                name="title"
                                value="{{ old('title') }}"
                                class="form-control @error('title') is-invalid @enderror"
                                placeholder="SMK PGRI 3 DENPASAR"
                                required
                            >

                            @error('title')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>


                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                Subjudul
                            </label>

                            <input
                                type="text"
                                name="subtitle"
                                value="{{ old('subtitle') }}"
                                class="form-control"
                                placeholder="Sekolah Vokasi Pariwisata"
                            >

                        </div>


                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                Deskripsi
                            </label>

                            <textarea
                                name="description"
                                rows="5"
                                class="form-control"
                                placeholder="Tulis deskripsi slider..."
                            >{{ old('description') }}</textarea>

                        </div>


                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label fw-semibold">
                                    Teks Tombol
                                </label>

                                <input
                                    type="text"
                                    name="button_text"
                                    value="{{ old('button_text') }}"
                                    class="form-control"
                                    placeholder="Selengkapnya"
                                >

                            </div>


                            <div class="col-md-6 mb-3">

                                <label class="form-label fw-semibold">
                                    Link Tombol
                                </label>

                                <input
                                    type="text"
                                    name="button_url"
                                    value="{{ old('button_url') }}"
                                    class="form-control"
                                    placeholder="/profil"
                                >

                            </div>

                        </div>


                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label fw-semibold">
                                    Urutan
                                </label>

                                <input
                                    type="number"
                                    name="sort_order"
                                    value="{{ old('sort_order', 0) }}"
                                    min="0"
                                    class="form-control"
                                >

                            </div>


                            <div class="col-md-6 mb-3">

                                <label class="form-label fw-semibold">
                                    Status
                                </label>

                                <div class="form-check form-switch mt-2">

                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        name="is_active"
                                        value="1"
                                        checked
                                    >

                                    <label class="form-check-label">
                                        Aktif
                                    </label>

                                </div>

                            </div>

                        </div>

                    </div>


                    <div class="col-lg-4">

                        <label class="form-label fw-semibold">
                            Gambar
                        </label>

                        <input
                            type="file"
                            name="image"
                            class="form-control @error('image') is-invalid @enderror"
                            accept=".jpg,.jpeg,.png,.webp"
                            required
                        >

                        @error('image')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                        <div class="form-text">
                            JPG, JPEG, PNG atau WEBP.
                            Maksimal 4 MB.
                        </div>

                        <hr class="my-4">

                        @include('admin.beranda.hero._position')

                    </div>

                </div>

            </div>


            <div class="card-footer bg-white">

                <div class="d-flex justify-content-between">

                    <a
                        href="{{ route('admin.beranda.hero.index') }}"
                        class="btn btn-outline-secondary"
                    >
                        Batal
                    </a>

                    <button
                        type="submit"
                        class="btn btn-primary"
                    >

                        <i class="bi bi-save me-1"></i>

                        Simpan Slider

                    </button>

                </div>

            </div>

        </div>

    </form>

</div>

@endsection