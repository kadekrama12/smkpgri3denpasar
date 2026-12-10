{{--
    Script untuk form Kegiatan Kesiswaan.

    - Saat kategori OSIS dipilih, blok
      Jabatan / Tingkat muncul.
    - Label "Nama Kegiatan" berubah jadi
      "Nama Lengkap Anggota".
--}}

@push('scripts')
<script>
    (function () {
        function siap() {
            var radio = document.querySelectorAll(
                'input[name="kategori"]'
            );

            var blok = document.getElementById('blok-osis');
            var label = document.getElementById('label-nama');

            if (!radio.length || !blok || !label) {
                return;
            }

            function terapkan() {
                var terpilih = document.querySelector(
                    'input[name="kategori"]:checked'
                );

                var kategori = terpilih ? terpilih.value : '';

                var isOsis = kategori === 'osis';

                blok.style.display = isOsis ? '' : 'none';

                if (isOsis) {
                    label.innerHTML =
                        'Nama Lengkap Anggota <span class="text-danger">*</span>';
                } else {
                    label.innerHTML =
                        'Nama Kegiatan <span class="text-danger">*</span>';
                }
            }

            radio.forEach(function (item) {
                item.addEventListener('change', terapkan);
            });

            terapkan();
        }

        if (document.readyState === 'loading') {
            document.addEventListener(
                'DOMContentLoaded',
                siap
            );
        } else {
            siap();
        }
    })();
</script>
@endpush
