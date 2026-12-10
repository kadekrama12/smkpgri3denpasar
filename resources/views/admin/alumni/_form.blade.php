{{--
    Form bersama untuk Alumni.

    expected $item: null atau model Alumni
--}}

<div class="row g-4">

    <div class="col-lg-8">

        <div class="card border-0 shadow-sm mb-4">

            <div class="card-body p-4">

                <div class="row g-3">

                    <div class="col-md-8">

                        <label class="form-label fw-semibold">
                            Nama Lengkap
                            <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="nama"
                               class="form-control @error('nama') is-invalid @enderror"
                               value="{{ old('nama', $item->nama ?? '') }}"
                               required>

                        @error('nama')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    <div class="col-md-4">

                        <label class="form-label fw-semibold">
                            NIS
                        </label>

                        <input type="text"
                               name="nis"
                               class="form-control"
                               value="{{ old('nis', $item->nis ?? '') }}">

                    </div>


                    <div class="col-md-8">

                        <label class="form-label fw-semibold">
                            Program Keahlian
                        </label>

                        <input type="text"
                               name="program"
                               class="form-control"
                               value="{{ old('program', $item->program ?? '') }}"
                               placeholder="Contoh: Perhotelan">

                    </div>


                    <div class="col-md-4">

                        <label class="form-label fw-semibold">
                            Tahun Lulus
                        </label>

                        <input type="text"
                               name="tahun_lulus"
                               class="form-control"
                               value="{{ old('tahun_lulus', $item->tahun_lulus ?? '') }}"
                               placeholder="2024">

                    </div>


                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            Jabatan Saat Ini
                        </label>

                        <input type="text"
                               name="jabatan"
                               class="form-control"
                               value="{{ old('jabatan', $item->jabatan ?? '') }}"
                               placeholder="Contoh: Front Office">

                    </div>


                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            Perusahaan
                        </label>

                        <input type="text"
                               name="perusahaan"
                               class="form-control"
                               value="{{ old('perusahaan', $item->perusahaan ?? '') }}">

                    </div>


                    <div class="col-12">

                        <label class="form-label fw-semibold">
                            Testimoni
                        </label>

                        <textarea name="testimoni"
                                  rows="4"
                                  class="form-control @error('testimoni') is-invalid @enderror"
                                  placeholder="Testimoni singkat dari alumni">{{ old('testimoni', $item->testimoni ?? '') }}</textarea>

                        @error('testimoni')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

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
                    name="foto"
                    label="Foto Alumni"
                    :value="$item->foto ?? null" />


                <button type="submit"
                        class="btn btn-primary w-100">
                    <i class="bi bi-save me-1"></i>
                    {{ $item ? 'Perbarui Alumni' : 'Simpan Alumni' }}
                </button>

                <a href="{{ route('admin.alumni.index') }}"
                   class="btn btn-light w-100 mt-2">
                    Batal
                </a>

            </div>

        </div>

    </div>

</div>