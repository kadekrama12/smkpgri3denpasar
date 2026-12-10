@extends('layouts.admin')

@section('title', 'Edit Lowongan BKK')

@section('content')

<div class="container-fluid">

    <x-admin.page-header
        title="Edit Lowongan Kerja"
        :subtitle="$item->posisi . ' - ' . $item->perusahaan"
        :back="route('admin.bkk.lowongan.index')"
        back-label="Kembali" />


    <x-admin.alert />


    <x-admin.tabs :items="[
        ['label' => 'Tentang', 'url' => route('admin.bkk.index')],
        ['label' => 'Tujuan & Fungsi', 'url' => route('admin.bkk.fungsi.index')],
        ['label' => 'Lowongan', 'url' => route('admin.bkk.lowongan.index'), 'active' => true],
    ]" />


    @include('admin.bkk._lowongan-form', ['item' => $item])

</div>

@endsection
