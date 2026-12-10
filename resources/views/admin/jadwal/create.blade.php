@extends('layouts.admin')

@section('title', 'Tambah Jadwal Pelajaran')

@section('content')

<div class="container-fluid">

    <x-admin.page-header
        title="Tambah Jadwal Pelajaran"
        subtitle="Unggah file PDF jadwal pelajaran."
        :back="route('admin.jadwal.index')"
        back-label="Kembali" />


    <x-admin.alert />


    <form action="{{ route('admin.jadwal.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        @include('admin.jadwal._form', [
            'item' => null,
            'kategori' => $kategori,
        ])

    </form>

</div>

@endsection
