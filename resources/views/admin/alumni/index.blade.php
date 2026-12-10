@extends('layouts.admin')

@section('title', 'Alumni')

@section('content')

<div class="container-fluid">

    <x-admin.page-header
        title="Alumni"
        subtitle="Kelola data alumni sekolah."
        :back="route('admin.dashboard')"
        back-label="Dashboard">

        <x-slot:actions>

            @if (auth()->user()?->bolehFitur('create'))

            <a href="{{ route('admin.alumni.create') }}"
               class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>
                Tambah Alumni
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
        :action="route('admin.alumni.index')"
        :search="$filter['q']"
        search-placeholder="Cari nama, NIS, atau program..."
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
        :reset-url="route('admin.alumni.index')" />


    @if ($items->isEmpty())

        @if ($adaFilter)

            <x-admin.empty
                icon="search"
                title="Tidak ada data yang cocok"
                subtitle="Coba ubah kata kunci atau atur ulang filter yang dipakai."
                :action="route('admin.alumni.index')"
                action-label="Reset Filter" />

        @else


            <x-admin.empty
                icon="people"
                title="Belum Ada Data Alumni"
                subtitle="Tambahkan alumni yang akan ditampilkan di halaman depan."
                :action="route('admin.alumni.create')"
                action-label="Tambah Alumni" />



        @endif

    @else

        <div class="card border-0 shadow-sm">

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th class="ps-4" style="width: 80px;">Foto</th>
                                <th>Nama</th>
                                <th style="width: 160px;">Program</th>
                                <th style="width: 100px;">Lulus</th>
                                <th>Posisi</th>
                                <th class="text-center" style="width: 100px;">Status</th>
                                <th class="pe-4 text-end" style="width: 150px;">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($items as $item)

                                <tr>

                                    <td class="ps-4">
                                        @if ($item->foto)
                                            <img src="{{ asset('storage/' . $item->foto) }}"
                                                 alt="{{ $item->nama }}"
                                                 class="rounded-circle"
                                                 style="width: 42px; height: 42px;
                                                        object-fit: cover;">
                                        @else
                                            <span class="alumni-avatar-placeholder
                                                        rounded-circle">
                                                {{ strtoupper(
                                                    substr($item->nama, 0, 1)
                                                ) }}
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        <strong class="d-block">
                                            {{ $item->nama }}
                                        </strong>

                                        @if ($item->nis)
                                            <small class="text-muted">
                                                NIS {{ $item->nis }}
                                            </small>
                                        @endif
                                    </td>

                                    <td>
                                        <span class="badge bg-primary-subtle
                                                     text-primary">
                                            {{ $item->program ?: '-' }}
                                        </span>
                                    </td>

                                    <td class="text-muted">
                                        {{ $item->tahun_lulus ?: '-' }}
                                    </td>

                                    <td>
                                        <span class="d-block">
                                            {{ $item->jabatan ?: '-' }}
                                        </span>

                                        <small class="text-muted">
                                            {{ $item->perusahaan ?: '' }}
                                        </small>
                                    </td>

                                    <td class="text-center">
                                        <span class="badge {{ $item->is_active
                                                ? 'bg-success-subtle text-success'
                                                : 'bg-secondary-subtle text-secondary' }}">
                                            {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>

                                    <td class="pe-4 text-end">

                                        <x-admin.row-actions
                                            :edit-route="route('admin.alumni.edit', $item)"
                                            :toggle-route="route('admin.alumni.toggle', $item)"
                                            :delete-route="route('admin.alumni.destroy', $item)"
                                            :active="$item->is_active"
                                            delete-message="Yakin ingin menghapus data alumni ini?" />

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            </div>

        </div>


<x-admin.list-summary
                :items="$items"
                label="alumni" />

        @if ($items->hasPages())

            <div class="mt-3">
                {{ $items->links() }}
            </div>

        @endif

    @endif

</div>

@endsection