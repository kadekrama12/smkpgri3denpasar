@extends('layouts.admin')

@section('title', 'Edit Pengaturan')

@section('content')

<div class="container-fluid">

    <x-admin.page-header
        title="Edit Pengaturan"
        subtitle="Konfigurasi informasi umum website."
        :back="route('admin.pengaturan.index')"
        back-label="Kembali" />


    <x-admin.alert />


    <form action="{{ route('admin.pengaturan.update') }}"
          method="POST">

        @csrf
        @method('PUT')


        <div class="row g-4">

            <div class="col-lg-8">

                {{-- IDENTITAS --}}
                <div class="card border-0 shadow-sm mb-4">

                    <div class="card-body p-4">

                        <h6 class="fw-bold mb-3">
                            <i class="bi bi-globe me-2 text-primary"></i>
                            Identitas Situs
                        </h6>

                        <div class="row g-3">

                            <div class="col-12">

                                <label class="form-label fw-semibold">
                                    Nama Situs
                                    <span class="text-danger">*</span>
                                </label>

                                <input type="text"
                                       name="site_name"
                                       class="form-control @error('site_name') is-invalid @enderror"
                                       value="{{ old('site_name', $settings->site_name ?? 'SMK PGRI 3 DENPASAR') }}"
                                       required>

                                @error('site_name')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            <div class="col-12">

                                <label class="form-label fw-semibold">
                                    Meta Title
                                </label>

                                <input type="text"
                                       name="meta_title"
                                       class="form-control"
                                       value="{{ old('meta_title', $settings->meta_title ?? '') }}"
                                       placeholder="Judul halaman di hasil pencarian">

                            </div>


                            <div class="col-12">

                                <label class="form-label fw-semibold">
                                    Meta Description
                                </label>

                                <textarea name="meta_description"
                                          rows="2"
                                          class="form-control @error('meta_description') is-invalid @enderror">{{ old('meta_description', $settings->meta_description ?? '') }}</textarea>

                                @error('meta_description')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                        </div>

                    </div>

                </div>


                {{-- KONTAK --}}
                <div class="card border-0 shadow-sm mb-4">

                    <div class="card-body p-4">

                        <h6 class="fw-bold mb-3">
                            <i class="bi bi-telephone me-2 text-success"></i>
                            Kontak
                        </h6>

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Telepon
                                </label>
                                <input type="text"
                                       name="telepon"
                                       class="form-control"
                                       value="{{ old('telepon', $settings->telepon ?? '') }}">
                            </div>


                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    WhatsApp
                                </label>
                                <input type="text"
                                       name="whatsapp"
                                       class="form-control"
                                       value="{{ old('whatsapp', $settings->whatsapp ?? '') }}">
                            </div>


                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Email
                                </label>
                                <input type="email"
                                       name="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email', $settings->email ?? '') }}">
                                @error('email')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>


                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Google Maps
                                </label>
                                <input type="url"
                                       name="maps_url"
                                       class="form-control @error('maps_url') is-invalid @enderror"
                                       value="{{ old('maps_url', $settings->maps_url ?? '') }}">
                                @error('maps_url')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>


                            <div class="col-12">
                                <label class="form-label fw-semibold">
                                    Alamat
                                </label>
                                <textarea name="alamat"
                                          rows="2"
                                          class="form-control">{{ old('alamat', $settings->alamat ?? '') }}</textarea>
                            </div>

                        </div>

                    </div>

                </div>


                {{-- SOSMED --}}
                <div class="card border-0 shadow-sm">

                    <div class="card-body p-4">

                        <h6 class="fw-bold mb-3">
                            <i class="bi bi-share me-2 text-info"></i>
                            Media Sosial
                        </h6>

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Facebook
                                </label>
                                <input type="url"
                                       name="facebook"
                                       class="form-control @error('facebook') is-invalid @enderror"
                                       value="{{ old('facebook', $settings->facebook ?? '') }}"
                                       placeholder="https://facebook.com/...">
                                @error('facebook')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>


                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Instagram
                                </label>
                                <input type="url"
                                       name="instagram"
                                       class="form-control @error('instagram') is-invalid @enderror"
                                       value="{{ old('instagram', $settings->instagram ?? '') }}"
                                       placeholder="https://instagram.com/...">
                                @error('instagram')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>


                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    YouTube
                                </label>
                                <input type="url"
                                       name="youtube"
                                       class="form-control @error('youtube') is-invalid @enderror"
                                       value="{{ old('youtube', $settings->youtube ?? '') }}"
                                       placeholder="https://youtube.com/...">
                                @error('youtube')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>


                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    TikTok
                                </label>
                                <input type="url"
                                       name="tiktok"
                                       class="form-control @error('tiktok') is-invalid @enderror"
                                       value="{{ old('tiktok', $settings->tiktok ?? '') }}"
                                       placeholder="https://tiktok.com/@...">
                                @error('tiktok')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                        </div>

                    </div>

                </div>

            </div>


            <div class="col-lg-4">

                <div class="card border-0 shadow-sm"
                     style="position: sticky; top: 100px;">

                    <div class="card-body p-4">

                        <div class="form-check form-switch mb-4">
                            <input type="checkbox"
                                   class="form-check-input"
                                   name="is_active"
                                   id="is_active"
                                   value="1"
                                   {{ old('is_active', $settings->is_active ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold"
                                   for="is_active">
                                Aktifkan Pengaturan
                            </label>
                        </div>


                        <button type="submit"
                                class="btn btn-primary w-100">
                            <i class="bi bi-save me-1"></i>
                            Simpan Pengaturan
                        </button>

                        <a href="{{ route('admin.pengaturan.index') }}"
                           class="btn btn-light w-100 mt-2">
                            Batal
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </form>

</div>

@endsection