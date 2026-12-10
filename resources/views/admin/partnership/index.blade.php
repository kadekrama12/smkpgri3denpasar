@extends('layouts.admin')

@section('title', 'Partnership')

@section('content')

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


<div class="container-fluid">

    <x-admin.page-header
        title="Partnership"
        subtitle="Kelola mitra kerja sama sekolah."
        :back="route('admin.dashboard')"
        back-label="Dashboard">

        <x-slot:actions>

            @if (auth()->user()?->bolehFitur('create'))

            <a href="{{ route('admin.partnership.create') }}"
               class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>
                Tambah Mitra
            </a>
        
            @endif
        </x-slot:actions>

    </x-admin.page-header>


    <x-admin.alert />


    <x-admin.filter-bar
        :action="route('admin.partnership.index')"
        :search="$filter['q']"
        search-placeholder="Cari nama mitra, kategori, atau deskripsi..."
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
        :category-options="$opsiKategori"
        show-category
        :per-page="$filter['per_page']"
        :reset-url="route('admin.partnership.index')" />


    @if ($items->isEmpty())

        @if ($adaFilter)

            <x-admin.empty
                icon="search"
                title="Tidak ada data yang cocok"
                subtitle="Coba ubah kata kunci atau atur ulang filter yang dipakai."
                :action="route('admin.partnership.index')"
                action-label="Reset Filter" />

        @else

            <x-admin.empty
                icon="handshake"
                title="Belum Ada Mitra"
                subtitle="Tambahkan logo dan data perusahaan mitra kerja sama."
                :action="route('admin.partnership.create')"
                action-label="Tambah Mitra" />

        @endif

    @else

        <div class="card border-0 shadow-sm">

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th class="ps-4" style="width: 60px;">#</th>
                                <th style="width: 90px;">Logo</th>
                                <th>Mitra</th>
                                <th style="width: 150px;">Kategori</th>
                                <th style="width: 90px;">Urutan</th>
                                <th class="text-center" style="width: 100px;">Status</th>
                                <th style="width: 120px;">Tanggal</th>
                                <th class="pe-4 text-end" style="width: 190px;">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($items as $item)

                                <tr>

                                    <td class="ps-4 text-muted">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td>
                                        <img src="{{ asset('storage/' . $item->logo) }}"
                                             alt="{{ $item->name }}"
                                             class="rounded-3"
                                             style="width: 56px; height: 40px;
                                                    object-fit: contain;">
                                    </td>

                                    <td>
                                        <strong class="d-block">
                                            {{ $item->name }}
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

                                        @if ($item->url)
                                            <small>
                                                <a href="{{ $item->url }}"
                                                   target="_blank"
                                                   rel="noopener noreferrer"
                                                   class="text-primary">
                                                    <i class="bi bi-box-arrow-up-right"></i>
                                                    Website
                                                </a>
                                            </small>
                                        @endif
                                    </td>

                                    <td>
                                        @if ($item->kategori)
                                            <span class="badge bg-primary-subtle
                                                         text-primary fw-bold">
                                                {{ $item->kategori }}
                                            </span>
                                        @else
                                            <span class="text-muted">-</span>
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

                                    <td class="text-muted">
                                        {{ $item->created_at->format('d M Y') }}
                                    </td>

                                    <td class="pe-4 text-end">

                                        <div class="d-flex align-items-center gap-1 flex-nowrap justify-content-end">

                                            <a href="{{ route('admin.partnership.edit', $item) }}"
                                               class="btn btn-sm btn-light"
                                               title="Edit">
                                                <i class="bi bi-pencil-square text-primary"></i>
                                            </a>

                                            <form action="{{ route('admin.partnership.toggle', $item) }}"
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
                                                    data-bs-target="#modalHapusMitra"
                                                    data-hapus-url="{{ route('admin.partnership.destroy', $item) }}"
                                                    data-hapus-judul="{{ $item->name }}">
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
                label="mitra" />

            {{ $items->links() }}
        </div>

    @endif

</div>


<x-admin.delete-modal
    id="modalHapusMitra"
    title="Hapus Mitra"
    catatan="Logo mitra juga akan dihapus dari penyimpanan." />


@endsection
