@extends('layouts.admin')

@section('title', 'Tambah Profil Singkat')

@section('content')

<div class="container-fluid">

    {{-- Header --}}

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

        <div>

            <h3 class="fw-bold mb-1">
                Tambah Profil Singkat
            </h3>

            <p class="text-muted mb-0">
                Isi profil singkat yang tampil di beranda website.
            </p>

        </div>


        <a href="{{ route('admin.beranda.profil.index') }}"
           class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left me-1"></i>
            Kembali

        </a>

    </div>


    {{-- Error --}}

    @if ($errors->any())

        <div class="alert alert-danger border-0 shadow-sm">

            <div class="fw-bold mb-2">

                <i class="bi bi-exclamation-triangle me-1"></i>

                Terdapat kesalahan:

            </div>

            <ul class="mb-0">

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif


    <div class="card profile-form-card shadow-sm">

        <div class="card-body p-4">

            <form id="profileForm"
                  action="{{ route('admin.beranda.profil.store') }}"
                  method="POST">

                @csrf


                {{-- Judul --}}

                <div class="mb-4">

                    <label for="title"
                           class="form-label fw-semibold">

                        Judul Profil

                    </label>

                    <input type="text"
                           id="title"
                           name="title"
                           class="form-control @error('title') is-invalid @enderror"
                           value="{{ old('title') }}"
                           placeholder="Contoh: Profil Singkat SMK PGRI 3 Denpasar"
                           required>

                    @error('title')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                {{-- Deskripsi --}}

                <x-admin.quill
                    name="description"
                    label="Deskripsi Profil"
                    placeholder="Tulis deskripsi profil sekolah di sini..."
                    :value="old('description')"
                />


                {{-- YouTube --}}

                <div class="mb-4">

                    <label for="youtube_url"
                           class="form-label fw-semibold">

                        Link Video YouTube

                    </label>


                    <div class="input-group">

                        <span class="input-group-text">

                            <i class="bi bi-youtube text-danger"></i>

                        </span>


                        <input type="url"
                               id="youtube_url"
                               name="youtube_url"
                               class="form-control @error('youtube_url') is-invalid @enderror"
                               value="{{ old('youtube_url') }}"
                               placeholder="https://www.youtube.com/watch?v=xxxxxxxx">

                    </div>


                    <div class="form-text">

                        Masukkan link video YouTube profil sekolah.

                    </div>


                    {{-- Preview --}}

                    <div id="youtubePreview"
                         class="youtube-preview">

                        <div class="fw-semibold mb-2">
                            Preview Video
                        </div>

                        <iframe id="youtubeFrame"
                                src=""
                                title="Preview Video YouTube"
                                allowfullscreen>
                        </iframe>

                    </div>

                </div>


                {{-- Status --}}

                <div class="mb-4">

                    <div class="form-check form-switch">

                        <input type="checkbox"
                               class="form-check-input"
                               id="is_active"
                               name="is_active"
                               value="1"
                               {{ old('is_active', true) ? 'checked' : '' }}>

                        <label class="form-check-label"
                               for="is_active">

                            Aktifkan Profil Singkat

                        </label>

                    </div>

                </div>


                {{-- Tombol --}}

                <div class="d-flex gap-2">

                    <button type="submit"
                            id="submitButton"
                            class="btn btn-primary">

                        <i class="bi bi-save me-1"></i>
                        Simpan Perubahan

                    </button>


                    <a href="{{ route('admin.beranda.profil.index') }}"
                       class="btn btn-light">

                        Batal

                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection


@push('styles')

<style>

    .profile-form-card {
        border: 0;
        border-radius: 18px;
    }

    .youtube-preview {
        margin-top: 20px;
    }

    .youtube-preview iframe {
        width: 100%;
        max-width: 760px;
        aspect-ratio: 16 / 9;
        border: 0;
        border-radius: 14px;
    }

</style>

@endpush


@push('scripts')

<script>

document.addEventListener('DOMContentLoaded', function () {

    /*
    |-------------------------------------------------------------------------
    | YOUTUBE
    |-------------------------------------------------------------------------
    */

    const youtubeInput =
        document.getElementById('youtube_url');

    const youtubePreview =
        document.getElementById('youtubePreview');

    const youtubeFrame =
        document.getElementById('youtubeFrame');


    function getYoutubeId(url) {

        if (!url) {
            return null;
        }

        const regex =
            /(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([^&?\/\s]+)/;

        const match =
            url.match(regex);

        return match
            ? match[1]
            : null;

    }


    function updateYoutubePreview() {

        const url =
            youtubeInput.value.trim();

        const videoId =
            getYoutubeId(url);

        if (videoId) {

            youtubeFrame.src =
                'https://www.youtube.com/embed/' + videoId;

            youtubePreview.style.display =
                'block';

        } else {

            youtubeFrame.src = '';

            youtubePreview.style.display =
                'none';

        }

    }


    youtubeInput.addEventListener(
        'input',
        updateYoutubePreview
    );


    updateYoutubePreview();

});

</script>

@endpush
