@extends('layouts.app')

@section('title', $judulKategori . ' - SMK PGRI 3 Denpasar')

@section('content')


{{-- =====================================================
     HERO
===================================================== --}}

@include('kesiswaan.partials.hero')


{{-- =====================================================
     PILIH KATEGORI
===================================================== --}}

@include('kesiswaan.partials.switcher')


{{-- =====================================================
     DAFTAR KEGIATAN
===================================================== --}}

<section class="kesiswaan-section">

    <div class="container">

        <div class="text-center mb-5">

            <div class="section-label">
                DAFTAR KEGIATAN
            </div>

            <h2 class="section-title">
                Kegiatan
                <span>{{ strtolower($judulKategori) }} kami.</span>
            </h2>

        </div>


        @if ($items->isEmpty())

            <div class="empty-state">

                <i class="bi {{ $ikonKategori }}"></i>

                <h5>Belum Ada Kegiatan</h5>

                <p>
                    Kegiatan {{ strtolower($judulKategori) }}
                    akan tampil di sini setelah
                    ditambahkan melalui Dashboard Admin.
                </p>

            </div>

        @else

            <div class="row g-4">

                @foreach ($items as $item)

                    <div class="col-lg-4 col-md-6">

                        <div class="kesiswaan-card">

                            <div class="kesiswaan-foto">

                                @if ($item->image)
                                    <img src="{{ asset('storage/' . $item->image) }}"
                                         alt="{{ $item->nama }}">
                                @else
                                    <span class="kesiswaan-foto-kosong">
                                        <i class="bi {{ $item->ikon_kategori }}"></i>
                                    </span>
                                @endif

                                <span class="kesiswaan-kategori-tag
                                             kategori-{{ $item->kategori }}">
                                    <i class="bi {{ $item->ikon_kategori }}"></i>
                                    {{ $item->label_kategori }}
                                </span>

                            </div>

                            <div class="kesiswaan-isi">

                                <h3>
                                    {{ $item->nama }}
                                </h3>

                                @if ($item->deskripsi)
                                    <p>
                                        {{ $item->deskripsi }}
                                    </p>
                                @endif

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>


            {{-- PAGINASI --}}

            @if ($items->hasPages())

                <nav class="kesiswaan-pagination"
                     aria-label="Navigasi halaman {{ $judulKategori }}">

                    {{ $items->onEachSide(1)->links() }}

                </nav>

            @endif

        @endif

    </div>

</section>


@endsection
