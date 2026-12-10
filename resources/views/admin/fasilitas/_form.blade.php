{{--
    Form bersama untuk Fasilitas.

    Isi utama:
    - Nama fasilitas
    - Foto fasilitas

    expected $fasilitas: null atau model Fasilitas
--}}

<div class="row g-4">

    <div class="col-lg-8">

        <div class="card border-0 shadow-sm mb-4">

            <div class="card-body p-4">

                <div class="mb-4">

                    <label class="form-label fw-semibold">
                        Nama Fasilitas
                        <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="nama"
                           class="form-control @error('nama') is-invalid @enderror"
                           value="{{ old('nama', $fasilitas->nama ?? '') }}"
                           placeholder="Contoh: Laboratorium Kitchen"
                           required>

                    @error('nama')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                <div class="mb-4">

                    <label class="form-label fw-semibold">
                        Deskripsi
                        <span class="text-muted">(opsional)</span>
                    </label>

                    <textarea name="deskripsi"
                              rows="4"
                              class="form-control @error('deskripsi') is-invalid @enderror"
                              placeholder="Penjelasan singkat fasilitas">{{ old('deskripsi', $fasilitas->deskripsi ?? '') }}</textarea>

                    @error('deskripsi')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                <div class="row g-3">

                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            Urutan Tampil
                        </label>

                        <input type="number"
                               name="sort_order"
                               class="form-control"
                               value="{{ old('sort_order', $fasilitas->sort_order ?? 0) }}"
                               min="0">

                        <div class="form-text">
                            Angka kecil tampil lebih dulu.
                        </div>

                    </div>

                    <div class="col-md-6 d-flex align-items-end">

                        <div class="form-check form-switch mb-2">
                            <input type="checkbox"
                                   class="form-check-input"
                                   name="is_active"
                                   id="is_active"
                                   value="1"
                                   {{ old('is_active', $fasilitas->is_active ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold"
                                   for="is_active">
                                Tampilkan di Website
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
                    name="image"
                    label="Foto Fasilitas"
                    :value="$fasilitas->image ?? null"
                    :required="!$fasilitas"
                    help="Format JPG, PNG, atau WebP. Maksimal 4 MB." />

                <button type="submit"
                        class="btn btn-primary w-100">
                    <i class="bi bi-save me-1"></i>
                    {{ $fasilitas ? 'Perbarui' : 'Simpan' }} Fasilitas
                </button>

                <a href="{{ route('admin.fasilitas.index') }}"
                   class="btn btn-light w-100 mt-2">
                    Batal
                </a>

            </div>

        </div>

    </div>

</div>