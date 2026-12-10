@extends('layouts.admin')

@section('title', 'Edit Fungsi BKK')

@section('content')

<div class="container-fluid">

    <x-admin.page-header
        title="Edit Tujuan & Fungsi"
        :subtitle="$item->judul"
        :back="route('admin.bkk.fungsi.index')"
        back-label="Kembali" />


    <x-admin.alert />


    <x-admin.tabs :items="[
        ['label' => 'Tentang', 'url' => route('admin.bkk.index')],
        ['label' => 'Tujuan & Fungsi', 'url' => route('admin.bkk.fungsi.index'), 'active' => true],
        ['label' => 'Lowongan', 'url' => route('admin.bkk.lowongan.index')],
    ]" />


    @include('admin.bkk._fungsi-form', ['item' => $item])

</div>

@endsection
