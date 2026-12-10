{{--
    Form bersama untuk Berita.

    Dipakai oleh:
    - admin.berita.create (item = null)
    - admin.berita.edit   (item = model)

    expected $item:
    - null saat create
    - model Berita saat edit
--}}

<div class="row g-4">

    <div class="col-lg-8">

        <div class="card border-0 shadow-sm mb-4">

            <div class="card-body p-4">

                <div class="row g-3">

                    <div class="col-12">

                        <label class="form-label fw-semibold">
                            Judul Berita
                            <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="title"
                               class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title', $item->title ?? '') }}"
                               placeholder="Judul berita yang jelas dan menarik"
                               required>

                        @error('title')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    <div class="col-md-8">

                        <label class="form-label fw-semibold">
                            Slug
                        </label>

                        <input type="text"
                               name="slug"
                               class="form-control @error('slug') is-invalid @enderror"
                               value="{{ old('slug', $item->slug ?? '') }}"
                               placeholder="otomatis-dari-judul">

                        <div class="form-text">
                            Dikosongkan untuk dibuat otomatis.
                        </div>

                        @error('slug')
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
                               class="form-control"
                               value="{{ old('kategori', $item->kategori ?? '') }}"
                               placeholder="Prestasi">

                    </div>


                    <div class="col-12">

                        <label class="form-label fw-semibold">
                            Ringkasan
                        </label>

                        <textarea name="excerpt"
                                  rows="2"
                                  class="form-control @error('excerpt') is-invalid @enderror"
                                  placeholder="Ringkasan singkat, ditampilkan di daftar berita.">{{ old('excerpt', $item->excerpt ?? '') }}</textarea>

                        @error('excerpt')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    <div class="col-12">

                        <x-admin.quill
                            name="content"
                            label="Isi Berita"
                            placeholder="Tulis isi berita lengkap"
                            :value="$item->content ?? ''"
                        />

                    </div>

                </div>

            </div>

        </div>


        <div class="card border-0 shadow-sm">

            <div class="card-body p-4">

                <div class="row g-3 align-items-end">

                    <div class="col-md-4">

                        <label class="form-label fw-semibold">
                            Tanggal Publish
                        </label>

                        <input type="date"
                               name="published_at"
                               class="form-control"
                               value="{{ old('published_at', $item?->published_at?->format('Y-m-d')) }}">

                    </div>


                    <div class="col-md-4">

                        <label class="form-label fw-semibold">
                            Penulis
                        </label>

                        <input type="text"
                               name="penulis"
                               class="form-control"
                               value="{{ old('penulis', $item->penulis ?? '') }}">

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


                    <div class="col-md-6">

                        <div class="form-check form-switch">
                            <input type="checkbox"
                                   class="form-check-input"
                                   name="is_active"
                                   id="is_active"
                                   value="1"
                                   {{ old('is_active', $item->is_active ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold"
                                   for="is_active">
                                Tampilkan di Website
                            </label>
                        </div>

                    </div>


                    <div class="col-md-6">

                        <div class="form-check form-switch">
                            <input type="checkbox"
                                   class="form-check-input"
                                   name="is_featured"
                                   id="is_featured"
                                   value="1"
                                   {{ old('is_featured', $item->is_featured ?? false) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold"
                                   for="is_featured">
                                Jadikan Berita Unggulan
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
                    label="Gambar Berita"
                    :value="$item->image ?? null"
                    required
                    help="Gambar utama berita. JPG, PNG, atau WebP maksimal 4 MB." />


                <button type="submit"
                        class="btn btn-primary w-100">
                    <i class="bi bi-save me-1"></i>
                    {{ $item ? 'Perbarui Berita' : 'Simpan Berita' }}
                </button>

                <a href="{{ route('admin.berita.index') }}"
                   class="btn btn-light w-100 mt-2">
                    Batal
                </a>

            </div>

        </div>

    </div>

</div>