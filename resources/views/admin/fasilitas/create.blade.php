@extends('layouts.admin')

@section('title', 'Tambah Fasilitas')

@section('content')

<div class="container-fluid">

    <x-admin.page-header
        title="Tambah Fasilitas"
        subtitle="Tambahkan fasilitas baru beserta fotonya."
        :back="route('admin.fasilitas.index')"
        back-label="Kembali" />


    <x-admin.alert />


    <form action="{{ route('admin.fasilitas.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        @include('admin.fasilitas._form', [
            'fasilitas' => null,
        ])

    </form>

</div>

@endsection