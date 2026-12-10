@extends('layouts.admin')

@section('title', 'Edit Hero Slider')

@section('content')

<div class="container-fluid">

    <div class="mb-4">

        <h2 class="fw-bold">
            Edit Hero Slider
        </h2>

        <p class="text-muted">
            Perbarui informasi hero slider.
        </p>

    </div>


    <form
        action="{{ route('admin.beranda.hero.update', $hero) }}"
        method="POST"
        enctype="multipart/form-data"
    >

        @csrf
        @method('PUT')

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
                                value="{{ old('title', $hero->title) }}"
                                class="form-control"
                                required
                            >

                        </div>


                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                Subjudul
                            </label>

                            <input
                                type="text"
                                name="subtitle"
                                value="{{ old('subtitle', $hero->subtitle) }}"
                                class="form-control"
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
                            >{{ old('description', $hero->description) }}</textarea>

                        </div>


                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label fw-semibold">
                                    Teks Tombol
                                </label>

                                <input
                                    type="text"
                                    name="button_text"
                                    value="{{ old('button_text', $hero->button_text) }}"
                                    class="form-control"
                                >

                            </div>


                            <div class="col-md-6 mb-3">

                                <label class="form-label fw-semibold">
                                    Link Tombol
                                </label>

                                <input
                                    type="text"
                                    name="button_url"
                                    value="{{ old('button_url', $hero->button_url) }}"
                                    class="form-control"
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
                                    value="{{ old('sort_order', $hero->sort_order) }}"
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
                                        {{ $hero->is_active ? 'checked' : '' }}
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
                            Gambar Saat Ini
                        </label>

                        <img
                            src="{{ asset('storage/' . $hero->image) }}"
                            alt="{{ $hero->title }}"
                            class="img-fluid rounded mb-3"
                            style="
                                width:100%;
                                height:200px;
                                object-fit:cover;
                                object-position: {{ $hero->object_position }};
                            "
                        >


                        <label class="form-label fw-semibold">
                            Ganti Gambar
                        </label>

                        <input
                            type="file"
                            name="image"
                            class="form-control"
                            accept=".jpg,.jpeg,.png,.webp"
                        >

                        <div class="form-text">
                            Kosongkan jika tidak ingin mengganti gambar.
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

                        Simpan Perubahan

                    </button>

                </div>

            </div>

        </div>

    </form>

</div>

@endsection