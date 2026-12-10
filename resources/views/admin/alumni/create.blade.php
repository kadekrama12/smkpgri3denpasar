@extends('layouts.admin')

@section('title', 'Tambah Alumni')

@section('content')

<div class="container-fluid">

    <x-admin.page-header
        title="Tambah Alumni"
        subtitle="Tambahkan data alumni baru."
        :back="route('admin.alumni.index')"
        back-label="Kembali" />


    <x-admin.alert />


    <form action="{{ route('admin.alumni.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        @include('admin.alumni._form', ['item' => null])

    </form>

</div>

@endsection