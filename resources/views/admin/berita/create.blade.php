@extends('layouts.admin')

@section('title', 'Tambah Berita')

@section('content')

<div class="container-fluid">

    <x-admin.page-header
        title="Tambah Berita"
        subtitle="Buat kabar baru untuk website sekolah."
        :back="route('admin.berita.index')"
        back-label="Kembali" />


    <x-admin.alert />


    <form action="{{ route('admin.berita.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        @include('admin.berita._form', ['item' => null])

    </form>

</div>

@endsection