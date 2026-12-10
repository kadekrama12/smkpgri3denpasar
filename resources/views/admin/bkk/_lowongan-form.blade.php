{{--
    Form bersama untuk lowongan kerja BKK.

    expected $item: null atau model BkkLowongan
--}}

<div class="card border-0 shadow-sm">

    <div class="card-body p-4">

        <form action="{{ $item
                ? route('admin.bkk.lowongan.update', $item)
                : route('admin.bkk.lowongan.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            @if ($item)
                @method('PUT')
            @endif

            <div class="row g-3">

                <div class="col-md-6">

                    <label class="form-label fw-semibold">
                        Posisi
                        <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="posisi"
                           class="form-control @error('posisi') is-invalid @enderror"
                           value="{{ old('posisi', $item->posisi ?? '') }}"
                           placeholder="Contoh: Cook"
                           required>

                    @error('posisi')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <div class="col-md-6">

                    <label class="form-label fw-semibold">
                        Perusahaan
                        <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="perusahaan"
                           class="form-control @error('perusahaan') is-invalid @enderror"
                           value="{{ old('perusahaan', $item->perusahaan ?? '') }}"
                           placeholder="Contoh: Hotel Grand Bali"
                           required>

                    @error('perusahaan')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <div class="col-md-4">

                    <label class="form-label fw-semibold">
                        Tipe Kerja
                        <span class="text-danger">*</span>
                    </label>

                    <select name="tipe_kerja"
                            class="form-select @error('tipe_kerja') is-invalid @enderror"
                            required>

                        <option value="">-- Pilih --</option>

                        @foreach (config('humas.tipe_kerja', []) as $satu)
                            <option value="{{ $satu }}"
                                    @selected(old('tipe_kerja', $item->tipe_kerja ?? '') === $satu)>
                                {{ $satu }}
                            </option>
                        @endforeach

                    </select>

                    @error('tipe_kerja')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <div class="col-md-4">

                    <label class="form-label fw-semibold">
                        Jurusan
                    </label>

                    <select name="jurusan"
                            class="form-select @error('jurusan') is-invalid @enderror">

                        <option value="">-- Pilih --</option>

                        @foreach (config('humas.jurusan', []) as $satu)
                            <option value="{{ $satu }}"
                                    @selected(old('jurusan', $item->jurusan ?? '') === $satu)>
                                {{ $satu }}
                            </option>
                        @endforeach

                    </select>

                    @error('jurusan')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <div class="col-md-4">

                    <label class="form-label fw-semibold">
                        Batas Waktu
                    </label>

                    <input type="date"
                           name="batas_waktu"
                           class="form-control @error('batas_waktu') is-invalid @enderror"
                           value="{{ old('batas_waktu', $item?->batas_waktu ? $item->batas_waktu->format('Y-m-d') : '') }}">

                    @error('batas_waktu')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                    <div class="form-text">
                        Lowongan yang lewat tanggal ini otomatis
                        disembunyikan dari halaman publik.
                    </div>

                </div>


                <div class="col-12">

                    <label class="form-label fw-semibold">
                        Skill
                    </label>

                    <input type="text"
                           name="skills"
                           class="form-control @error('skills') is-invalid @enderror"
                           value="{{ old('skills', $item ? implode(', ', $item->daftar_skill) : '') }}"
                           placeholder="Contoh: HTML/CSS, JavaScript, Fresh Graduate">

                    @error('skills')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                    <div class="form-text">
                        Pisahkan dengan koma. Tiap skill jadi satu
                        tag di halaman publik.
                    </div>

                </div>


                <div class="col-12">

                    <label class="form-label fw-semibold">
                        Deskripsi
                    </label>

                    <textarea name="deskripsi"
                              rows="5"
                              class="form-control @error('deskripsi') is-invalid @enderror"
                              placeholder="Penjelasan lowongan, kualifikasi, dan Benefit.">{{ old('deskripsi', $item->deskripsi ?? '') }}</textarea>

                    @error('deskripsi')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <div class="col-md-8">

                    <label class="form-label fw-semibold">
                        Tautan Detail
                    </label>

                    <input type="url"
                           name="link_detail"
                           class="form-control @error('link_detail') is-invalid @enderror"
                           value="{{ old('link_detail', $item->link_detail ?? '') }}"
                           placeholder="https://...">

                    @error('link_detail')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                    <div class="form-text">
                        Kalau dikosongkan, tombol "Detail Lowongan"
                        membuka halaman detail internal.
                    </div>

                </div>


                <div class="col-md-4">

                    <x-admin.image-upload
                        name="logo_perusahaan"
                        label="Logo Perusahaan"
                        :value="$item->logo_perusahaan ?? null"
                        help="Format jpg, png, webp, atau svg. Maksimal 2 MB." />

                </div>


                <div class="col-12">

                    <div class="form-check form-switch">
                        <input type="checkbox"
                               class="form-check-input"
                               name="is_active"
                               id="is_active"
                               value="1"
                               {{ old('is_active', $item->is_active ?? true) ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold"
                               for="is_active">
                            Tampilkan di halaman publik
                        </label>
                    </div>

                </div>

            </div>


            <button type="submit"
                    class="btn btn-primary mt-3">
                <i class="bi bi-save me-1"></i>
                {{ $item ? 'Perbarui Lowongan' : 'Simpan Lowongan' }}
            </button>

            <a href="{{ route('admin.bkk.lowongan.index') }}"
               class="btn btn-light mt-3">
                Batal
            </a>

        </form>

    </div>

</div>
