@extends('layouts.admin')

@section('title', 'Berita')

@section('content')

<div class="container-fluid">

    <x-admin.page-header
        title="Berita"
        subtitle="Kelola kabar dan informasi terbaru sekolah."
        :back="route('admin.dashboard')"
        back-label="Dashboard">

        <x-slot:actions>

            @if (auth()->user()?->bolehFitur('create'))

            <a href="{{ route('admin.berita.create') }}"
               class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>
                Tambah Berita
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
        :action="route('admin.berita.index')"
        :search="$filter['q']"
        search-placeholder="Cari judul, kategori, atau penulis..."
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
        :reset-url="route('admin.berita.index')" />


    @if ($items->isEmpty())

        @if ($adaFilter)

            <x-admin.empty
                icon="search"
                title="Tidak ada data yang cocok"
                subtitle="Coba ubah kata kunci atau atur ulang filter yang dipakai."
                :action="route('admin.berita.index')"
                action-label="Reset Filter" />

        @else


            <x-admin.empty
                icon="newspaper"
                title="Belum Ada Berita"
                subtitle="Tambahkan berita sekolah pertama Anda."
                :action="route('admin.berita.create')"
                action-label="Tambah Berita" />



        @endif

    @else

        <div class="card border-0 shadow-sm">

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th class="ps-4" style="width: 100px;">Gambar</th>
                                <th>Judul</th>
                                <th style="width: 130px;">Kategori</th>
                                <th style="width: 130px;">Tanggal</th>
                                <th class="text-center" style="width: 110px;">Status</th>
                                <th class="pe-4 text-end" style="width: 150px;">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($items as $item)

                                <tr>

                                    <td class="ps-4">
                                        @if ($item->image)
                                            <img src="{{ asset('storage/' . $item->image) }}"
                                                 alt="{{ $item->title }}"
                                                 class="rounded-3"
                                                 style="width: 72px; height: 52px;
                                                        object-fit: cover;">
                                        @else
                                            <span class="text-muted small">
                                                <i class="bi bi-image"></i>
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        <strong class="d-block">
                                            {{ $item->title }}
                                        </strong>

                                        <small class="text-muted">
                                            /{{ $item->slug }}
                                        </small>
                                    </td>

                                    <td>
                                        <span class="badge bg-info-subtle text-info">
                                            {{ $item->kategori ?: 'Umum' }}
                                        </span>
                                    </td>

                                    <td class="text-muted small">
                                        {{ $item->published_at
                                            ? $item->published_at->format('d M Y')
                                            : '-' }}
                                    </td>

                                    <td class="text-center">
                                        @if ($item->is_featured)
                                            <span class="badge bg-warning-subtle
                                                         text-warning">
                                                <i class="bi bi-star-fill"></i>
                                            </span>
                                        @endif

                                        <span class="badge {{ $item->is_active
                                                ? 'bg-success-subtle text-success'
                                                : 'bg-secondary-subtle text-secondary' }}">
                                            {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>

                                    <td class="pe-4 text-end">

                                        <x-admin.row-actions
                                            :edit-route="route('admin.berita.edit', $item)"
                                            :toggle-route="route('admin.berita.toggle', $item)"
                                            :delete-route="route('admin.berita.destroy', $item)"
                                            :active="$item->is_active"
                                            delete-message="Yakin ingin menghapus berita ini?" />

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
                label="berita" />

        @if ($items->hasPages())

            <div class="mt-3">
                {{ $items->links() }}
            </div>

        @endif

    @endif

</div>

@endsection