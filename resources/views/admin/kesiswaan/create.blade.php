@extends('layouts.admin')

@section('title', 'Tambah Kegiatan Kesiswaan')

@section('content')

<div class="container-fluid">

    <x-admin.page-header
        title="Tambah Kegiatan"
        subtitle="Tambahkan kegiatan kesiswaan baru beserta fotonya."
        :back="route('admin.kesiswaan.index')"
        back-label="Kembali" />


    <x-admin.alert />


    <form action="{{ route('admin.kesiswaan.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        @include('admin.kesiswaan._form', [
            'kesiswaan' => null,
            'kategoriTerpilih' => $kategoriTerpilih,
        ])

    </form>

    @include('admin.kesiswaan._script')

</div>

@endsection