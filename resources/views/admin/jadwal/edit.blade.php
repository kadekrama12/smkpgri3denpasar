@extends('layouts.admin')

@section('title', 'Edit Jadwal Pelajaran')

@section('content')

<div class="container-fluid">

    <x-admin.page-header
        title="Edit Jadwal Pelajaran"
        subtitle="Ubah data jadwal. File PDF boleh diganti atau dipertahankan."
        :back="route('admin.jadwal.index')"
        back-label="Kembali" />


    <x-admin.alert />


    <form action="{{ route('admin.jadwal.update', $item) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        @method('PUT')

        @include('admin.jadwal._form', [
            'item' => $item,
            'kategori' => $kategori,
        ])

    </form>

</div>

@endsection
