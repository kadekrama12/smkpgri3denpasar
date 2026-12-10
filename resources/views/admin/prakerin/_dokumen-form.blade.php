{{--
    Form bersama untuk dokumen prakerin.

    expected $item: null atau model PrakerinDokumen
--}}

<div class="card border-0 shadow-sm">

    <div class="card-body p-4">

        <form action="{{ $item
                ? route('admin.prakerin.dokumen.update', $item)
                : route('admin.prakerin.dokumen.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            @if ($item)
                @method('PUT')
            @endif

            <div class="row g-3">

                <div class="col-md-8">

                    <label class="form-label fw-semibold">
                        Judul Dokumen
                        <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="judul"
                           class="form-control @error('judul') is-invalid @enderror"
                           value="{{ old('judul', $item->judul ?? '') }}"
                           placeholder="Contoh: Jurnal Kegiatan Siswa"
                           required>

                    @error('judul')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <div class="col-md-4">

                    <label class="form-label fw-semibold">
                        Label Tipe
                    </label>

                    <input type="text"
                           name="tipe_label"
                           class="form-control @error('tipe_label') is-invalid @enderror"
                           value="{{ old('tipe_label', $item->tipe_label ?? '') }}"
                           placeholder="DOC/PDF">

                    @error('tipe_label')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <div class="col-12">

                    <label class="form-label fw-semibold">
                        Deskripsi
                    </label>

                    <textarea name="deskripsi"
                              rows="3"
                              class="form-control @error('deskripsi') is-invalid @enderror"
                              placeholder="Penjelasan singkat dokumen.">{{ old('deskripsi', $item->deskripsi ?? '') }}</textarea>

                    @error('deskripsi')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <div class="col-md-4">

                    <label class="form-label fw-semibold">
                        Sumber
                        <span class="text-danger">*</span>
                    </label>

                    <select name="sumber"
                            id="sumberDokumen"
                            class="form-select @error('sumber') is-invalid @enderror"
                            required>

                        <option value="">-- Pilih --</option>

                        <option value="link"
                                @selected(old('sumber', $item->sumber ?? 'link') === 'link')>
                            Link eksternal (https)
                        </option>

                        <option value="upload"
                                @selected(old('sumber', $item->sumber ?? '') === 'upload')>
                            Upload file (PDF/DOC/DOCX)
                        </option>

                    </select>

                    @error('sumber')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <div class="col-md-8"
                     data-sumber-link>

                    <label class="form-label fw-semibold">
                        Tautan (https)
                    </label>

                    <input type="url"
                           name="url"
                           class="form-control @error('url') is-invalid @enderror"
                           value="{{ old('url', $item->url ?? '') }}"
                           placeholder="https://drive.google.com/...">

                    @error('url')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <div class="col-md-8"
                     data-sumber-upload
                     hidden>

                    <label class="form-label fw-semibold">
                        File (PDF/DOC/DOCX)
                    </label>

                    <input type="file"
                           name="file"
                           class="form-control @error('file') is-invalid @enderror"
                           accept=".pdf,.doc,.docx,application/pdf">

                    @error('file')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                    <div class="form-text">
                        Maksimal 5 MB. Biarkan kosong saat edit
                        untuk mempertahankan file lama.
                    </div>

                </div>


                <div class="col-md-4">

                    <label class="form-label fw-semibold">
                        Teks Tombol
                    </label>

                    <input type="text"
                           name="tombol_teks"
                           class="form-control @error('tombol_teks') is-invalid @enderror"
                           value="{{ old('tombol_teks', $item->tombol_teks ?? 'Download') }}"
                           placeholder="Download">

                    @error('tombol_teks')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <div class="col-md-4">

                    <label class="form-label fw-semibold">
                        Urutan
                    </label>

                    <input type="number"
                           name="urutan"
                           class="form-control"
                           value="{{ old('urutan', $item->urutan ?? 0) }}"
                           min="0">

                </div>


                <div class="col-md-8 d-flex align-items-end">

                    <div class="form-check form-switch mb-2">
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
                {{ $item ? 'Perbarui Dokumen' : 'Simpan Dokumen' }}
            </button>

            <a href="{{ route('admin.prakerin.dokumen.index') }}"
               class="btn btn-light mt-3">
                Batal
            </a>

        </form>

    </div>

</div>


@push('scripts')

<script>

(function () {

    var select = document.getElementById('sumberDokumen');

    if (!select) {
        return;
    }

    var bagianLink = document.querySelector(
        '[data-sumber-link]'
    );

    var bagianUpload = document.querySelector(
        '[data-sumber-upload]'
    );

    function sinkron() {
        var upload = select.value === 'upload';

        if (bagianLink) {
            bagianLink.hidden = upload;
        }

        if (bagianUpload) {
            bagianUpload.hidden = !upload;
        }
    }

    select.addEventListener('change', sinkron);

    sinkron();

})();

</script>

@endpush
