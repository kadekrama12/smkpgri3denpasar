@extends('layouts.admin')

@section('title', 'Fasilitas')

@section('content')

<div class="container-fluid">

    {{-- HEADER --}}

    <x-admin.page-header
        title="Fasilitas"
        subtitle="Kelola daftar fasilitas yang tampil di website."
        :back="route('admin.dashboard')"
        back-label="Dashboard">

        <x-slot:actions>

            @if (auth()->user()?->bolehFitur('create'))

            <a href="{{ route('admin.fasilitas.create') }}"
               class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>
                Tambah Fasilitas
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
        :action="route('admin.fasilitas.index')"
        :search="$filter['q']"
        search-placeholder="Cari nama atau deskripsi fasilitas..."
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
        :per-page="$filter['per_page']"
        :reset-url="route('admin.fasilitas.index')" />


    {{-- STATISTIK --}}

    <div class="row g-3 mb-4">

        <div class="col-md-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex align-items-center">

                        <div class="bg-primary bg-opacity-10
                                    text-primary rounded-3 p-3 me-3">

                            <i class="bi bi-building fs-4"></i>

                        </div>

                        <div>

                            <p class="text-muted mb-0 small">
                                Total Fasilitas
                            </p>

                            <h3 class="fw-bold mb-0">
                                {{ $total }}
                            </h3>

                        </div>

                    </div>

                </div>

            </div>

        </div>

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
                :action="route('admin.fasilitas.index')"
                action-label="Reset Filter" />

        @else


                    <x-admin.empty
                        icon="building"
                        title="Belum Ada Fasilitas"
                        subtitle="Tambahkan fasilitas sekolah beserta fotonya."
                        :action="route('admin.fasilitas.create')"
                        action-label="Tambah Fasilitas" />



        @endif

    @else

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th class="ps-4" style="width: 50px;">#</th>
                                <th style="width: 110px;">Foto</th>
                                <th style="width: 90px;">Urutan</th>
                                <th>Fasilitas</th>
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
                                        <img src="{{ asset('storage/' . $item->image) }}"
                                             alt="{{ $item->nama }}"
                                             class="rounded-3"
                                             style="width: 72px; height: 52px;
                                                    object-fit: cover;">
                                    </td>

                                    <td class="text-muted">
                                        {{ $item->sort_order }}
                                    </td>

                                    <td>
                                        <strong class="d-block">
                                            {{ $item->nama }}
                                        </strong>

                                        @if ($item->deskripsi)
                                            <small class="text-muted">
                                                {{ Str::limit(
                                                    $item->deskripsi, 70
                                                ) }}
                                            </small>
                                        @endif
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
                                            :edit-route="route('admin.fasilitas.edit', $item)"
                                            :toggle-route="route('admin.fasilitas.toggle', $item)"
                                            :delete-route="route('admin.fasilitas.destroy', $item)"
                                            :active="$item->is_active"
                                            delete-message="Yakin ingin menghapus fasilitas ini?" />

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @endif

        </div>

    </div>


    {{-- PAGINASI
     | Tombol Previous / Next versi besar
     | bawaan Laravel disembunyikan supaya
     | tersisa nomor halaman yang ringkas.
--}}

<x-admin.list-summary
                :items="$items"
                label="fasilitas" />

    @if ($items->hasPages())
        <nav class="admin-pagination"
             aria-label="Navigasi halaman fasilitas">

            {{ $items->onEachSide(1)->links() }}

        </nav>
    @endif

</div>

@endsection