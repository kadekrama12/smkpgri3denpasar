@extends('layouts.admin')

@section('title', 'Upload Foto')

@section('content')

<div class="container-fluid">

    <x-admin.page-header
        title="Upload Foto"
        subtitle="Tambahkan foto baru ke galeri sekolah."
        :back="route('admin.galeri.index')"
        back-label="Kembali" />


    <x-admin.alert />


    <form action="{{ route('admin.galeri.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        @include('admin.galeri._form', ['item' => null])

    </form>

</div>

@endsection