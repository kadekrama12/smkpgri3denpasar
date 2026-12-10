@extends('layouts.admin')

@section('title', 'Edit Dokumen Prakerin')

@section('content')

<div class="container-fluid">

    <x-admin.page-header
        title="Edit Dokumen"
        :subtitle="$item->judul"
        :back="route('admin.prakerin.dokumen.index')"
        back-label="Kembali" />


    <x-admin.alert />


    <x-admin.tabs :items="[
        ['label' => 'Tentang', 'url' => route('admin.prakerin.index')],
        ['label' => 'Alur Kegiatan', 'url' => route('admin.prakerin.alur.index')],
        ['label' => 'Dokumen', 'url' => route('admin.prakerin.dokumen.index'), 'active' => true],
    ]" />


    @include('admin.prakerin._dokumen-form', ['item' => $item])

</div>

@endsection
