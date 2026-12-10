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
     STRUKTUR ORGANISASI OSIS
===================================================== --}}

<section class="kesiswaan-section osis-struktur-section">

    <div class="container">

        <div class="text-center mb-5">

            <div class="section-label">
                STRUKTUR ORGANISASI
            </div>

            <h2 class="section-title">
                Susunan
                <span>Organisasi OSIS.</span>
            </h2>

            <p class="osis-section-desc">
                Struktur organisasi siswa SMK PGRI 3 Denpasar
                beserta pembagian tugas setiap bidang.
            </p>

        </div>


        @if ($items->isEmpty())

            <div class="empty-state">

                <i class="bi bi-diagram-3"></i>

                <h5>Struktur Belum Diisi</h5>

                <p>
                    Data struktur organisasi OSIS akan tampil
                    di sini setelah ditambahkan melalui
                    Dashboard Admin.
                </p>

            </div>

        @else

            <div class="osis-struktur">

                @foreach ($perTingkat as $tingkat => $anggota)

                    <div class="osis-tingkat">

                        <div class="osis-tingkat-head">

                            <span class="osis-tingkat-no">
                                {{ str_pad($tingkat, 2, '0', STR_PAD_LEFT) }}
                            </span>

                            <h3 class="osis-tingkat-judul">
                                {{ \App\Models\Kesiswaan::TINGKAT[$tingkat] ?? 'Lainnya' }}
                            </h3>

                            <span class="osis-tingkat-garis"></span>

                            <span class="osis-tingkat-jumlah">
                                {{ $anggota->count() }} anggota
                            </span>

                        </div>

                        <div class="row g-4">

                            @foreach ($anggota as $item)

                                <div class="col-lg-3 col-md-6">

                                    <div class="osis-kartu">

                                        <div class="osis-kartu-foto">

                                            @if ($item->image)
                                                <img src="{{ asset('storage/' . $item->image) }}"
                                                     alt="{{ $item->nama }}">
                                            @else
                                                <span class="kesiswaan-foto-kosong">
                                                    <i class="bi bi-person"></i>
                                                </span>
                                            @endif

                                            <span class="osis-kartu-level">
                                                Level {{ $tingkat }}
                                            </span>

                                        </div>

                                        <div class="osis-kartu-isi">

                                            <span class="osis-kartu-jabatan">
                                                {{ $item->jabatan ?: 'Anggota OSIS' }}
                                            </span>

                                            <h4>
                                                {{ $item->nama }}
                                            </h4>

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

                    </div>

                @endforeach

            </div>

        @endif

    </div>

</section>


@endsection
