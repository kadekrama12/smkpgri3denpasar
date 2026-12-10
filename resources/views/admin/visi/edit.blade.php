@extends('layouts.admin')

@section('title', 'Edit Visi & Misi')

@section('content')

<div class="container-fluid">

    <x-admin.page-header
        title="Edit Visi & Misi"
        subtitle="Perbarui arah dan tujuan sekolah."
        :back="route('admin.visi.index')"
        back-label="Kembali" />


    <x-admin.alert />


    <form action="{{ route('admin.visi.update') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')


        <div class="row g-4">

            <div class="col-lg-8">

                <div class="card border-0 shadow-sm mb-4">

                    <div class="card-body p-4">

                        <div class="row g-3">

                            <div class="col-md-8">

                                <label class="form-label fw-semibold">
                                    Judul
                                    <span class="text-danger">*</span>
                                </label>

                                <input type="text"
                                       name="title"
                                       class="form-control @error('title') is-invalid @enderror"
                                       value="{{ old('title', $visiMisi->title ?? 'Visi & Misi') }}"
                                       required>

                                @error('title')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            <div class="col-md-4 d-flex align-items-end">

                                <div class="form-check form-switch mb-2">
                                    <input type="checkbox"
                                           class="form-check-input"
                                           name="is_active"
                                           id="is_active"
                                           value="1"
                                           {{ old('is_active', $visiMisi->is_active ?? true) ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold"
                                           for="is_active">
                                        Tampilkan
                                    </label>
                                </div>

                            </div>


                            <div class="col-12">

                                <label class="form-label fw-semibold">
                                    Subtitle
                                </label>

                                <input type="text"
                                       name="subtitle"
                                       class="form-control"
                                       value="{{ old('subtitle', $visiMisi->subtitle ?? '') }}">

                            </div>

                        </div>

                    </div>

                </div>


                {{-- VISI --}}
                <div class="card border-0 shadow-sm mb-4">

                    <div class="card-body p-4">

                        <span class="badge bg-primary mb-3">
                            VISI
                        </span>

                        <label class="form-label fw-semibold">
                            Isi Visi
                        </label>

                        <textarea name="visi"
                                  rows="6"
                                  class="form-control @error('visi') is-invalid @enderror"
                                  placeholder="Tuliskan visi sekolah dalam satu kalimat yang tegas.">{{ old('visi', $visiMisi->visi ?? '') }}</textarea>

                        @error('visi')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                </div>


                {{-- MISI --}}
                <div class="card border-0 shadow-sm">

                    <div class="card-body p-4">

                        <span class="badge bg-success mb-3">
                            MISI
                        </span>

                        <label class="form-label fw-semibold">
                            Isi Misi
                        </label>

                        <textarea name="misi"
                                  rows="8"
                                  class="form-control @error('misi') is-invalid @enderror"
                                  placeholder="Tuliskan misi sekolah, satu baris per poin.">{{ old('misi', $visiMisi->misi ?? '') }}</textarea>

                        @error('misi')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                        <div class="form-text">
                            Boleh memakai HTML sederhana seperti
                            <code>&lt;p&gt;</code> dan
                            <code>&lt;ul&gt;</code>.
                        </div>

                    </div>

                </div>

            </div>


            <div class="col-lg-4">

                <div class="card border-0 shadow-sm"
                     style="position: sticky; top: 100px;">

                    <div class="card-body p-4">

                        <x-admin.image-upload
                            name="image"
                            label="Gambar Visi & Misi"
                            :value="$visiMisi->image ?? null" />


                        <button type="submit"
                                class="btn btn-primary w-100">
                            <i class="bi bi-save me-1"></i>
                            Simpan
                        </button>

                        <a href="{{ route('admin.visi.index') }}"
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