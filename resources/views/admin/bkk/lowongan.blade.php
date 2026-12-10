@extends('layouts.admin')

@section('title', 'BKK - Lowongan Kerja')

@section('content')

@php
    $adaFilter = $filter['q']
        || $filter['status']
        || $filter['kategori']
        || $filter['dari']
        || $filter['sampai'];
@endphp


<div class="container-fluid">

    <x-admin.page-header
        title="Info Lowongan Kerja"
        subtitle="Lowongan kerja untuk tamatan yang tampil di halaman publik."
        :back="route('admin.dashboard')"
        back-label="Dashboard">

        <x-slot:actions>

            @if (auth()->user()?->bolehFitur('create'))

            <a href="{{ route('admin.bkk.lowongan.create') }}"
               class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>
                Tambah Lowongan
            </a>
        
            @endif
        </x-slot:actions>

    </x-admin.page-header>


    <x-admin.alert />


    <x-admin.tabs :items="[
        ['label' => 'Tentang', 'url' => route('admin.bkk.index')],
        ['label' => 'Tujuan & Fungsi', 'url' => route('admin.bkk.fungsi.index')],
        ['label' => 'Lowongan', 'url' => route('admin.bkk.lowongan.index'), 'active' => true],
    ]" />


    <x-admin.filter-bar
        :action="route('admin.bkk.lowongan.index')"
        :search="$filter['q']"
        search-placeholder="Cari posisi atau perusahaan..."
        :sort="$filter['sort']"
        :sort-options="[
            'terbaru' => 'Terbaru',
            'terlama' => 'Terlama',
            'az' => 'A-Z (Posisi)',
            'za' => 'Z-A (Posisi)',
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
        :category-options="config('humas.jurusan', [])"
        show-category
        :per-page="$filter['per_page']"
        :reset-url="route('admin.bkk.lowongan.index')" />


    @if ($items->isEmpty())

        @if ($adaFilter)

            <x-admin.empty
                icon="search"
                title="Tidak ada data yang cocok"
                subtitle="Coba ubah kata kunci atau atur ulang filter yang dipakai."
                :action="route('admin.bkk.lowongan.index')"
                action-label="Reset Filter" />

        @else

            <x-admin.empty
                icon="briefcase"
                title="Belum Ada Lowongan"
                subtitle="Tambahkan lowongan kerja untuk tamatan sekolah."
                :action="route('admin.bkk.lowongan.create')"
                action-label="Tambah Lowongan" />

        @endif

    @else

        <div class="card border-0 shadow-sm">

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th class="ps-4" style="width: 60px;">#</th>
                                <th style="width: 60px;">Logo</th>
                                <th>Posisi</th>
                                <th style="width: 130px;">Tipe</th>
                                <th style="width: 120px;">Jurusan</th>
                                <th style="width: 120px;">Batas</th>
                                <th class="text-center" style="width: 100px;">Status</th>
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
                                        @if ($item->logo_perusahaan)
                                            <img src="{{ asset('storage/' . $item->logo_perusahaan) }}"
                                                 alt="{{ $item->perusahaan }}"
                                                 class="rounded-3"
                                                 style="width: 44px; height: 34px;
                                                        object-fit: contain;">
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>

                                    <td>
                                        <strong class="d-block">
                                            {{ $item->posisi }}
                                        </strong>

                                        <small class="text-muted">
                                            {{ $item->perusahaan }}
                                        </small>

                                        @if ($item->daftar_skill)
                                            <small>
                                                @foreach ($item->daftar_skill as $skill)
                                                    <span class="badge bg-light text-secondary me-1">
                                                        {{ $skill }}
                                                    </span>
                                                @endforeach
                                            </small>
                                        @endif
                                    </td>

                                    <td>
                                        <span class="badge bg-primary-subtle
                                                     text-primary fw-bold">
                                            {{ $item->tipe_kerja }}
                                        </span>
                                    </td>

                                    <td class="text-muted">
                                        {{ $item->jurusan ?: '-' }}
                                    </td>

                                    <td class="text-muted">
                                        {{ $item->batas_waktu
                                            ? $item->batas_waktu->format('d M Y')
                                            : '-' }}
                                    </td>

                                    <td class="text-center">
                                        <span class="badge {{ $item->is_active
                                                ? 'bg-success-subtle text-success'
                                                : 'bg-secondary-subtle text-secondary' }}">
                                            {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>

                                    <td class="pe-4 text-end">

                                        <div class="d-flex align-items-center gap-1 flex-nowrap justify-content-end">

                                            <a href="{{ $item->link_detail
                                                    ? $item->link_detail
                                                    : route('humas.bkk.lowongan', $item) }}"
                                               target="_blank"
                                               rel="noopener noreferrer"
                                               class="btn btn-sm btn-light"
                                               title="Lihat lowongan">
                                                <i class="bi bi-box-arrow-up-right text-primary"></i>
                                            </a>

                                            <a href="{{ route('admin.bkk.lowongan.edit', $item) }}"
                                               class="btn btn-sm btn-light"
                                               title="Edit">
                                                <i class="bi bi-pencil-square text-primary"></i>
                                            </a>

                                            <form action="{{ route('admin.bkk.lowongan.toggle', $item) }}"
                                                  method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                        class="btn btn-sm btn-light"
                                                        title="{{ $item->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                                    <i class="bi {{ $item->is_active
                                                            ? 'bi-toggle-on text-warning'
                                                            : 'bi-toggle-off text-muted' }}"></i>
                                                </button>
                                            </form>

                                            <button type="button"
                                                    class="btn btn-sm btn-light"
                                                    title="Hapus"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalHapusLowongan"
                                                    data-hapus-url="{{ route('admin.bkk.lowongan.destroy', $item) }}"
                                                    data-hapus-judul="{{ $item->posisi }}">
                                                <i class="bi bi-trash text-danger"></i>
                                            </button>

                                        </div>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            </div>

        </div>


        <div class="mt-3">
            <x-admin.list-summary
                :items="$items"
                label="lowongan" />

            {{ $items->links() }}
        </div>

    @endif

</div>


<x-admin.delete-modal
    id="modalHapusLowongan"
    title="Hapus Lowongan"
    catatan="Logo perusahaan juga akan dihapus dari penyimpanan." />


@endsection
