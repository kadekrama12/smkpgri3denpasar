@extends('layouts.admin')

@section('title', 'Edit Alumni')

@section('content')

<div class="container-fluid">

    <x-admin.page-header
        title="Edit Alumni"
        :subtitle="$item->nama"
        :back="route('admin.alumni.index')"
        back-label="Kembali" />


    <x-admin.alert />


    <form action="{{ route('admin.alumni.update', $item) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        @include('admin.alumni._form', ['item' => $item])

    </form>


    {{-- Hapus: di luar form update --}}
    <div class="card border-0 shadow-sm mt-4">

        <div class="card-body p-4">

            <h6 class="fw-bold text-danger mb-2">
                <i class="bi bi-exclamation-triangle me-2"></i>
                Hapus Alumni
            </h6>

            <p class="text-muted mb-3">
                Data yang sudah dihapus tidak dapat dikembalikan.
            </p>

            <form action="{{ route('admin.alumni.destroy', $item) }}"
                  method="POST"
                  onsubmit="return confirm('Yakin ingin menghapus data alumni ini?');">

                @csrf
                @method('DELETE')

                <button type="submit"
                        class="btn btn-outline-danger">
                    <i class="bi bi-trash me-1"></i>
                    Hapus Alumni
                </button>

            </form>

        </div>

    </div>

</div>

@endsection