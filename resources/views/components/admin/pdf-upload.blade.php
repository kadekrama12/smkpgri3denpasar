{{--
    |--------------------------------------------------------------------------
    | Upload file PDF (jadwal pelajaran)
    |--------------------------------------------------------------------------
    |
    | Mendukung:
    |  - klik untuk memilih file
    |  - drag and drop
    |  - validasi ukuran di sisi klien
    |  - preview nama file yang dipilih
    |
    | Nama file di server tetap di-randomize
    | oleh server (Laravel), bukan dari nama
    | file asli.
    |
    --}}

@props([
    'name' => 'file',
    'label' => 'File PDF',
    'required' => false,
    'value' => null,
    'filename' => null,
    'size' => null,
    'maxKb' => 5120,
])

<div class="mb-3">

    <label class="form-label fw-semibold">
        {{ $label }}

        @if ($required)
            <span class="text-danger">*</span>
        @endif
    </label>

    <div class="pdf-dropzone"
         data-pdf-dropzone
         data-max-kb="{{ $maxKb }}"
         tabindex="0"
         role="button"
         aria-label="Pilih file PDF">

        <i class="bi bi-file-earmark-arrow-up"></i>

        <strong>
            Klik atau seret file PDF ke sini
        </strong>

        <small>
            Format PDF, maksimal {{ round($maxKb / 1024) }} MB
        </small>

        <input type="file"
               name="{{ $name }}"
               id="pdfInput{{ $name }}"
               class="d-none"
               accept="application/pdf,.pdf"
               data-pdf-input
               @if ($required) required @endif>

    </div>

    {{-- Preview file yang baru dipilih --}}

    <div class="pdf-file-info d-none"
         data-pdf-info>

        <i class="bi bi-file-earmark-pdf text-danger"></i>

        <span data-pdf-name></span>

    </div>

    {{-- File lama (mode edit) --}}

    @if ($value)

        <div class="pdf-file-info mt-2">

            <i class="bi bi-file-earmark-check text-success"></i>

            <span>
                File sekarang:
                <strong>{{ $filename ?? 'jadwal.pdf' }}</strong>

                @if ($size)
                    ({{ $size }})
                @endif

                <br>
                <small class="text-muted">
                    Biarkan kosong kalau tidak ingin mengganti file.
                </small>
            </span>

        </div>

    @endif

    @error($name)
        <div class="invalid-feedback d-block">
            {{ $message }}
        </div>
    @enderror

</div>


@push('scripts')

<script>

(function () {

    var maxKb = {{ (int) $maxKb }};

    document.querySelectorAll(
        '[data-pdf-dropzone]'
    ).forEach(function (zone) {

        var input = zone.querySelector(
            '[data-pdf-input]'
        );

        var info = zone.parentElement.querySelector(
            '[data-pdf-info]'
        );

        var nama = info
            ? info.querySelector('[data-pdf-name]')
            : null;

        function tampilkan(file) {

            if (!file) {
                return;
            }

            /*
             | Validasi ukuran di sisi klien
             | supaya user tahu lebih awal.
             */
            if (file.size > maxKb * 1024) {

                window.alert(
                    'Ukuran file terlalu besar. Maksimal ' +
                    Math.round(maxKb / 1024) + ' MB.'
                );

                input.value = '';

                if (info) {
                    info.classList.add('d-none');
                }

                return;
            }

            if (nama) {
                nama.textContent =
                    file.name + ' (' +
                    Math.round(file.size / 1024) +
                    ' KB)';
            }

            if (info) {
                info.classList.remove('d-none');
            }

        }

        zone.addEventListener('click', function () {
            input.click();
        });

        zone.addEventListener('keydown', function (event) {

            if (event.key === 'Enter'
                || event.key === ' ') {

                event.preventDefault();

                input.click();

            }

        });

        input.addEventListener('change', function () {
            tampilkan(input.files[0]);
        });

        ['dragenter', 'dragover'].forEach(function (namaEvent) {

            zone.addEventListener(
                namaEvent,
                function (event) {

                    event.preventDefault();

                    zone.classList.add('is-dragover');

                }
            );

        });

        ['dragleave', 'drop'].forEach(function (namaEvent) {

            zone.addEventListener(
                namaEvent,
                function (event) {

                    event.preventDefault();

                    zone.classList.remove('is-dragover');

                }
            );

        });

        zone.addEventListener('drop', function (event) {

            if (event.dataTransfer
                && event.dataTransfer.files.length) {

                input.files = event.dataTransfer.files;

                tampilkan(input.files[0]);

            }

        });

    });

})();

</script>

@endpush
