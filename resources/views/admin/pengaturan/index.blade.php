@extends('layouts.admin')

@section('title', 'Pengaturan')

@section('content')

<div class="container-fluid">

    <x-admin.page-header
        title="Pengaturan Situs"
        subtitle="Konfigurasi umum informasi website."
        :back="route('admin.dashboard')"
        back-label="Dashboard">

        <x-slot:actions>
            <a href="{{ route('admin.pengaturan.edit') }}"
               class="btn btn-primary">
                <i class="bi bi-pencil-square me-1"></i>
                {{ $settings ? 'Edit' : 'Isi Sekarang' }}
            </a>
        </x-slot:actions>

    </x-admin.page-header>


    <x-admin.alert />


    @if (!$settings)

        <x-admin.empty
            icon="gear"
            title="Pengaturan Belum Diisi"
            subtitle="Isi konfigurasi situs agar dapat dipakai di halaman depan."
            :action="route('admin.pengaturan.edit')"
            action-label="Isi Pengaturan" />

    @else

        <div class="row g-4">

            <div class="col-lg-6">

                <div class="card border-0 shadow-sm h-100">

                    <div class="card-body p-4">

                        <h6 class="fw-bold mb-3">
                            <i class="bi bi-globe me-2 text-primary"></i>
                            Identitas Situs
                        </h6>

                        <table class="table table-sm mb-0">

                            <tbody>
                                <tr>
                                    <td class="text-muted">Nama Situs</td>
                                    <td class="text-end fw-semibold">
                                        {{ $settings->site_name }}
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Meta Title</td>
                                    <td class="text-end">
                                        {{ $settings->meta_title ?: '-' }}
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-muted">
                                        Meta Description
                                    </td>
                                    <td class="text-end small">
                                        {{ Str::limit(
                                            $settings->meta_description ?: '-',
                                            60
                                        ) }}
                                    </td>
                                </tr>
                            </tbody>

                        </table>

                    </div>

                </div>

            </div>


            <div class="col-lg-6">

                <div class="card border-0 shadow-sm h-100">

                    <div class="card-body p-4">

                        <h6 class="fw-bold mb-3">
                            <i class="bi bi-telephone me-2 text-success"></i>
                            Kontak
                        </h6>

                        <table class="table table-sm mb-0">

                            <tbody>
                                <tr>
                                    <td class="text-muted">Telepon</td>
                                    <td class="text-end fw-semibold">
                                        {{ $settings->telepon ?: '-' }}
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-muted">WhatsApp</td>
                                    <td class="text-end fw-semibold">
                                        {{ $settings->whatsapp ?: '-' }}
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Email</td>
                                    <td class="text-end">
                                        {{ $settings->email ?: '-' }}
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Alamat</td>
                                    <td class="text-end small">
                                        {{ Str::limit(
                                            $settings->alamat ?: '-',
                                            60
                                        ) }}
                                    </td>
                                </tr>
                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

            <div class="col-12">

                <div class="card border-0 shadow-sm">

                    <div class="card-body p-4">

                        <h6 class="fw-bold mb-3">
                            <i class="bi bi-share me-2 text-info"></i>
                            Media Sosial
                        </h6>

                        <div class="d-flex flex-wrap gap-2">

                            @foreach ([
                                'facebook' => 'Facebook',
                                'instagram' => 'Instagram',
                                'youtube' => 'YouTube',
                                'tiktok' => 'TikTok',
                            ] as $field => $label)

                                @if ($settings->{$field})
                                    <a href="{{ $settings->{$field} }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-box-arrow-up-right"></i>
                                        {{ $label }}
                                    </a>
                                @else
                                    <button class="btn btn-sm btn-light"
                                            disabled>
                                        {{ $label }}
                                    </button>
                                @endif

                            @endforeach

                        </div>

                    </div>

                </div>

            </div>

        </div>

    @endif

</div>

@endsection