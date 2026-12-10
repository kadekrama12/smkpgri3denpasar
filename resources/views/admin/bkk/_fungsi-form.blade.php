{{--
    Form bersama untuk tujuan & fungsi BKK.

    expected $item: null atau model BkkFungsi
--}}

<div class="card border-0 shadow-sm">

    <div class="card-body p-4">

        <form action="{{ $item
                ? route('admin.bkk.fungsi.update', $item)
                : route('admin.bkk.fungsi.store') }}"
              method="POST">

            @csrf

            @if ($item)
                @method('PUT')
            @endif

            <div class="row g-3">

                <div class="col-md-4">

                    <label class="form-label fw-semibold">
                        Urutan
                    </label>

                    <input type="number"
                           name="urutan"
                           class="form-control @error('urutan') is-invalid @enderror"
                           value="{{ old('urutan', $item->urutan ?? 0) }}"
                           min="0">

                    @error('urutan')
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
                           name="judul"
                           class="form-control @error('judul') is-invalid @enderror"
                           value="{{ old('judul', $item->judul ?? '') }}"
                           placeholder="Contoh: Penyaluran"
                           required>

                    @error('judul')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <div class="col-12">

                    <label class="form-label fw-semibold">
                        Deskripsi
                        <span class="text-danger">*</span>
                    </label>

                    <textarea name="deskripsi"
                              rows="4"
                              class="form-control @error('deskripsi') is-invalid @enderror"
                              placeholder="Penjelasan singkat fungsi ini.">{{ old('deskripsi', $item->deskripsi ?? '') }}</textarea>

                    @error('deskripsi')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <div class="col-12">

                    <label class="form-label fw-semibold">
                        Ikon
                    </label>

                    <select name="ikon"
                            class="form-select @error('ikon') is-invalid @enderror">

                        <option value="">
                            Ikon bawaan
                        </option>

                        @foreach (config('humas.ikon_fungsi', []) as $value => $label)
                            <option value="{{ $value }}"
                                    @selected(old('ikon', $item->ikon ?? '') === $value)>
                                {{ $label }}
                            </option>
                        @endforeach

                    </select>

                    @error('ikon')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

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
                {{ $item ? 'Perbarui Fungsi' : 'Simpan Fungsi' }}
            </button>

            <a href="{{ route('admin.bkk.fungsi.index') }}"
               class="btn btn-light mt-3">
                Batal
            </a>

        </form>

    </div>

</div>
