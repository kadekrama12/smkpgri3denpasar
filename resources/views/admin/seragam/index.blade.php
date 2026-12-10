@extends('layouts.admin')

@section('title', 'Seragam')

@section('content')

<div class="container-fluid">

    <x-admin.page-header
        title="Seragam"
        subtitle="Kelola ketentuan seragam harian siswa."
        :back="route('admin.dashboard')"
        back-label="Dashboard">

        <x-slot:actions>

            @if (auth()->user()?->bolehFitur('create'))

            <a href="{{ route('admin.seragam.create') }}"
               class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>
                Tambah Seragam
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
        :action="route('admin.seragam.index')"
        :search="$filter['q']"
        search-placeholder="Cari hari atau judul seragam..."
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
        :reset-url="route('admin.seragam.index')" />


    @if ($items->isEmpty())

        @if ($adaFilter)

            <x-admin.empty
                icon="search"
                title="Tidak ada data yang cocok"
                subtitle="Coba ubah kata kunci atau atur ulang filter yang dipakai."
                :action="route('admin.seragam.index')"
                action-label="Reset Filter" />

        @else


            <x-admin.empty
                icon="person-bounding-box"
                title="Belum Ada Data Seragam"
                subtitle="Tambahkan ketentuan seragam Senin sampai Sabtu."
                :action="route('admin.seragam.create')"
                action-label="Tambah Seragam" />



        @endif

    @else

        <div class="card border-0 shadow-sm">

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th class="ps-4" style="width: 60px;">#</th>
                                <th style="width: 90px;">Gambar</th>
                                <th style="width: 110px;">Hari</th>
                                <th>Judul</th>
                                <th style="width: 90px;">Urutan</th>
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
                                        <img src="{{ asset('storage/' . $item->image) }}"
                                             alt="{{ $item->title }}"
                                             class="rounded-3"
                                             style="width: 56px; height: 56px;
                                                    object-fit: cover;">
                                    </td>

                                    <td>
                                        <span class="badge bg-primary-subtle
                                                     text-primary fw-bold">
                                            {{ $item->day }}
                                        </span>
                                    </td>

                                    <td>
                                        <strong class="d-block">
                                            {{ $item->title }}
                                        </strong>

                                        @if ($item->description)
                                            <small class="text-muted">
                                                {{ Str::limit(
                                                    strip_tags(
                                                        $item->description
                                                    ),
                                                    70
                                                ) }}
                                            </small>
                                        @endif
                                    </td>

                                    <td class="text-center text-muted">
                                        {{ $item->sort_order }}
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
                                            :edit-route="route('admin.seragam.edit', $item)"
                                            :toggle-route="route('admin.seragam.toggle', $item)"
                                            :delete-route="route('admin.seragam.destroy', $item)"
                                            :active="$item->is_active"
                                            delete-message="Yakin ingin menghapus data seragam ini?" />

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
                label="seragam" />

        @if ($items->hasPages())

            <div class="mt-3">
                {{ $items->links() }}
            </div>

        @endif

    @endif

</div>

@endsection