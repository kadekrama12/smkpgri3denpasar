@extends('layouts.admin')

@section('title', 'Hero Slider')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold mb-1">
                Hero Slider
            </h2>

            <p class="text-muted mb-0">
                Kelola slider utama halaman Beranda.
            </p>
        </div>

        @if (auth()->user()?->bolehFitur('create'))

        <a href="{{ route('admin.beranda.hero.create') }}"
           class="btn btn-primary">

            <i class="bi bi-plus-lg me-1"></i>

            Tambah Slider

        </a>

        @endif

    </div>


    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show">

            <i class="bi bi-check-circle me-2"></i>

            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>

    @endif


    <div class="card border-0 shadow-sm">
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
        :action="route('admin.beranda.hero.index')"
        :search="$filter['q']"
        search-placeholder="Cari judul, subjudul, atau teks tombol..."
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
        :reset-url="route('admin.beranda.hero.index')" />


        <div class="card-body">

            @if (! $slides->isEmpty())

                <div class="table-responsive">

                    <table class="table align-middle">

                        <thead>

                            <tr>

                                <th>No</th>

                                <th>Gambar</th>

                                <th>Judul</th>

                                <th>Urutan</th>

                                <th>Status</th>

                                <th>Aksi</th>

                            </tr>

                        </thead>

                        <tbody>

                        @foreach($slides as $slide)

                            <tr>

                                <td>
                                    {{ $loop->iteration }}
                                </td>

                                <td>

                                    <img
                                        src="{{ asset('storage/' . $slide->image) }}"
                                        alt="{{ $slide->title }}"
                                        style="
                                            width:150px;
                                            height:80px;
                                            object-fit:cover;
                                            border-radius:8px;
                                        "
                                    >

                                </td>

                                <td>

                                    <strong>
                                        {{ $slide->title }}
                                    </strong>

                                    @if($slide->subtitle)

                                        <div class="small text-muted">
                                            {{ $slide->subtitle }}
                                        </div>

                                    @endif

                                </td>

                                <td>
                                    {{ $slide->sort_order }}
                                </td>

                                <td>

                                    @if($slide->is_active)

                                        <span class="badge bg-success">
                                            Aktif
                                        </span>

                                    @else

                                        <span class="badge bg-secondary">
                                            Nonaktif
                                        </span>

                                    @endif

                                </td>

                                <td>

                                    <div class="d-flex gap-1">

                                        <a
                                            href="{{ route('admin.beranda.hero.edit', $slide) }}"
                                            class="btn btn-sm btn-outline-primary"
                                        >
                                            <i class="bi bi-pencil"></i>
                                        </a>


                                        <form
                                            action="{{ route('admin.beranda.hero.toggle', $slide) }}"
                                            method="POST"
                                        >

                                            @csrf
                                            @method('PATCH')

                                            <button
                                                type="submit"
                                                class="btn btn-sm btn-outline-warning"
                                            >

                                                @if($slide->is_active)

                                                    <i class="bi bi-eye-slash"></i>

                                                @else

                                                    <i class="bi bi-eye"></i>

                                                @endif

                                            </button>

                                        </form>


                                        <form
                                            action="{{ route('admin.beranda.hero.destroy', $slide) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus slider ini?')"
                                        >

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="btn btn-sm btn-outline-danger"
                                            >

                                                <i class="bi bi-trash"></i>

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @endforeach

                        </tbody>

                    </table>

                </div>

                <div class="mt-3">

                    <x-admin.list-summary
                        :items="$slides"
                        label="slider" />

                    {{ $slides->links() }}

                </div>

            @else

                @if ($adaFilter)

                    <div class="text-center py-5">

                        <i class="bi bi-search display-4 text-muted"></i>

                        <h5 class="mt-3">
                            Tidak ada data yang cocok
                        </h5>

                        <p class="text-muted">
                            Coba ubah kata kunci atau atur ulang filter
                            yang dipakai.
                        </p>

                        <a
                            href="{{ route('admin.beranda.hero.index') }}"
                            class="btn btn-outline-secondary"
                        >

                            <i class="bi bi-arrow-counterclockwise me-1"></i>

                            Reset Filter

                        </a>

                    </div>

                @else

                    <div class="text-center py-5">

                        <i class="bi bi-images display-4 text-muted"></i>

                        <h5 class="mt-3">
                            Belum ada Hero Slider
                        </h5>

                        <p class="text-muted">
                            Tambahkan slider pertama untuk halaman Beranda.
                        </p>

                        <a
                            href="{{ route('admin.beranda.hero.create') }}"
                            class="btn btn-primary"
                        >

                            <i class="bi bi-plus-lg me-1"></i>

                            Tambah Slider

                        </a>

                    </div>

                @endif

            @endif

        </div>

    </div>

</div>

@endsection