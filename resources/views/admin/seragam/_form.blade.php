{{--
    Form bersama untuk Seragam.

    expected $item: null atau model Seragam
--}}

<div class="row g-4">

    <div class="col-lg-8">

        <div class="card border-0 shadow-sm">

            <div class="card-body p-4">

                <div class="row g-3">

                    <div class="col-md-4">

                        <label class="form-label fw-semibold">
                            Hari
                            <span class="text-danger">*</span>
                        </label>

                        <select name="day"
                                class="form-select @error('day') is-invalid @enderror"
                                required>

                            {{--
                            Opsi Hari harus sama persis
                            dengan slider halaman depan.
                        --}}

                        @php
                            $opsiHari = [
                                'SENIN-SELASA',
                                'RABU',
                                'KAMIS',
                                'JUMAT-SABTU',
                                'OLAHRAGA',
                                'PRAKTEK PERHOTELAN',
                                'PRAKTEK KITCHEN',
                                'PRAKTEK F&B SERVICE',
                            ];
                        @endphp

                            <option value="">-- Pilih --</option>

                            @foreach ($opsiHari as $hari)

                                <option value="{{ $hari }}"
                                    @selected(
                                        old('day', $item->day ?? '') === $hari
                                    )>
                                    {{ $hari }}
                                </option>

                            @endforeach

                        </select>

                        @error('day')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    <div class="col-md-8">

                        <label class="form-label fw-semibold">
                            Judul
                            <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="title"
                               class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title', $item->title ?? '') }}"
                               placeholder="Contoh: Seragam Senin"
                               required>

                        @error('title')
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
                    name="image"
                    label="Foto Seragam"
                    :value="$item->image ?? null"
                    required />


                <div class="mt-3">

                    <label class="form-label fw-semibold">
                        Posisi Fokus Foto
                    </label>

                    <select name="object_position"
                            class="form-select @error('object_position') is-invalid @enderror">

                        @php
                            $posisiOpsi = [
                                'center center' => 'Tengah (direkomendasikan)',
                                'center top' => 'Tengah atas',
                                'center 25%' => 'Tengah 25%',
                                'center bottom' => 'Tengah bawah',
                                'left center' => 'Kiri tengah',
                                'right center' => 'Kanan tengah',
                            ];
                        @endphp

                        @foreach ($posisiOpsi as $value => $label)

                            <option value="{{ $value }}"
                                @selected(
                                    old(
                                        'object_position',
                                        $item->object_position ?? 'center center'
                                    ) === $value
                                )>
                                {{ $label }}
                            </option>

                        @endforeach

                    </select>

                    @error('object_position')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                    <div class="form-text">
                        Menentukan bagian foto yang tetap
                        terlihat saat foto dipotong di card.
                        Pilih <strong>Tengah atas</strong> untuk
                        foto yang fokusnya di wajah.
                    </div>

                </div>


                <button type="submit"
                        class="btn btn-primary w-100">
                    <i class="bi bi-save me-1"></i>
                    {{ $item ? 'Perbarui Seragam' : 'Simpan Seragam' }}
                </button>

                <a href="{{ route('admin.seragam.index') }}"
                   class="btn btn-light w-100 mt-2">
                    Batal
                </a>

            </div>

        </div>

    </div>

</div>