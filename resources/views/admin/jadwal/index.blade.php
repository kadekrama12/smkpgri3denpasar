@extends('layouts.admin')

@section('title', 'Jadwal Pelajaran')

@section('content')

@php
    /*
     | Opsi kategori untuk dropdown filter.
     */
    $opsiKategori = [];

    foreach ($kategori as $key => $data) {
        $opsiKategori[$key] = $data['label'];
    }

    /*
     | Filter aktif dicek supaya pesan
     | "tidak ada data yang cocok" hanya
     | muncul kalau memang ada filter.
     */
    $adaFilter = $filter['q']
        || $filter['status']
        || $filter['kategori']
        || $filter['dari']
        || $filter['sampai'];
@endphp


<div class="container-fluid">

    <x-admin.page-header
        title="Jadwal Pelajaran"
        subtitle="Kelola file PDF jadwal pelajaran kelas dan praktik."
        :back="route('admin.dashboard')"
        back-label="Dashboard">

        <x-slot:actions>

            @if (auth()->user()?->bolehFitur('create'))

            <a href="{{ route('admin.jadwal.create') }}"
               class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>
                Tambah Jadwal
            </a>
        
            @endif
        </x-slot:actions>

    </x-admin.page-header>


    <x-admin.alert />


    <x-admin.filter-bar
        :action="route('admin.jadwal.index')"
        :search="$filter['q']"
        search-placeholder="Cari judul, kategori, atau tahun ajaran..."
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
        :category="$filter['kategori']"
        :category-options="$opsiKategori"
        show-category
        :per-page="$filter['per_page']"
        :reset-url="route('admin.jadwal.index')" />


    @if ($items->isEmpty())

        @if ($adaFilter)

            <x-admin.empty
                icon="search"
                title="Tidak ada data yang cocok"
                subtitle="Coba ubah kata kunci atau atur ulang filter yang dipakai."
                :action="route('admin.jadwal.index')"
                action-label="Reset Filter" />

        @else

            <x-admin.empty
                icon="calendar-x"
                title="Belum Ada Jadwal Pelajaran"
                subtitle="Unggah file PDF jadwal pelajaran kelas X, XI, XII, dan praktik."
                :action="route('admin.jadwal.create')"
                action-label="Tambah Jadwal" />

        @endif

    @else

        <div class="card border-0 shadow-sm">

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th class="ps-4" style="width: 60px;">#</th>
                                <th>Judul</th>
                                <th style="width: 190px;">Kategori</th>
                                <th style="width: 110px;">Tahun Ajaran</th>
                                <th style="width: 100px;">Ukuran</th>
                                <th class="text-center" style="width: 100px;">Status</th>
                                <th style="width: 120px;">Tanggal</th>
                                <th class="pe-4 text-end" style="width: 180px;">Aksi</th>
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

                                        <small class="text-muted">
                                            @if ($item->semester)
                                                {{ $item->semester }}
                                                <span class="text-muted">•</span>
                                            @endif
                                            {{ basename($item->file_path) }}
                                        </small>
                                    </td>

                                    <td>
                                        <span class="badge bg-{{ $item->kategori_badge }}-subtle
                                                     text-{{ $item->kategori_badge }} fw-bold">
                                            {{ $item->kategori_ringkas }}
                                        </span>
                                    </td>

                                    <td class="text-muted">
                                        {{ $item->tahun_ajaran }}
                                    </td>

                                    <td class="text-muted">
                                        {{ $item->ukuran }}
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

                                            <a href="{{ $item->url }}"
                                               target="_blank"
                                               rel="noopener"
                                               class="btn btn-sm btn-light"
                                               title="Lihat PDF">
                                                <i class="bi bi-file-earmark-pdf text-danger"></i>
                                            </a>

                                            <x-admin.row-actions
                                                :edit-route="route('admin.jadwal.edit', $item)"
                                                :toggle-route="route('admin.jadwal.toggle', $item)"
                                                :delete-route="route('admin.jadwal.destroy', $item)"
                                                :active="$item->is_active"
                                                delete-message="Yakin ingin menghapus jadwal pelajaran ini? File PDF juga akan dihapus." />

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
                label="jadwal" />

            {{ $items->links() }}
        </div>

    @endif

</div>

@endsection
