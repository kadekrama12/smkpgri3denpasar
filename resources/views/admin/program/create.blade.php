@extends('layouts.admin')

@section('title', 'Tambah Program')

@section('content')

<div class="container-fluid">

    <x-admin.page-header
        title="Tambah Program"
        subtitle="Tambahkan program keahlian baru."
        :back="route('admin.program.index')"
        back-label="Kembali" />


    <x-admin.alert />


    <form action="{{ route('admin.program.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        @include('admin.program._form', ['item' => null])

    </form>

</div>

@endsection