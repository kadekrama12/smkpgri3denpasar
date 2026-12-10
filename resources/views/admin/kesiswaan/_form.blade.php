{{--
    Form bersama untuk Kegiatan Kesiswaan.

    expected $kesiswaan: null atau model Kesiswaan
    expected $kategoriTerpilih: kategori default
--}}

<div class="row g-4">

    <div class="col-lg-8">

        <div class="card border-0 shadow-sm mb-4">

            <div class="card-body p-4">

                {{-- KATEGORI --}}

                <div class="mb-4">

                    <label class="form-label fw-semibold">
                        Kategori
                        <span class="text-danger">*</span>
                    </label>

                    <div class="row g-2">

                        @foreach (\App\Models\Kesiswaan::KATEGORI as $key => $label)

                            <div class="col-md-4">

                                <input type="radio"
                                       class="btn-check"
                                       name="kategori"
                                       id="kategori-{{ $key }}"
                                       value="{{ $key }}"
                                       {{ old('kategori', $kesiswaan->kategori ?? $kategoriTerpilih) === $key ? 'checked' : '' }}>

                                <label class="btn btn-outline-primary w-100
                                              text-start d-flex align-items-center gap-2"
                                       for="kategori-{{ $key }}">

                                    <i class="bi bi-{{ $key === 'ekstrakurikuler' ? 'trophy' : ($key === 'tataterib_siswa' ? 'shield-check' : 'megaphone') }}"></i>

                                    {{ $label }}

                                </label>

                            </div>

                        @endforeach

                    </div>

                    @error('kategori')
                        <div class="invalid-feedback d-block">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                {{-- NAMA --}}

                <div class="mb-4">

                    <label class="form-label fw-semibold"
                           id="label-nama">
                        Nama Kegiatan
                        <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="nama"
                           class="form-control @error('nama') is-invalid @enderror"
                           value="{{ old('nama', $kesiswaan->nama ?? '') }}"
                           placeholder="Contoh: Pencak Silat"
                           required>

                    @error('nama')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                {{-- JABATAN & TINGKAT (KHUSUS OSIS) --}}

                <div class="mb-4"
                     id="blok-osis"
                     style="display: none;">

                    <div class="alert alert-info d-flex align-items-start gap-2 py-2 px-3 mb-3"
                         style="font-size: 13px;">

                        <i class="bi bi-diagram-3 mt-1"></i>

                        <div>
                            Kategori <strong>OSIS</strong> memakai
                            struktur organisasi. Isi <strong>Jabatan</strong>,
                            <strong>Nama Lengkap</strong>, dan
                            <strong>Tingkat</strong> untuk menentukan
                            posisi dalam hierarki.
                        </div>

                    </div>

                    <div class="row g-3">

                        <div class="col-md-7">

                            <label class="form-label fw-semibold">
                                Jabatan
                            </label>

                            <input type="text"
                                   name="jabatan"
                                   class="form-control @error('jabatan') is-invalid @enderror"
                                   value="{{ old('jabatan', $kesiswaan->jabatan ?? '') }}"
                                   placeholder="Contoh: Ketua OSIS">

                            @error('jabatan')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        <div class="col-md-5">

                            <label class="form-label fw-semibold">
                                Tingkat
                            </label>

                            <select name="tingkat"
                                    class="form-select">
                                @foreach (\App\Models\Kesiswaan::TINGKAT as $nilai => $labelTingkat)
                                    <option value="{{ $nilai }}"
                                        {{ (int) old('tingkat', $kesiswaan->tingkat ?? 1) === (int) $nilai ? 'selected' : '' }}>
                                        {{ $nilai }}. {{ $labelTingkat }}
                                    </option>
                                @endforeach
                            </select>

                            <div class="form-text">
                                Level 1 paling atas.
                            </div>

                        </div>

                    </div>

                </div>


                {{-- DESKRIPSI --}}

                <div class="mb-4">

                    <label class="form-label fw-semibold">
                        Deskripsi
                        <span class="text-muted">(opsional)</span>
                    </label>

                    <textarea name="deskripsi"
                              rows="4"
                              class="form-control @error('deskripsi') is-invalid @enderror"
                              placeholder="Penjelasan singkat kegiatan">{{ old('deskripsi', $kesiswaan->deskripsi ?? '') }}</textarea>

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
                               value="{{ old('sort_order', $kesiswaan->sort_order ?? 0) }}"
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
                                   {{ old('is_active', $kesiswaan->is_active ?? true) ? 'checked' : '' }}>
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
                    label="Foto Kegiatan"
                    :value="$kesiswaan->image ?? null"
                    :required="!$kesiswaan"
                    help="Format JPG, PNG, atau WebP. Maksimal 4 MB." />

                <button type="submit"
                        class="btn btn-primary w-100">
                    <i class="bi bi-save me-1"></i>
                    {{ $kesiswaan ? 'Perbarui' : 'Simpan' }} Kegiatan
                </button>

                <a href="{{ route('admin.kesiswaan.index') }}"
                   class="btn btn-light w-100 mt-2">
                    Batal
                </a>

            </div>

        </div>

    </div>

</div>