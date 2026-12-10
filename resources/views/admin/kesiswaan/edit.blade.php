@extends('layouts.admin')

@section('title', 'Edit Kegiatan Kesiswaan')

@section('content')

<div class="container-fluid">

    <x-admin.page-header
        title="Edit Kegiatan"
        :subtitle="$kesiswaan->nama"
        :back="route('admin.kesiswaan.index')"
        back-label="Kembali" />


    <x-admin.alert />


    <form action="{{ route('admin.kesiswaan.update', $kesiswaan) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        @include('admin.kesiswaan._form', [
            'kesiswaan' => $kesiswaan,
            'kategoriTerpilih' => $kesiswaan->kategori,
        ])

    </form>


    @include('admin.kesiswaan._script')


    {{-- Hapus: di luar form update --}}

    <div class="card border-0 shadow-sm mt-4">

        <div class="card-body p-4">

            <h6 class="fw-bold text-danger mb-2">
                <i class="bi bi-exclamation-triangle me-2"></i>
                Hapus Kegiatan
            </h6>

            <p class="text-muted mb-3">
                Data dan foto akan dihapus permanen.
            </p>

            <form action="{{ route('admin.kesiswaan.destroy', $kesiswaan) }}"
                  method="POST"
                  onsubmit="return confirm('Yakin ingin menghapus kegiatan ini?');">

                @csrf
                @method('DELETE')

                <button type="submit"
                        class="btn btn-outline-danger">
                    <i class="bi bi-trash me-1"></i>
                    Hapus Kegiatan
                </button>

            </form>

        </div>

    </div>

</div>

@endsection