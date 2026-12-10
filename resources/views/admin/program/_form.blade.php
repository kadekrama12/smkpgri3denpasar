{{--
    Form bersama untuk Program Keahlian.

    expected $item: null atau model ProgramKeahlian

    Kompetensi, fasilitas, dan karier diisi
    sebagai textarea satu baris per poin.
    Controller mengubahnya menjadi array.
--}}

<div class="row g-4">

    <div class="col-lg-8">

        <div class="card border-0 shadow-sm mb-4">

            <div class="card-body p-4">

                <h6 class="fw-bold mb-3">
                    Informasi Dasar
                </h6>

                <div class="row g-3">

                    <div class="col-md-8">

                        <label class="form-label fw-semibold">
                            Nama Program
                            <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="title"
                               class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title', $item->title ?? '') }}"
                               placeholder="Contoh: Perhotelan"
                               required>

                        @error('title')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    <div class="col-md-4">

                        <label class="form-label fw-semibold">
                            Slug (URL)
                            <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="slug"
                               class="form-control @error('slug') is-invalid @enderror"
                               value="{{ old('slug', $item->slug ?? '') }}"
                               placeholder="perhotelan"
                               required>

                        @error('slug')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    <div class="col-md-4">

                        <label class="form-label fw-semibold">
                            Ikon Bootstrap
                        </label>

                        <input type="text"
                               name="icon"
                               class="form-control"
                               value="{{ old('icon', $item->icon ?? 'bi-building') }}"
                               placeholder="bi-building">

                    </div>


                    <div class="col-md-4">

                        <label class="form-label fw-semibold">
                            Urutan Tampil
                        </label>

                        <input type="number"
                               name="sort_order"
                               class="form-control"
                               value="{{ old('sort_order', $item->sort_order ?? 0) }}"
                               min="0">

                    </div>


                    <div class="col-md-4 d-flex align-items-end">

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


                    <div class="col-12">

                        <label class="form-label fw-semibold">
                            Tagline
                        </label>

                        <input type="text"
                               name="tagline"
                               class="form-control"
                               value="{{ old('tagline', $item->tagline ?? '') }}">

                    </div>


                    <div class="col-12">

                        <label class="form-label fw-semibold">
                            Deskripsi Singkat
                        </label>

                        <textarea name="description"
                                  rows="3"
                                  class="form-control">{{ old('description', $item->description ?? '') }}</textarea>

                    </div>


                    <div class="col-12">

                        <label class="form-label fw-semibold">
                            Gambaran Lengkap
                        </label>

                        <textarea name="overview"
                                  rows="5"
                                  class="form-control">{{ old('overview', $item->overview ?? '') }}</textarea>

                        <div class="form-text">
                            Ditampilkan pada halaman detail program.
                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- KOMPETENSI --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-body p-4">

                <label class="form-label fw-semibold">
                    Kompetensi
                </label>

                <textarea name="kompetensi_list"
                          rows="5"
                          class="form-control"
                          placeholder="Front office&#10;Housekeeping&#10;F&B Service">{{ old('kompetensi_list', implode("\n", $item->kompetensi ?? [])) }}</textarea>

                <div class="form-text">
                    Satu poin per baris.
                </div>

            </div>

        </div>


        {{-- FASILITAS --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-body p-4">

                <label class="form-label fw-semibold">
                    Fasilitas
                </label>

                <textarea name="fasilitas_list"
                          rows="4"
                          class="form-control"
                          placeholder="Laboratorium hotel&#10;Dapur ULONG">{{ old('fasilitas_list', implode("\n", $item->fasilitas ?? [])) }}</textarea>

                <div class="form-text">
                    Satu poin per baris.
                </div>

            </div>

        </div>


        {{-- KARIER --}}
        <div class="card border-0 shadow-sm">

            <div class="card-body p-4">

                <label class="form-label fw-semibold">
                    Peluang Karier
                </label>

                <textarea name="karier_list"
                          rows="4"
                          class="form-control"
                          placeholder="Hotel&#10;Restoran&#10;Tourism">{{ old('karier_list', implode("\n", $item->karier ?? [])) }}</textarea>

                <div class="form-text">
                    Satu poin per baris.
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
                    label="Foto Utama"
                    :value="$item->image ?? null"
                    help="Dipakai sebagai thumbnail di kartu program." />


{{--
    Foto tambahan digabung dengan foto utama
    menjadi slider di halaman detail.
--}}
<div class="mb-4">

    <label class="form-label fw-semibold">
        Foto Tambahan (Slider)
    </label>

    @if (! empty($item?->images))
        <div class="mb-2">
            @foreach ($item->images as $img)
                <img src="{{ asset('storage/' . $img) }}"
                     alt=""
                     class="rounded-3 me-2 mb-2"
                     style="width: 72px; height: 56px;
                            object-fit: cover;">
            @endforeach
        </div>
        <div class="form-text mb-2">
            Foto lama tetap dipertahankan
            kecuali ada file baru diunggah.
        </div>
    @endif

    <input type="file"
           name="images[]"
           class="form-control @error('images') is-invalid @enderror"
           accept="image/jpeg,image/png,image/webp"
           multiple>

    @error('images')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

    <div class="form-text">
        Bisa pilih beberapa file sekaligus.
        Maksimal 10 foto, 4 MB per file.
    </div>

</div>


                <x-admin.image-upload
                    name="hero_image"
                    label="Gambar Hero"
                    :value="$item->hero_image ?? null"
                    help="Gambar besar untuk bagian atas halaman program." />


                <button type="submit"
                        class="btn btn-primary w-100">
                    <i class="bi bi-save me-1"></i>
                    {{ $item ? 'Perbarui Program' : 'Simpan Program' }}
                </button>

                <a href="{{ route('admin.program.index') }}"
                   class="btn btn-light w-100 mt-2">
                    Batal
                </a>

            </div>

        </div>

    </div>

</div>