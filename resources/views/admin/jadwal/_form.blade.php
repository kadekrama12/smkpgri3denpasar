{{--
    Form bersama untuk Jadwal Pelajaran.

    expected $item: null atau model JadwalPelajaran
    expected $kategori: array konfigurasi kategori
--}}

<div class="row g-4">

    <div class="col-lg-8">

        <div class="card border-0 shadow-sm">

            <div class="card-body p-4">

                <div class="row g-3">

                    <div class="col-12">

                        <label class="form-label fw-semibold">
                            Judul
                            <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="judul"
                               class="form-control @error('judul') is-invalid @enderror"
                               value="{{ old('judul', $item->judul ?? '') }}"
                               placeholder="Contoh: Jadwal Kelas X Semester 1"
                               required>

                        @error('judul')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            Kategori
                            <span class="text-danger">*</span>
                        </label>

                        <select name="kategori"
                                class="form-select @error('kategori') is-invalid @enderror"
                                required>

                            <option value="">-- Pilih --</option>

                            @foreach ($kategori as $value => $data)

                                <option value="{{ $value }}"
                                        @selected(
                                            old(
                                                'kategori',
                                                $item->kategori ?? ''
                                            ) === $value
                                        )>
                                    {{ $data['label'] }}
                                </option>

                            @endforeach

                        </select>

                        @error('kategori')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    <div class="col-md-3">

                        <label class="form-label fw-semibold">
                            Tahun Ajaran
                            <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="tahun_ajaran"
                               class="form-control @error('tahun_ajaran') is-invalid @enderror"
                               value="{{ old('tahun_ajaran', $item->tahun_ajaran ?? '') }}"
                               placeholder="2026/2027"
                               required>

                        @error('tahun_ajaran')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    <div class="col-md-3">

                        <label class="form-label fw-semibold">
                            Semester
                        </label>

                        <select name="semester"
                                class="form-select @error('semester') is-invalid @enderror">

                            <option value="">-- Tanpa semester --</option>

                            @php
                                $opsiSemester = [
                                    'Ganjil',
                                    'Genap',
                                    'Semester 1',
                                    'Semester 2',
                                    'Semester 3',
                                    'Semester 4',
                                ];
                            @endphp

                            @foreach ($opsiSemester as $semester)

                                <option value="{{ $semester }}"
                                        @selected(
                                            old(
                                                'semester',
                                                $item->semester ?? ''
                                            ) === $semester
                                        )>
                                    {{ $semester }}
                                </option>

                            @endforeach

                        </select>

                        @error('semester')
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

                <x-admin.pdf-upload
                    name="file"
                    label="File PDF Jadwal"
                    :required="! $item"
                    :value="$item?->file_path"
                    :filename="$item?->file_path ? basename($item->file_path) : null"
                    :size="$item?->ukuran"
                    :max-kb="config('jadwal.max_kb', 5120)" />


                <div class="form-check form-switch mb-3">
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


                <button type="submit"
                        class="btn btn-primary w-100">
                    <i class="bi bi-save me-1"></i>
                    {{ $item ? 'Perbarui Jadwal' : 'Simpan Jadwal' }}
                </button>

                <a href="{{ route('admin.jadwal.index') }}"
                   class="btn btn-light w-100 mt-2">
                    Batal
                </a>

            </div>

        </div>

    </div>

</div>
