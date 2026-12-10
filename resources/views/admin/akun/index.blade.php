@extends('layouts.admin')

@section('title', 'Kelola Akun')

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
        title="Kelola Akun"
        subtitle="Atur akun Admin dan OSIS yang bisa masuk dashboard."
        :back="route('admin.dashboard')"
        back-label="Dashboard">

        <x-slot:actions>

            @if (auth()->user()?->bolehFitur('create'))

            <a href="{{ route('admin.akun.create') }}"
               class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>
                Tambah Akun
            </a>
        
            @endif
        </x-slot:actions>

    </x-admin.page-header>


    <x-admin.alert />


    <x-admin.filter-bar
        :action="route('admin.akun.index')"
        :search="$filter['q']"
        search-placeholder="Cari nama, username, atau email..."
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
        :category-options="$daftarPeran"
        show-category
        :per-page="$filter['per_page']"
        :reset-url="route('admin.akun.index')" />


    @if ($items->isEmpty())

        @if ($adaFilter)

            <x-admin.empty
                icon="search"
                title="Tidak ada data yang cocok"
                subtitle="Coba ubah kata kunci atau atur ulang filter yang dipakai."
                :action="route('admin.akun.index')"
                action-label="Reset Filter" />

        @else

            <x-admin.empty
                icon="person-badge"
                title="Belum Ada Akun"
                subtitle="Tambahkan akun Admin atau OSIS yang bisa mengelola website."
                :action="route('admin.akun.create')"
                action-label="Tambah Akun" />

        @endif

    @else

        <div class="card border-0 shadow-sm">

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th class="ps-4" style="width: 60px;">#</th>
                                <th style="width: 60px;">Avatar</th>
                                <th>Nama</th>
                                <th style="width: 160px;">Username</th>
                                <th style="width: 130px;">Peran</th>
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
                                        <span class="admin-avatar"
                                              style="width: 38px; height: 38px;
                                                     font-size: 14px;">
                                            {{ strtoupper(
                                                substr($item->name, 0, 1)
                                            ) }}
                                        </span>
                                    </td>

                                    <td>
                                        <strong class="d-block">
                                            {{ $item->name }}
                                        </strong>

                                        <small class="text-muted">
                                            {{ $item->email }}
                                        </small>
                                    </td>

                                    <td class="text-muted">
                                        {{ $item->username }}
                                    </td>

                                    <td>
                                        <span class="badge bg-{{ $item->role_badge }}-subtle
                                                     text-{{ $item->role_badge }}-emphasis fw-bold">
                                            {{ $item->role_label }}
                                        </span>
                                    </td>

                                    <td class="text-center">
                                        <span class="badge {{ $item->is_active
                                                ? 'bg-success-subtle text-success-emphasis'
                                                : 'bg-secondary-subtle text-secondary-emphasis' }}">
                                            {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>

                                    <td class="text-muted">
                                        {{ $item->created_at->format('d M Y') }}
                                    </td>

                                    <td class="pe-4 text-end">

                                        <div class="d-flex align-items-center gap-1 flex-nowrap justify-content-end">

                                            <a href="{{ route('admin.akun.edit', $item) }}"
                                               class="btn btn-sm btn-light"
                                               title="Edit">
                                                <i class="bi bi-pencil-square text-primary"></i>
                                            </a>

                                            @if ($item->id !== auth()->id())
                                                <form action="{{ route('admin.akun.destroy', $item) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Yakin ingin menghapus akun ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="btn btn-sm btn-light"
                                                            title="Hapus">
                                                        <i class="bi bi-trash text-danger"></i>
                                                    </button>
                                                </form>
                                            @endif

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
                label="akun" />

            {{ $items->links() }}
        </div>

    @endif

</div>

@endsection
