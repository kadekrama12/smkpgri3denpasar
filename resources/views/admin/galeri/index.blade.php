@extends('layouts.admin')

@section('title', 'Galeri')

@section('content')

<div class="container-fluid">

    <x-admin.page-header
        title="Galeri"
        subtitle="Kelola foto kegiatan sekolah."
        :back="route('admin.dashboard')"
        back-label="Dashboard">

        <x-slot:actions>

            @if (auth()->user()?->bolehFitur('create'))

            <a href="{{ route('admin.galeri.create') }}"
               class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>
                Upload Foto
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
        :action="route('admin.galeri.index')"
        :search="$filter['q']"
        search-placeholder="Cari judul, album, atau lokasi..."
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
        :reset-url="route('admin.galeri.index')" />


    @if ($items->isEmpty())

        @if ($adaFilter)

            <x-admin.empty
                icon="search"
                title="Tidak ada data yang cocok"
                subtitle="Coba ubah kata kunci atau atur ulang filter yang dipakai."
                :action="route('admin.galeri.index')"
                action-label="Reset Filter" />

        @else


            <x-admin.empty
                icon="images"
                title="Galeri Masih Kosong"
                subtitle="Unggah foto kegiatan sekolah untuk ditampilkan di halaman depan."
                :action="route('admin.galeri.create')"
                action-label="Upload Foto" />



        @endif

    @else

        <div class="row g-3">

            @foreach ($items as $item)

                <div class="col-6 col-md-4 col-xl-3">

                    <div class="card border-0 shadow-sm h-100">

                        <div class="position-relative">

                            <img src="{{ asset('storage/' . $item->image) }}"
                                 alt="{{ $item->title }}"
                                 class="card-img-top galeri-thumb">

                            @if (!$item->is_active)
                                <span class="badge bg-dark position-absolute
                                             top-0 end-0 m-2">
                                    Nonaktif
                                </span>
                            @endif

                            @if ($item->is_large)
                                <span class="badge bg-warning position-absolute
                                             top-0 start-0 m-2">
                                    <i class="bi bi-arrows-fullscreen"></i>
                                </span>
                            @endif

                        </div>

                        <div class="card-body p-3">

                            <strong class="d-block small mb-1">
                                {{ $item->title }}
                            </strong>

                            @if ($item->album)
                                <small class="text-muted d-block mb-2">
                                    {{ $item->album }}
                                </small>
                            @endif

                            <small class="text-muted d-block">
                                {{ $item->created_at
                                    ? $item->created_at->format('d M Y')
                                    : '-' }}
                            </small>

                            <div class="d-flex justify-content-end gap-1">

                                <a href="{{ route('admin.galeri.edit', $item) }}"
                                   class="btn btn-sm btn-light">
                                    <i class="bi bi-pencil-square text-primary"></i>
                                </a>

                                <form action="{{ route('admin.galeri.toggle', $item) }}"
                                      method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="btn btn-sm btn-light">
                                        <i class="bi {{ $item->is_active
                                                ? 'bi-toggle-on text-warning'
                                                : 'bi-toggle-off text-muted' }}"></i>
                                    </button>
                                </form>

                                <form action="{{ route('admin.galeri.destroy', $item) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus foto ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="btn btn-sm btn-light">
                                        <i class="bi bi-trash text-danger"></i>
                                    </button>
                                </form>

                            </div>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>


<x-admin.list-summary
                :items="$items"
                label="foto" />

        @if ($items->hasPages())

            <div class="mt-4">
                {{ $items->links() }}
            </div>

        @endif

    @endif

</div>

@endsection