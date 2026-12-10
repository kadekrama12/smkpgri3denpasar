@extends('layouts.admin')

@section('title', 'Edit Mitra')

@section('content')

<div class="container-fluid">

    <x-admin.page-header
        title="Edit Mitra"
        :subtitle="$item->name"
        :back="route('admin.partnership.index')"
        back-label="Kembali" />


    <x-admin.alert />


    <form action="{{ route('admin.partnership.update', $item) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        @include('admin.partnership._form', [
            'item' => $item,
            'opsiKategori' => $opsiKategori,
        ])

    </form>


    {{-- Hapus: di luar form update --}}
    <div class="card border-0 shadow-sm mt-4">

        <div class="card-body p-4">

            <h6 class="fw-bold text-danger mb-2">
                <i class="bi bi-exclamation-triangle me-2"></i>
                Hapus Mitra
            </h6>

            <p class="text-muted mb-3">
                File logo akan dihapus permanen dari server.
            </p>

            <button type="button"
                    class="btn btn-outline-danger"
                    data-bs-toggle="modal"
                    data-bs-target="#modalHapusMitra"
                    data-hapus-url="{{ route('admin.partnership.destroy', $item) }}"
                    data-hapus-judul="{{ $item->name }}">
                <i class="bi bi-trash me-1"></i>
                Hapus Mitra
            </button>

        </div>

    </div>


    <x-admin.delete-modal
        id="modalHapusMitra"
        title="Hapus Mitra"
        catatan="Logo mitra juga akan dihapus dari penyimpanan." />

</div>

@endsection