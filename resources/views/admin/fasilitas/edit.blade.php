@extends('layouts.admin')

@section('title', 'Edit Fasilitas')

@section('content')

<div class="container-fluid">

    <x-admin.page-header
        title="Edit Fasilitas"
        :subtitle="$fasilitas->nama"
        :back="route('admin.fasilitas.index')"
        back-label="Kembali" />


    <x-admin.alert />


    <form action="{{ route('admin.fasilitas.update', $fasilitas) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        @include('admin.fasilitas._form', [
            'fasilitas' => $fasilitas,
        ])

    </form>


    {{-- Hapus: di luar form update --}}

    <div class="card border-0 shadow-sm mt-4">

        <div class="card-body p-4">

            <h6 class="fw-bold text-danger mb-2">
                <i class="bi bi-exclamation-triangle me-2"></i>
                Hapus Fasilitas
            </h6>

            <p class="text-muted mb-3">
                Data dan foto akan dihapus permanen.
            </p>

            <form action="{{ route('admin.fasilitas.destroy', $fasilitas) }}"
                  method="POST"
                  onsubmit="return confirm('Yakin ingin menghapus fasilitas ini?');">

                @csrf
                @method('DELETE')

                <button type="submit"
                        class="btn btn-outline-danger">
                    <i class="bi bi-trash me-1"></i>
                    Hapus Fasilitas
                </button>

            </form>

        </div>

    </div>

</div>

@endsection