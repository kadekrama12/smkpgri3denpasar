@extends('layouts.admin')

@section('title', 'Prakrin - Alur Kegiatan')

@section('content')

@php
    $adaFilter = $filter['q']
        || $filter['status']
        || $filter['dari']
        || $filter['sampai'];
@endphp


<div class="container-fluid">

    <x-admin.page-header
        title="Alur Kegiatan"
        subtitle="Tahapan kegiatan prakerin yang tampil di halaman publik."
        :back="route('admin.dashboard')"
        back-label="Dashboard">

        <x-slot:actions>

            @if (auth()->user()?->bolehFitur('create'))

            <a href="{{ route('admin.prakerin.alur.create') }}"
               class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>
                Tambah Langkah
            </a>
        
            @endif
        </x-slot:actions>

    </x-admin.page-header>


    <x-admin.alert />


    <x-admin.tabs :items="[
        ['label' => 'Tentang', 'url' => route('admin.prakerin.index')],
        ['label' => 'Alur Kegiatan', 'url' => route('admin.prakerin.alur.index'), 'active' => true],
        ['label' => 'Dokumen', 'url' => route('admin.prakerin.dokumen.index')],
    ]" />


    <x-admin.filter-bar
        :action="route('admin.prakerin.alur.index')"
        :search="$filter['q']"
        search-placeholder="Cari judul atau deskripsi langkah..."
        :sort="$filter['sort']"
        :sort-options="[
            'terbaru' => 'Terbaru',
            'terlama' => 'Terlama',
            'az' => 'A-Z (Judul)',
            'za' => 'Z-A (Judul)',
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
        :reset-url="route('admin.prakerin.alur.index')" />


    @if ($items->isEmpty())

        @if ($adaFilter)

            <x-admin.empty
                icon="search"
                title="Tidak ada data yang cocok"
                subtitle="Coba ubah kata kunci atau atur ulang filter yang dipakai."
                :action="route('admin.prakerin.alur.index')"
                action-label="Reset Filter" />

        @else

            <x-admin.empty
                icon="list-ol"
                title="Belum Ada Alur Kegiatan"
                subtitle="Tambahkan langkah-langkah kegiatan prakerin."
                :action="route('admin.prakerin.alur.create')"
                action-label="Tambah Langkah" />

        @endif

    @else

        <div class="card border-0 shadow-sm">

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th class="ps-4" style="width: 60px;">#</th>
                                <th style="width: 90px;">Urutan</th>
                                <th>Langkah</th>
                                <th class="text-center" style="width: 100px;">Status</th>
                                <th style="width: 120px;">Tanggal</th>
                                <th class="pe-4 text-end" style="width: 150px;">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($items as $item)

                                <tr>

                                    <td class="ps-4 text-muted">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td class="text-center">
                                        <span class="badge bg-primary-subtle
                                                     text-primary fw-bold">
                                            {{ $item->urutan }}
                                        </span>
                                    </td>

                                    <td>
                                        <strong class="d-block">
                                            {{ $item->judul }}
                                        </strong>

                                        <small class="text-muted">
                                            {{ Str::limit(
                                                strip_tags(
                                                    $item->deskripsi
                                                ),
                                                80
                                            ) }}
                                        </small>
                                    </td>

                                    <td class="text-center">
                                        <span class="badge {{ $item->is_active
                                                ? 'bg-success-subtle text-success'
                                                : 'bg-secondary-subtle text-secondary' }}">
                                            {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>

                                    <td class="text-muted">
                                        {{ $item->created_at->format('d M Y') }}
                                    </td>

                                    <td class="pe-4 text-end">

                                        <div class="d-flex align-items-center gap-1 flex-nowrap justify-content-end">

                                            <a href="{{ route('admin.prakerin.alur.edit', $item) }}"
                                               class="btn btn-sm btn-light"
                                               title="Edit">
                                                <i class="bi bi-pencil-square text-primary"></i>
                                            </a>

                                            <form action="{{ route('admin.prakerin.alur.toggle', $item) }}"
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
                                                    data-bs-target="#modalHapusAlur"
                                                    data-hapus-url="{{ route('admin.prakerin.alur.destroy', $item) }}"
                                                    data-hapus-judul="{{ $item->judul }}">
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
                label="langkah" />

            {{ $items->links() }}
        </div>

    @endif

</div>


<x-admin.delete-modal
    id="modalHapusAlur"
    title="Hapus Langkah"
    catatan="Langkah kegiatan akan dihapus dari halaman publik." />


@endsection
