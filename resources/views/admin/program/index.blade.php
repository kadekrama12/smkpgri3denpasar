@extends('layouts.admin')

@section('title', 'Program Keahlian')

@section('content')

<div class="container-fluid">

    <x-admin.page-header
        title="Program Keahlian"
        subtitle="Kelola program keahlian yang tampil di website."
        :back="route('admin.dashboard')"
        back-label="Dashboard">

        <x-slot:actions>

            @if (auth()->user()?->bolehFitur('create'))

            <a href="{{ route('admin.program.create') }}"
               class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>
                Tambah Program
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
        :action="route('admin.program.index')"
        :search="$filter['q']"
        search-placeholder="Cari judul, tagline, atau deskripsi..."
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
        :reset-url="route('admin.program.index')" />


    @if ($items->isEmpty())

        @if ($adaFilter)

            <x-admin.empty
                icon="search"
                title="Tidak ada data yang cocok"
                subtitle="Coba ubah kata kunci atau atur ulang filter yang dipakai."
                :action="route('admin.program.index')"
                action-label="Reset Filter" />

        @else


            <x-admin.empty
                icon="mortarboard"
                title="Belum Ada Program"
                subtitle="Tambahkan program keahlian seperti Perhotelan atau Kuliner."
                :action="route('admin.program.create')"
                action-label="Tambah Program" />



        @endif

    @else

        <div class="row g-3">

            @foreach ($items as $item)

                <div class="col-md-6 col-xl-4">

                    <div class="card border-0 shadow-sm h-100">

                        @if ($item->image)
                            <img src="{{ asset('storage/' . $item->image) }}"
                                 alt="{{ $item->title }}"
                                 class="card-img-top program-thumb">
                        @endif

                        <div class="card-body p-4">

                            <div class="d-flex justify-content-between
                                        align-items-start mb-2">

                                <span class="badge bg-primary-subtle
                                             text-primary">
                                    {{ $item->title }}
                                </span>

                                <span class="badge {{ $item->is_active
                                        ? 'bg-success-subtle text-success'
                                        : 'bg-secondary-subtle text-secondary' }}">
                                    {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>

                            </div>

                            <strong class="d-block mb-1">
                                /{{ $item->slug }}
                            </strong>

                            @if ($item->tagline)
                                <p class="text-muted small mb-2">
                                    {{ $item->tagline }}
                                </p>
                            @endif

                            @if ($item->description)
                                <p class="text-muted small mb-3">
                                    {{ Str::limit(
                                        strip_tags(
                                            $item->description
                                        ),
                                        90
                                    ) }}
                                </p>
                            @endif


                            <div class="d-flex gap-3 small text-muted mb-3">

                                <span>
                                    <i class="bi bi-list-check"></i>
                                    {{ count($item->kompetensi ?? []) }}
                                    kompetensi
                                </span>

                                <span>
                                    <i class="bi bi-tools"></i>
                                    {{ count($item->fasilitas ?? []) }}
                                    fasilitas
                                </span>

                            </div>


                            <div class="d-flex justify-content-end gap-1">

                                <a href="{{ route('admin.program.edit', $item) }}"
                                   class="btn btn-sm btn-light">
                                    <i class="bi bi-pencil-square text-primary"></i>
                                </a>

                                <form action="{{ route('admin.program.toggle', $item) }}"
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

                                <form action="{{ route('admin.program.destroy', $item) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus program ini?');">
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
                label="program" />

        @if ($items->hasPages())

            <div class="mt-4">
                {{ $items->links() }}
            </div>

        @endif

    @endif

</div>

@endsection