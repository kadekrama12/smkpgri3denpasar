@extends('layouts.admin')

@section('title', 'Kesiswaan')

@section('content')

<div class="container-fluid">

    {{-- HEADER --}}

    <x-admin.page-header
        title="Kegiatan Kesiswaan"
        subtitle="Kelola kegiatan ekstrakurikuler, tata tertib siswa, dan OSIS."
        :back="route('admin.dashboard')"
        back-label="Dashboard">

        <x-slot:actions>

            @if (auth()->user()?->bolehFitur('create'))

            <a href="{{ route('admin.kesiswaan.create') }}"
               class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>
                Tambah Kegiatan
            </a>
        
            @endif
        </x-slot:actions>

    </x-admin.page-header>


    <x-admin.alert />

    @php
        /*
         | Filter aktif dipakai untuk membedakan
         | "belum ada data" dan "tidak ada data
         | yang cocok".
         */
        $adaFilter = $filter['q']
            || $filter['status']
            || $filter['kategori']
            || $filter['dari']
            || $filter['sampai'];
    @endphp

    <x-admin.filter-bar
        :action="route('admin.kesiswaan.index')"
        :search="$filter['q']"
        search-placeholder="Cari nama, jabatan, atau tingkat..."
        :sort="$filter['sort']"
        :sort-options="[
            'terbaru' => 'Terbaru',
            'terlama' => 'Terlama',
            'az' => 'A-Z (Nama)',
            'za' => 'Z-A (Nama)',
        ]"
        :dari="$filter['dari']"
        :sampai="$filter['sampai']"
        :status="$filter['status']"
        :status-options="[
            'aktif' => 'Aktif',
            'nonaktif' => 'Nonaktif',
        ]"
        show-status
        :category="$filter['kategori']"
        :category-options="\App\Models\Kesiswaan::KATEGORI"
        show-category        :per-page="$filter['per_page']"
        :reset-url="route('admin.kesiswaan.index')" />


    {{-- FILTER KATEGORI --}}

    <div class="kesiswaan-filter mb-4">

        {{--
            | Filter lain (pencarian, urut, tanggal)
            | tetap ikut saat kategori diganti.
        --}}
        <a href="{{ route('admin.kesiswaan.index', array_merge(
                request()->except(['kategori', 'page'])
            )) }}"
           class="kesiswaan-filter-btn {{ ! $kategori ? 'active' : '' }}">
            <i class="bi bi-grid-3x3-gap"></i>
            Semua
            <span class="kesiswaan-filter-count">
                {{ array_sum($jumlahPerKategori) }}
            </span>
        </a>

        @foreach (\App\Models\Kesiswaan::KATEGORI as $key => $label)

            <a href="{{ route('admin.kesiswaan.index', array_merge(
                    request()->except(['kategori', 'page']),
                    ['kategori' => $key]
                )) }}"
               class="kesiswaan-filter-btn {{ $kategori === $key ? 'active' : '' }}">

                <i class="bi bi-{{ $key === 'ekstrakurikuler' ? 'trophy' : ($key === 'tataterib_siswa' ? 'shield-check' : 'megaphone') }}"></i>

                {{ $label }}

                <span class="kesiswaan-filter-count">
                    {{ $jumlahPerKategori[$key] }}
                </span>

            </a>

        @endforeach

    </div>


    {{-- DAFTAR --}}

    <div class="card border-0 shadow-sm">

        <div class="card-body p-0">

            @if ($items->isEmpty())

        @if ($adaFilter)

            <x-admin.empty
                icon="search"
                title="Tidak ada data yang cocok"
                subtitle="Coba ubah kata kunci atau atur ulang filter yang dipakai."
                :action="route('admin.kesiswaan.index')"
                action-label="Reset Filter" />

        @else


                    <x-admin.empty
                        icon="stars"
                        title="Belum Ada Kegiatan"
                        subtitle="Tambahkan kegiatan kesiswaan beserta fotonya."
                        :action="route('admin.kesiswaan.create')"
                        action-label="Tambah Kegiatan" />



        @endif

    @else

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th class="ps-4" style="width: 50px;">#</th>
                                <th style="width: 110px;">Foto</th>
                                <th style="width: 170px;">Kategori</th>
                                <th>Kegiatan</th>
                                <th style="width: 90px;">Urutan</th>
                                <th class="text-center" style="width: 110px;">Status</th>
                                <th class="pe-4 text-end" style="width: 150px;">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($items as $item)

                                <tr>

                                    <td class="ps-4 text-muted">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td>
                                        @if ($item->image)
                                            <img src="{{ asset('storage/' . $item->image) }}"
                                                 alt="{{ $item->nama }}"
                                                 class="rounded-3"
                                                 style="width: 72px; height: 52px;
                                                        object-fit: cover;">
                                        @else
                                            <span class="kesiswaan-foto-kosong rounded-3"
                                                  style="width: 72px; height: 52px;">
                                                <i class="bi {{ $item->ikon_kategori }}"></i>
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        <span class="kesiswaan-kategori-badge
                                                     kategori-{{ $item->kategori }}">
                                            <i class="bi {{ $item->ikon_kategori }}"></i>
                                            {{ $item->label_kategori }}
                                        </span>
                                    </td>

                                    <td>

                                        @if ($item->kategori === 'osis')
                                            <span class="kesiswaan-jabatan-badge">
                                                {{ $item->jabatan ?: 'Anggota OSIS' }}
                                            </span>
                                        @endif

                                        <strong class="d-block">
                                            {{ $item->nama }}
                                        </strong>

                                        @if ($item->kategori === 'osis')
                                            <small class="text-muted">
                                                Level {{ $item->tingkat }}
                                                &middot;
                                                {{ $item->label_tingkat }}
                                            </small>
                                        @endif

                                        @if ($item->deskripsi)
                                            <small class="text-muted d-block">
                                                {{ Str::limit(
                                                    $item->deskripsi, 70
                                                ) }}
                                            </small>
                                        @endif

                                    </td>

                                    <td class="text-muted">
                                        {{ $item->sort_order }}
                                    </td>

                                    <td class="text-center">
                                        <span class="badge {{ $item->is_active
                                                ? 'bg-success-subtle text-success'
                                                : 'bg-secondary-subtle text-secondary' }}">
                                            {{ $item->is_active
                                                ? 'Tampil'
                                                : 'Disembunyikan' }}
                                        </span>
                                    </td>

                                    <td class="pe-4 text-end">

                                        <x-admin.row-actions
                                            :edit-route="route('admin.kesiswaan.edit', $item)"
                                            :toggle-route="route('admin.kesiswaan.toggle', $item)"
                                            :delete-route="route('admin.kesiswaan.destroy', $item)"
                                            :active="$item->is_active"
                                            delete-message="Yakin ingin menghapus kegiatan ini?" />

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @endif

        </div>

    </div>


    {{-- PAGINASI --}}

<x-admin.list-summary
                :items="$items"
                label="kegiatan" />

    @if ($items->hasPages())
        <nav class="admin-pagination"
             aria-label="Navigasi halaman kesiswaan">

            {{ $items->onEachSide(1)->links() }}

        </nav>
    @endif

</div>

@endsection