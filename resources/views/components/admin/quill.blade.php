{{--
    Komponen Quill Text Editor.

    Dipakai di form admin mana pun yang
    butuh penyunting teks kaya.

    Contoh:
    <x-admin.quill
        name="content"
        label="Isi Berita"
        placeholder="Tulis isi berita lengkap"
        />
--}}

@props([
    'name' => 'content',
    'label' => null,
    'placeholder' => 'Tulis di sini...',
    'value' => null,
    'required' => false,
])

@php
    /*
     | ID unik supaya beberapa editor bisa
     | berdiri berdampingan di satu halaman
     | tanpa saling menimpa.
    */
    $editorId = 'quill-' . $name . '-' . substr(
        md5($name . ($value ?? '')),
        0,
        6
    );

    $textareaId = $editorId . '-textarea';
@endphp

<div class="admin-quill mb-4">

    <label class="form-label fw-semibold"
           for="{{ $editorId }}">

        {{ $label ?? Str::headline($name) }}

        @if ($required)
            <span class="text-danger">*</span>
        @endif
    </label>

    {{-- Toolbar + area editor --}}
    <div class="admin-quill-box {{ $errors->has($name) ? 'is-error' : '' }}">

        <div id="{{ $editorId }}"
             class="admin-quill-editor"></div>

    </div>

    {{--
        Nilai asli disimpan di textarea
        tersembunyi supaya tetap ikut
        terkirim saat form di-submit.
    --}}
    <textarea name="{{ $name }}"
              id="{{ $textareaId }}"
              class="d-none">{{ old($name, $value ?? '') }}</textarea>

    @error($name)
        <div class="invalid-feedback d-block">
            {{ $message }}
        </div>
    @enderror

    <div class="form-text">
        Boleh memakai format seperti tebal, miring,
        daftar, subjudul, dan tautan.
    </div>

    {{-- Error minimal untuk browser --}}
    <div class="quill-error d-none"
         data-error-for="{{ $textareaId }}">
        Bagian ini wajib diisi.
    </div>

</div>


@push('styles')

{{-- Dimuat sekali saja, walau dipakai
     beberapa kali dalam satu halaman --}}
@once
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css"
      rel="stylesheet">
@endonce

@endpush


@push('scripts')

@once
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
@endonce

<script>

document.addEventListener(
    'DOMContentLoaded',
    function () {

        /*
         | Inisialisasi semua editor Quill
         | yang ada di halaman ini.
        */
        document.querySelectorAll(
            '.admin-quill-editor'
        ).forEach(function (el) {

            if (el.dataset.quillReady) {
                return;
            }

            el.dataset.quillReady = '1';

            const id = el.id;
            const textareaId = id + '-textarea';

            const textarea = document.getElementById(
                textareaId
            );

            if (!textarea) {
                return;
            }

            const toolbar = [
                [{ header: [2, 3, false] }],
                ['bold', 'italic', 'underline'],
                [{ list: 'ordered' }, { list: 'bullet' }],
                [{ align: [] }],
                ['blockquote', 'link'],
                ['clean'],
            ];

            const quill = new Quill('#' + id, {
                theme: 'snow',
                placeholder: textarea.dataset.placeholder
                    || 'Tulis di sini...',
                modules: { toolbar: toolbar },
            });

            /*
             | Quill menandai perataan teks dengan class
             | (ql-align-justify, ql-align-center, ...).
             | Class itu tidak selalu ada CSS-nya di
             | halaman tujuan, jadi perataannya ditulis
             | juga sebagai style inline.
             |
             | Hasilnya: isi yang disimpan selalu sama
             | dengan yang dilihat di editor.
             */
            const normalisasiPerataan = function (html) {
                const wadah = document.createElement('div');

                wadah.innerHTML = html || '';

                wadah.querySelectorAll(
                    '[class*="ql-align-"]'
                ).forEach(function (el) {
                    const kelas = Array.from(
                        el.classList
                    ).find(function (c) {
                        return c.indexOf('ql-align-') === 0;
                    });

                    if (!kelas) {
                        return;
                    }

                    const perataan = kelas.replace(
                        'ql-align-',
                        ''
                    );

                    if (!el.style.textAlign) {
                        el.style.textAlign = perataan;
                    }
                });

                return wadah.innerHTML;
            };

            /* Isi dari nilai lama */
            const awal = normalisasiPerataan(
                textarea.value.trim()
            );

            if (awal) {
                quill.clipboard.dangerouslyPasteHTML(awal);
            } else {
                /* Quill otomatis menulis <p><br></p>,
                   bersihkan agar tidak dianggap
                   sebagai isi */
                quill.setText('');
            }

            const kotak = el.closest(
                '.admin-quill-box'
            );

            const galat = document.querySelector(
                '[data-error-for="' + textareaId + '"]'
            );

            const perbarui = function () {
                textarea.value = normalisasiPerataan(
                    quill.root.innerHTML
                );

                if (
                    galat &&
                    quill.getText().trim().length === 0
                ) {
                    galat.classList.remove('d-none');
                } else if (galat) {
                    galat.classList.add('d-none');
                }

                if (kotak) {
                    kotak.classList.remove('is-error');
                }
            };

            /* Sinkronkan tiap kali teks berubah */
            quill.on('text-change', perbarui);

            /* Cek ulang saat blur */
            quill.root.addEventListener('blur', function () {
                const kosong = quill.getText()
                    .trim().length === 0;

                if (
                    kosong &&
                    galat &&
                    textarea.hasAttribute('required')
                ) {
                    galat.classList.remove('d-none');
                }
            });

            /*
             | Cegah form terkirim kalau
             | bagian wajib kosong.
            */
            const form = el.closest('form');

            if (!form) {
                return;
            }

            form.addEventListener('submit', function (e) {

                const kosong = quill.getText()
                    .trim().length === 0;

                if (
                    kosong &&
                    textarea.hasAttribute('required')
                ) {
                    e.preventDefault();
                    e.stopPropagation();

                    quill.focus();

                    if (galat) {
                        galat.classList.remove('d-none');
                    }

                    if (kotak) {
                        kotak.classList.add('is-error');
                    }
                }

            });

        });

    }
);

</script>

@endpush