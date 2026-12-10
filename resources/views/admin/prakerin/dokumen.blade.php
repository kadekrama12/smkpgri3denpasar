@extends('layouts.admin')

@section('title', 'Prakrin - Dokumen')

@section('content')

@php
    $adaFilter = $filter['q']
        || $filter['status']
        || $filter['dari']
        || $filter['sampai'];
@endphp


<div class="container-fluid">

    <x-admin.page-header
        title="Dokumen Prakerin"
        subtitle="Dokumen pendukung kegiatan (tautan eksternal atau file)."
        :back="route('admin.dashboard')"
        back-label="Dashboard">

        <x-slot:actions>

            @if (auth()->user()?->bolehFitur('create'))

            <a href="{{ route('admin.prakerin.dokumen.create') }}"
               class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>
                Tambah Dokumen
            </a>
        
            @endif
        </x-slot:actions>

    </x-admin.page-header>


    <x-admin.alert />


    <x-admin.tabs :items="[
        ['label' => 'Tentang', 'url' => route('admin.prakerin.index')],
        ['label' => 'Alur Kegiatan', 'url' => route('admin.prakerin.alur.index')],
        ['label' => 'Dokumen', 'url' => route('admin.prakerin.dokumen.index'), 'active' => true],
    ]" />


    <x-admin.filter-bar
        :action="route('admin.prakerin.dokumen.index')"
        :search="$filter['q']"
        search-placeholder="Cari judul atau tipe dokumen..."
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
        :reset-url="route('admin.prakerin.dokumen.index')" />


    @if ($items->isEmpty())

        @if ($adaFilter)

            <x-admin.empty
                icon="search"
                title="Tidak ada data yang cocok"
                subtitle="Coba ubah kata kunci atau atur ulang filter yang dipakai."
                :action="route('admin.prakerin.dokumen.index')"
                action-label="Reset Filter" />

        @else

            <x-admin.empty
                icon="file-earmark-text"
                title="Belum Ada Dokumen"
                subtitle="Tambahkan dokumen pendukung kegiatan prakerin."
                :action="route('admin.prakerin.dokumen.create')"
                action-label="Tambah Dokumen" />

        @endif

    @else

        <div class="card border-0 shadow-sm">

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th class="ps-4" style="width: 60px;">#</th>
                                <th>Dokumen</th>
                                <th style="width: 120px;">Tipe</th>
                                <th style="width: 130px;">Sumber</th>
                                <th style="width: 90px;">Urutan</th>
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

                                    <td>
                                        <strong class="d-block">
                                            {{ $item->judul }}
                                        </strong>

                                        @if ($item->deskripsi)
                                            <small class="text-muted">
                                                {{ Str::limit(
                                                    strip_tags(
                                                        $item->deskripsi
                                                    ),
                                                    70
                                                ) }}
                                            </small>
                                        @endif
                                    </td>

                                    <td>
                                        @if ($item->tipe_label)
                                            <span class="badge bg-warning-subtle
                                                         text-warning fw-bold">
                                                {{ $item->tipe_label }}
                                            </span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>

                                    <td>
                                        <span class="badge bg-primary-subtle
                                                     text-primary fw-bold">
                                            {{ $item->sumber === 'upload'
                                                ? 'Upload'
                                                : 'Link' }}
                                        </span>
                                    </td>

                                    <td class="text-center text-muted">
                                        {{ $item->urutan }}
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

                                            <a href="{{ $item->tautan }}"
                                               target="_blank"
                                               rel="noopener noreferrer"
                                               class="btn btn-sm btn-light"
                                               title="Lihat dokumen">
                                                <i class="bi bi-box-arrow-up-right text-primary"></i>
                                            </a>

                                            <a href="{{ route('admin.prakerin.dokumen.edit', $item) }}"
                                               class="btn btn-sm btn-light"
                                               title="Edit">
                                                <i class="bi bi-pencil-square text-primary"></i>
                                            </a>

                                            <form action="{{ route('admin.prakerin.dokumen.toggle', $item) }}"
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
                                                    data-bs-target="#modalHapusDokumen"
                                                    data-hapus-url="{{ route('admin.prakerin.dokumen.destroy', $item) }}"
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
                label="dokumen" />

            {{ $items->links() }}
        </div>

    @endif

</div>


<x-admin.delete-modal
    id="modalHapusDokumen"
    title="Hapus Dokumen"
    catatan="File dokumen juga akan dihapus dari penyimpanan." />


@endsection
