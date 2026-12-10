@extends('layouts.admin')

@section('title', 'Tambah Lowongan BKK')

@section('content')

<div class="container-fluid">

    <x-admin.page-header
        title="Tambah Lowongan Kerja"
        subtitle="Tambahkan lowongan kerja untuk tamatan sekolah."
        :back="route('admin.bkk.lowongan.index')"
        back-label="Kembali" />


    <x-admin.alert />


    <x-admin.tabs :items="[
        ['label' => 'Tentang', 'url' => route('admin.bkk.index')],
        ['label' => 'Tujuan & Fungsi', 'url' => route('admin.bkk.fungsi.index')],
        ['label' => 'Lowongan', 'url' => route('admin.bkk.lowongan.index'), 'active' => true],
    ]" />


    @include('admin.bkk._lowongan-form', ['item' => null])

</div>

@endsection
