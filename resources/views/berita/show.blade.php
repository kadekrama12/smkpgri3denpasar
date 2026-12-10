@extends('layouts.app')

@section('title', $berita->title)

@section('content')


<article class="berita-detail">

    {{-- HEADER --}}

    <header class="berita-detail-header">

        <div class="container">

            <nav class="major-breadcrumb"
                 aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <i class="bi bi-chevron-right"></i>
                <a href="{{ route('berita.index') }}">Berita</a>
            </nav>

            <div class="section-label berita-kicker">
                {{ strtoupper($berita->kategori ?? 'BERITA') }}
            </div>

            <h1>{{ $berita->title }}</h1>

            <div class="berita-meta">

                @if ($berita->published_at)
                    <span>
                        <i class="bi bi-calendar3"></i>
                        {{ $berita->published_at->translatedFormat('d F Y') }}
                    </span>
                @endif

                @if ($berita->penulis)
                    <span>
                        <i class="bi bi-person"></i>
                        {{ $berita->penulis }}
                    </span>
                @endif

                {{-- JUMLAH DILIHAT --}}
                <span
                    class="berita-dilihat"
                    data-dilihat="{{ $jumlahDilihat }}">
                    <i class="bi bi-eye"></i>
                    <span data-dilihat-angka>
                        {{ number_format(
                            $jumlahDilihat, 0, ',', '.'
                        ) }}
                    </span>
                    kali dibaca
                </span>

            </div>

        </div>

    </header>


    {{-- =====================================================
         FOTO (LEBAR SEPANUH KOLOM)
    ====================================================== --}}

    @if ($berita->image)
        {{--
            | Foto ditampilkan utuh (contain) di dalam
            | kotak dengan tinggi tetap. Area sisanya
            | memakai latar blur foto yang sama supaya
            | tidak terlihat kosong.
        --}}
        <div class="container">

            <figure class="berita-detail-cover-wrap"
                    style="--cover-image: url('{{ asset('storage/' . $berita->image) }}');">

                <img src="{{ asset('storage/' . $berita->image) }}"
                     alt="{{ $berita->title }}"
                     class="berita-detail-cover">
            </figure>

        </div>
    @endif


    {{-- ISI --}}

    {{--
        | Padding container sengaja tidak memakai
        | py-5 karena jaraknya sudah diatur di
        | .berita-detail-body (lebih rapat).
    --}}
    <div class="container py-4">

        <div class="berita-detail-body mx-auto">

            @if ($berita->excerpt)
                <p class="lead">
                    {{ $berita->excerpt }}
                </p>
            @endif

            {{-- Isi berita dari editor Quill --}}
            @richtext($berita->content)

        </div>


        {{-- =====================================================
             BERITA TERBARU (ALA MEDIA)
        ====================================================== --}}

        @if (isset($beritaTerbaru) && $beritaTerbaru->isNotEmpty())

            <div class="berita-terbaru">

                <h2 class="berita-terbaru-judul">
                    Berita Terbaru
                </h2>

                <div class="row g-4">

                    @foreach ($beritaTerbaru as $item)

                        <div class="col-6 col-md-4 col-lg-3">

                            <article class="berita-terbaru-item">

                                <a href="{{ route('berita.show', $item->slug) }}">

                                    @if ($item->image)
                                        <span class="berita-terbaru-foto">
                                            <img src="{{ asset('storage/' . $item->image) }}"
                                                 alt="{{ $item->title }}"
                                                 loading="lazy">
                                        </span>
                                    @endif

                                    <span class="berita-terbaru-kategori">
                                        {{ strtoupper(
                                            $item->kategori ?? 'BERITA'
                                        ) }}
                                    </span>

                                    <h3>
                                        {{ $item->title }}
                                    </h3>

                                    <time datetime="{{ $item->published_at?->toDateString() }}">
                                        {{ $item->published_at
                                            ? $item->published_at
                                                ->translatedFormat('d M Y')
                                            : '' }}
                                    </time>

                                </a>

                            </article>

                        </div>

                    @endforeach

                </div>

            </div>

        @endif


        {{-- =====================================================
             LIKE
        ====================================================== --}}

        <div class="berita-interaksi mx-auto">

            <button type="button"
                    class="btn-like {{ $sudahLike ? 'is-liked' : '' }}"
                    data-like-button
                    data-url="{{ route('berita.like', $berita->slug) }}"
                    aria-pressed="{{ $sudahLike ? 'true' : 'false' }}">

                <i class="bi bi-heart{{ $sudahLike ? '-fill' : '' }}"></i>

                <span data-like-count>
                    {{ number_format(
                        $jumlahLike, 0, ',', '.'
                    ) }}
                </span>

                <span data-like-label>
                    {{ $sudahLike ? 'Disukai' : 'Sukai' }}
                </span>

            </button>

        </div>


        {{-- =====================================================
             KOMENTAR
        ====================================================== --}}

        <div class="berita-komentar mx-auto">

            <h2 class="berita-komentar-judul">
                <i class="bi bi-chat-square-text"></i>
                Komentar
                <span class="badge bg-primary-subtle text-primary">
                    {{ number_format(
                        $komentar->count(), 0, ',', '.'
                    ) }}
                </span>
            </h2>


            {{-- FORM --}}

            @if (session('sukses'))
                <div class="alert alert-success border-0">
                    <i class="bi bi-check-circle me-2"></i>
                    {{ session('sukses') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger border-0">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    {{ $errors->first() }}
                </div>
            @endif


            <form action="{{ route('berita.komentar', $berita->slug) }}"
                  method="POST"
                  class="berita-komentar-form">

                @csrf

                <div class="row g-3">

                    <div class="col-md-6">

                        <label class="form-label">
                            Nama
                        </label>

                        <input type="text"
                               name="nama"
                               class="form-control @error('nama') is-invalid @enderror"
                               value=""
                               placeholder="Nama Anda"
                               required>

                        @error('nama')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    <div class="col-md-6">

                        <label class="form-label">
                            Email
                            <span class="text-muted">(opsional)</span>
                        </label>

                        <input type="email"
                               name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value=""
                               placeholder="email@contoh.com">

                        @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    <div class="col-12">

                        <label class="form-label">
                            Komentar
                        </label>

                        <textarea name="pesan"
                                  rows="4"
                                  class="form-control @error('pesan') is-invalid @enderror"
                                  placeholder="Tulis komentar Anda..."
                                  required>{{ old('pesan') }}</textarea>

                        @error('pesan')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    <div class="col-12">

                        <button type="submit"
                                class="btn btn-primary">
                            <i class="bi bi-send me-1"></i>
                            Kirim Komentar
                        </button>

                    </div>

                </div>

            </form>


            {{-- DAFTAR KOMENTAR --}}

            @forelse ($komentar as $item)

                <article class="komentar-item">

                    <div class="komentar-avatar">
                        {{ strtoupper(
                            substr($item->nama, 0, 1)
                        ) }}
                    </div>

                    <div class="komentar-isi">

                        <div class="komentar-kepala">

                            <strong>
                                {{ $item->nama }}
                            </strong>

                            <time datetime="{{ $item->created_at->toDateString() }}">
                                {{ $item->created_at->diffForHumans() }}
                            </time>

                        </div>

                        <p>
                            {{ $item->pesan }}
                        </p>

                    </div>

                </article>

            @empty

                <div class="komentar-kosong">
                    <i class="bi bi-chat-square"></i>
                    <p>
                        Belum ada komentar untuk berita ini.
                        Jadilah yang pertama!
                    </p>
                </div>

            @endforelse

        </div>

    </div>

</article>


{{-- CTA --}}

<section class="cta-section">

    <div class="container">

        <div class="cta-wrapper text-center">

            <h2 class="text-white mb-4">
                Ingin tahu lebih lanjut?
            </h2>

            <a href="{{ route('berita.index') }}"
               class="btn btn-light btn-lg rounded-pill px-4">
                <i class="bi bi-arrow-left me-2"></i>
                Semua Berita
            </a>

        </div>

    </div>

</section>


@endsection