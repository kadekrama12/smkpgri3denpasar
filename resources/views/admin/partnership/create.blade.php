@extends('layouts.admin')

@section('title', 'Tambah Mitra')

@section('content')

<div class="container-fluid">

    <x-admin.page-header
        title="Tambah Mitra"
        subtitle="Tambahkan logo mitra industri baru."
        :back="route('admin.partnership.index')"
        back-label="Kembali" />


    <x-admin.alert />


    <form action="{{ route('admin.partnership.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        @include('admin.partnership._form', [
            'item' => null,
            'opsiKategori' => $opsiKategori,
        ])

    </form>

</div>

@endsection