@extends('layouts.admin')

@section('title', 'Akses CRUD')

@section('content')

<div class="container-fluid">

    <x-admin.page-header
        title="Akses CRUD per Peran"
        subtitle="Nonaktifkan fitur tambah, ubah, atau hapus untuk peran Admin dan OSIS."
        :back="route('admin.dashboard')"
        back-label="Dashboard" />


    <x-admin.alert />


    <div class="card border-0 shadow-sm">

        <div class="card-body p-4">

            <div class="alert alert-info border-0 mb-4"
                 style="background: #eef2ff; color: #3730a3;">
                <i class="bi bi-info-circle me-2"></i>
                Perubahan berlaku segera untuk seluruh akun
                dengan peran tersebut. Menu yang dinonaktifkan
                tidak bisa dibuka dan tombolnya disembunyikan.
            </div>


            <form action="{{ route('admin.fitur.update') }}"
                  method="POST">

                @csrf

                <div class="table-responsive">

                    <table class="table align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th style="width: 220px;">Peran</th>

                                @foreach ($daftarFitur as $fitur => $label)
                                    <th class="text-center">
                                        {{ $label }}
                                    </th>
                                @endforeach
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($daftarPeran as $role => $labelPeran)

                                <tr>

                                    <td>
                                        <strong>
                                            {{ $labelPeran }}
                                        </strong>

                                        <small class="text-muted d-block">
                                            {{ $role }}
                                        </small>
                                    </td>

                                    @foreach ($daftarFitur as $fitur => $labelFitur)

                                        <td class="text-center">

                                            {{-- Nilai 0 supaya tidak aktif
                                                 tetap terkirim. --}}
                                            <input type="hidden"
                                                   name="fitur[{{ $role }}.{{ $fitur }}]"
                                                   value="0">

                                            <div class="form-check form-switch d-inline-block">
                                                <input class="form-check-input"
                                                       type="checkbox"
                                                       role="switch"
                                                       name="fitur[{{ $role }}.{{ $fitur }}]"
                                                       value="1"
                                                       id="fitur{{ $role }}{{ $fitur }}"
                                                       aria-label="{{ $labelPeran }} - {{ $labelFitur }}"
                                                       @checked($data[$role][$fitur] ?? false)>
                                            </div>

                                        </td>

                                    @endforeach

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>


                <div class="d-flex flex-wrap gap-2 mt-4">

                    <button type="submit"
                            class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Simpan Akses
                    </button>

                    <a href="{{ route('admin.dashboard') }}"
                       class="btn btn-light">
                        Kembali
                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection
