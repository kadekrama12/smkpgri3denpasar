@extends('layouts.admin')

@section('title', 'Komentar Berita')

@section('content')

<div class="container-fluid">

    {{-- HEADER --}}

    <div class="d-flex flex-wrap justify-content-between
                align-items-center gap-3 mb-4">

        <div>

            <h2 class="fw-bold mb-1">
                Komentar Berita
            </h2>

            <p class="text-muted mb-0">
                Kelola komentar yang masuk dari
                pembaca website.
            </p>

        </div>

        <a href="{{ route('admin.dashboard') }}"
           class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left me-1"></i>

            Dashboard

        </a>

    </div>


    {{-- STATISTIK --}}

    <div class="row g-3 mb-4">

        <div class="col-md-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex align-items-center">

                        <div class="bg-primary bg-opacity-10
                                    text-primary rounded-3 p-3 me-3">

                            <i class="bi bi-chat-square-text fs-4"></i>

                        </div>

                        <div>

                            <p class="text-muted mb-0 small">
                                Total Komentar
                            </p>

                            <h3 class="fw-bold mb-0">
                                {{ $total }}
                            </h3>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <div class="col-md-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex align-items-center">

                        <div class="bg-success bg-opacity-10
                                    text-success rounded-3 p-3 me-3">

                            <i class="bi bi-eye fs-4"></i>

                        </div>

                        <div>

                            <p class="text-muted mb-0 small">
                                Ditampilkan
                            </p>

                            <h3 class="fw-bold mb-0">
                                {{ $aktif }}
                            </h3>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <div class="col-md-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex align-items-center">

                        <div class="bg-secondary bg-opacity-10
                                    text-secondary rounded-3 p-3 me-3">

                            <i class="bi bi-eye-slash fs-4"></i>

                        </div>

                        <div>

                            <p class="text-muted mb-0 small">
                                Disembunyikan
                            </p>

                            <h3 class="fw-bold mb-0">
                                {{ $disembunyikan }}
                            </h3>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- FLASH --}}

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
        :action="route('admin.komentar.index')"
        :search="$filter['q']"
        search-placeholder="Cari nama, pesan, atau email..."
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
        :reset-url="route('admin.komentar.index')" />


    {{-- DAFTAR --}}

    <div class="card border-0 shadow-sm">

        <div class="card-body p-0">

            @if ($items->isEmpty())

        @if ($adaFilter)

            <x-admin.empty
                icon="search"
                title="Tidak ada data yang cocok"
                subtitle="Coba ubah kata kunci atau atur ulang filter yang dipakai."
                :action="route('admin.komentar.index')"
                action-label="Reset Filter" />

        @else


                    <x-admin.empty
                        icon="chat-square-text"
                        title="Belum Ada Komentar"
                        subtitle="Komentar dari pembaca akan muncul di sini." />



        @endif

    @else

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th class="ps-4" style="width: 50px;">#</th>
                                <th style="width: 160px;">Nama</th>
                                <th>Komentar</th>
                                <th style="width: 180px;">Berita</th>
                                <th style="width: 130px;">Waktu</th>
                                <th class="pe-4 text-end" style="width: 140px;">Aksi</th>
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
                                            {{ $item->nama }}
                                        </strong>

                                        @if ($item->email)
                                            <small class="text-muted">
                                                {{ $item->email }}
                                            </small>
                                        @endif
                                    </td>

                                    <td>
                                        <span class="d-block mb-2"
                                              style="max-width: 420px;">
                                            {{ Str::limit(
                                                $item->pesan, 120
                                            ) }}
                                        </span>

                                        <span class="badge {{ $item->is_active
                                                ? 'bg-success-subtle text-success'
                                                : 'bg-secondary-subtle text-secondary' }}">
                                            {{ $item->is_active
                                                ? 'Tampil'
                                                : 'Disembunyikan' }}
                                        </span>
                                    </td>

                                    <td>
                                        @if ($item->berita)
                                            <a href="{{ route('berita.show', $item->berita->slug) }}"
                                               target="_blank"
                                               class="text-decoration-none">
                                                {{ Str::limit(
                                                    $item->berita->title, 32
                                                ) }}
                                            </a>
                                        @else
                                            <span class="text-muted">
                                                Berita dihapus
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        <small class="text-muted">
                                            {{ $item->created_at
                                                ->translatedFormat('d M Y H:i') }}
                                        </small>
                                    </td>

                                    <td class="pe-4 text-end">

                                        <x-admin.row-actions
                                            :edit-route="route('admin.komentar.edit', $item)"
                                            :toggle-route="route('admin.komentar.toggle', $item)"
                                            :delete-route="route('admin.komentar.destroy', $item)"
                                            :active="$item->is_active"
                                            delete-message="Yakin ingin menghapus komentar ini?" />

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @endif

        </div>

    </div>


    {{-- PAGINASI --}}

<x-admin.list-summary
                :items="$items"
                label="komentar" />

    @if ($items->hasPages())
        <div class="mt-3">
            {{ $items->links() }}
        </div>
    @endif

</div>

@endsection