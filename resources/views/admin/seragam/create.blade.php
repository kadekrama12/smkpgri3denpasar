@extends('layouts.admin')

@section('title', 'Tambah Seragam')

@section('content')

<div class="container-fluid">

    <x-admin.page-header
        title="Tambah Seragam"
        subtitle="Tambahkan ketentuan seragam harian."
        :back="route('admin.seragam.index')"
        back-label="Kembali" />


    <x-admin.alert />


    <form action="{{ route('admin.seragam.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        @include('admin.seragam._form', ['item' => null])

    </form>

</div>

@endsection