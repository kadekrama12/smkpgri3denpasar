@extends('layouts.admin')

@section('title', 'Tambah Akun')

@section('content')

<div class="container-fluid">

    <x-admin.page-header
        title="Tambah Akun"
        subtitle="Buat akun Admin atau OSIS untuk dashboard."
        :back="route('admin.akun.index')"
        back-label="Kembali" />


    <x-admin.alert />


    <form action="{{ route('admin.akun.store') }}"
          method="POST">

        @csrf

        @include('admin.akun._form', [
            'item' => null,
            'daftarPeran' => $daftarPeran,
        ])

    </form>

</div>

@endsection
