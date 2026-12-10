{{--
    Form bersama untuk Partnership (mitra).

    expected $item: null atau model Partnership
    expected $opsiKategori: array saran kategori
--}}

<div class="row g-4">

    <div class="col-lg-8">

        <div class="card border-0 shadow-sm">

            <div class="card-body p-4">

                <div class="row g-3">

                    <div class="col-md-8">

                        <label class="form-label fw-semibold">
                            Nama Mitra
                            <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $item->name ?? '') }}"
                               placeholder="Contoh: Hotel Grand Bali"
                               required>

                        @error('name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    <div class="col-md-4">

                        <label class="form-label fw-semibold">
                            Kategori
                        </label>

                        <input type="text"
                               name="kategori"
                               class="form-control @error('kategori') is-invalid @enderror"
                               value="{{ old('kategori', $item->kategori ?? '') }}"
                               list="opsiKategoriMitra"
                               placeholder="Hotel">

                        <datalist id="opsiKategoriMitra">
                            @foreach ($opsiKategori as $satu)
                                <option value="{{ $satu }}"></option>
                            @endforeach
                        </datalist>

                        @error('kategori')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    <div class="col-12">

                        <label class="form-label fw-semibold">
                            Deskripsi Singkat
                        </label>

                        <textarea name="deskripsi"
                                  rows="3"
                                  class="form-control @error('deskripsi') is-invalid @enderror"
                                  placeholder="Contoh: Mitra industry tempat siswa praktik kerja.">{{ old('deskripsi', $item->deskripsi ?? '') }}</textarea>

                        @error('deskripsi')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    <div class="col-12">

                        <label class="form-label fw-semibold">
                            Website Mitra
                        </label>

                        <input type="url"
                               name="url"
                               class="form-control @error('url') is-invalid @enderror"
                               value="{{ old('url', $item->url ?? '') }}"
                               placeholder="https://...">

                        @error('url')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                        <div class="form-text">
                            Tautan dibuka di tab baru.
                        </div>

                    </div>


                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            Urutan Tampil
                        </label>

                        <input type="number"
                               name="sort_order"
                               class="form-control"
                               value="{{ old('sort_order', $item->sort_order ?? 0) }}"
                               min="0">

                    </div>


                    <div class="col-md-6 d-flex align-items-end">

                        <div class="form-check form-switch mb-2">
                            <input type="checkbox"
                                   class="form-check-input"
                                   name="is_active"
                                   id="is_active"
                                   value="1"
                                   {{ old('is_active', $item->is_active ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold"
                                   for="is_active">
                                Tampilkan
                            </label>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <div class="col-lg-4">

        <div class="card border-0 shadow-sm"
             style="position: sticky; top: 100px;">

            <div class="card-body p-4">

                <x-admin.image-upload
                    name="logo"
                    label="Logo Mitra"
                    :value="$item->logo ?? null"
                    required
                    help="Format jpg, png, webp, atau svg. Maksimal 2 MB." />


                <button type="submit"
                        class="btn btn-primary w-100">
                    <i class="bi bi-save me-1"></i>
                    {{ $item ? 'Perbarui Mitra' : 'Simpan Mitra' }}
                </button>

                <a href="{{ route('admin.partnership.index') }}"
                   class="btn btn-light w-100 mt-2">
                    Batal
                </a>

            </div>

        </div>

    </div>

</div>
