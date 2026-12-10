@extends('layouts.admin')

@section('title', 'Edit Komentar')

@section('content')

<div class="container-fluid">

    {{-- HEADER --}}

    <x-admin.page-header
        title="Edit Komentar"
        subtitle="Perbaiki isi komentar dari pembaca."
        :back="route('admin.komentar.index')"
        back-label="Kembali" />


    {{-- FLASH --}}

    <x-admin.alert />


    <form action="{{ route('admin.komentar.update', $komentar) }}"
          method="POST">

        @csrf
        @method('PUT')


        <div class="row g-4">

            {{-- FORM --}}

            <div class="col-lg-8">

                <div class="card border-0 shadow-sm mb-4">

                    <div class="card-body p-4">

                        <div class="row g-3">

                            <div class="col-md-6">

                                <label class="form-label fw-semibold">
                                    Nama
                                    <span class="text-danger">*</span>
                                </label>

                                <input type="text"
                                       name="nama"
                                       class="form-control @error('nama') is-invalid @enderror"
                                       value="{{ old('nama', $komentar->nama) }}"
                                       required>

                                @error('nama')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            <div class="col-md-6">

                                <label class="form-label fw-semibold">
                                    Email
                                    <span class="text-muted">(opsional)</span>
                                </label>

                                <input type="email"
                                       name="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email', $komentar->email) }}"
                                       placeholder="email@contoh.com">

                                @error('email')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            <div class="col-12">

                                <label class="form-label fw-semibold">
                                    Isi Komentar
                                    <span class="text-danger">*</span>
                                </label>

                                <textarea name="pesan"
                                          rows="6"
                                          class="form-control @error('pesan') is-invalid @enderror"
                                          required>{{ old('pesan', $komentar->pesan) }}</textarea>

                                @error('pesan')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                        </div>

                    </div>

                </div>

            </div>


            {{-- SIDEBAR --}}

            <div class="col-lg-4">

                <div class="card border-0 shadow-sm"
                     style="position: sticky; top: 100px;">

                    <div class="card-body p-4">

                        {{-- INFO --}}

                        <h6 class="fw-bold mb-3">
                            <i class="bi bi-info-circle me-2 text-primary"></i>
                            Informasi
                        </h6>

                        <table class="table table-sm mb-4">

                            <tbody>
                                <tr>
                                    <td class="text-muted">Berita</td>
                                    <td class="text-end">
                                        @if ($komentar->berita)
                                            {{ Str::limit(
                                                $komentar->berita->title, 28
                                            ) }}
                                        @else
                                            <span class="text-muted">
                                                -
                                            </span>
                                        @endif
                                    </td>
                                </tr>

                                <tr>
                                    <td class="text-muted">Waktu</td>
                                    <td class="text-end">
                                        {{ $komentar->created_at
                                            ->translatedFormat('d M Y H:i') }}
                                    </td>
                                </tr>

                                <tr>
                                    <td class="text-muted">Status</td>
                                    <td class="text-end">
                                        <span class="badge {{ $komentar->is_active
                                                ? 'bg-success-subtle text-success'
                                                : 'bg-secondary-subtle text-secondary' }}">
                                            {{ $komentar->is_active
                                                ? 'Tampil'
                                                : 'Disembunyikan' }}
                                        </span>
                                    </td>
                                </tr>
                            </tbody>

                        </table>


                        {{-- TOMBOL --}}

                        <button type="submit"
                                class="btn btn-primary w-100">
                            <i class="bi bi-save me-1"></i>
                            Simpan Perubahan
                        </button>

                        <a href="{{ route('admin.komentar.index') }}"
                           class="btn btn-light w-100 mt-2">
                            Batal
                        </a>


                        <hr class="my-4">


                        {{-- HAPUS --}}

                        <form action="{{ route('admin.komentar.destroy', $komentar) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus komentar ini?');">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-outline-danger w-100">
                                <i class="bi bi-trash me-1"></i>
                                Hapus Komentar
                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </form>

</div>

@endsection