@extends('layouts.admin')

@section('title', 'Edit Foto')

@section('content')

<div class="container-fluid">

    <x-admin.page-header
        title="Edit Foto"
        :subtitle="$item->title"
        :back="route('admin.galeri.index')"
        back-label="Kembali" />


    <x-admin.alert />


    <form action="{{ route('admin.galeri.update', $item) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        @include('admin.galeri._form', ['item' => $item])

    </form>


    {{-- Hapus: di luar form update --}}
    <div class="card border-0 shadow-sm mt-4">

        <div class="card-body p-4">

            <h6 class="fw-bold text-danger mb-2">
                <i class="bi bi-exclamation-triangle me-2"></i>
                Hapus Foto
            </h6>

            <p class="text-muted mb-3">
                File gambar akan dihapus permanen dari server.
            </p>

            <form action="{{ route('admin.galeri.destroy', $item) }}"
                  method="POST"
                  onsubmit="return confirm('Yakin ingin menghapus foto ini?');">

                @csrf
                @method('DELETE')

                <button type="submit"
                        class="btn btn-outline-danger">
                    <i class="bi bi-trash me-1"></i>
                    Hapus Foto
                </button>

            </form>

        </div>

    </div>

</div>

@endsection