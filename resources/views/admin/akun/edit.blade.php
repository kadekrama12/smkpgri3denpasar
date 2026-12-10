@extends('layouts.admin')

@section('title', 'Edit Akun')

@section('content')

<div class="container-fluid">

    <x-admin.page-header
        title="Edit Akun"
        :subtitle="$item->name"
        :back="route('admin.akun.index')"
        back-label="Kembali" />


    <x-admin.alert />


    <form action="{{ route('admin.akun.update', $item) }}"
          method="POST">

        @csrf

        @method('PUT')

        @include('admin.akun._form', [
            'item' => $item,
            'daftarPeran' => $daftarPeran,
        ])

    </form>

</div>

@endsection
