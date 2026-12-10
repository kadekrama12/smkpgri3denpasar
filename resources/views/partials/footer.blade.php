{{--
    FOOTER

    Layout tetap sama seperti sebelumnya,
    hanya datanya yang diambil dari
    Dashboard Admin > Pengaturan.

    Variabel $pengaturanSitus dikirim
    otomatis oleh View Composer di
    AppServiceProvider, jadi tidak
    perlu query di setiap halaman.
--}}

@php
    /*
     | Nilai bawaan dipakai kalau
     | pengaturan belum diisi, supaya
     | footer tidak tampil kosong.
    */
    $nama = $pengaturanSitus->site_name
        ?? 'SMK PGRI 3 DENPASAR';

    $deskripsi = $pengaturanSitus->meta_description
        ?? 'Mencetak generasi vokasi yang kompeten, berkarakter, kreatif dan siap menghadapi dunia kerja serta perkembangan teknologi.';
@endphp


<footer class="footer">

    <div class="container">

        <div class="row g-5">

            <div class="col-lg-5">

                <div class="footer-brand">

                    <div class="brand-logo">

                        <img
                            src="{{ asset('assets/images/logo.jpg') }}"
                            alt="Logo {{ $nama }}"
                        >

                    </div>

                    <div>

                        <strong>
                            {{ $nama }}
                        </strong>

                        <small>
                            Sekolah Menengah Kejuruan
                        </small>

                    </div>

                </div>

                <p class="footer-description">
                    {{ $deskripsi }}
                </p>

            </div>


            <div class="col-6 col-lg-2">

                <h3>Navigasi</h3>

                <a href="{{ route('home') }}#tentang">
                    Tentang
                </a>

                <a href="{{ route('home') }}#program">
                    Program Keahlian
                </a>

                <a href="{{ route('home') }}#berita">
                    Berita
                </a>

                <a href="{{ route('home') }}#galeri">
                    Galeri
                </a>

            </div>


            <div class="col-6 col-lg-2">

                <h3>Informasi</h3>

                <a href="{{ route('tentang.profil') }}">
                    Profil Sekolah
                </a>

                <a href="{{ route('tentang.sejarah') }}">
                    Sejarah
                </a>

                <a href="{{ route('tentang.visi-misi') }}">
                    Visi &amp; Misi
                </a>

                <a href="{{ route('alumni') }}">
                    Alumni
                </a>

                <a href="{{ route('kesiswaan.index', 'ekstrakurikuler') }}">
                    Ekstrakurikuler
                </a>

                <a href="{{ route('kesiswaan.index', 'tataterib-siswa') }}">
                    Tata Tertib Siswa
                </a>

                <a href="{{ route('kesiswaan.index', 'osis') }}">
                    OSIS
                </a>

            </div>


            <div class="col-lg-3">

                <h3>Hubungi Kami</h3>

                @if ($pengaturanSitus?->alamat)
                    <p>
                        <i class="bi bi-geo-alt me-2"></i>
                        {{ $pengaturanSitus->alamat }}
                    </p>
                @endif

                @if ($pengaturanSitus?->telepon)
                    <p>
                        <i class="bi bi-telephone me-2"></i>
                        {{ $pengaturanSitus->telepon }}
                    </p>
                @endif

                @if ($pengaturanSitus?->whatsapp)
                    <p>
                        <i class="bi bi-whatsapp me-2"></i>
                        {{ $pengaturanSitus->whatsapp }}
                    </p>
                @endif

                @if ($pengaturanSitus?->email)
                    <p>
                        <i class="bi bi-envelope me-2"></i>
                        <a href="mailto:{{ $pengaturanSitus->email }}">
                            {{ $pengaturanSitus->email }}
                        </a>
                    </p>
                @endif

                @if (
                    $pengaturanSitus?->facebook
                    || $pengaturanSitus?->instagram
                    || $pengaturanSitus?->youtube
                    || $pengaturanSitus?->tiktok
                )
                    <div class="social-links">

                        @if ($pengaturanSitus->facebook)
                            <a href="{{ $pengaturanSitus->facebook }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               aria-label="Facebook">
                                <i class="bi bi-facebook"></i>
                            </a>
                        @endif

                        @if ($pengaturanSitus->instagram)
                            <a href="{{ $pengaturanSitus->instagram }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               aria-label="Instagram">
                                <i class="bi bi-instagram"></i>
                            </a>
                        @endif

                        @if ($pengaturanSitus->youtube)
                            <a href="{{ $pengaturanSitus->youtube }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               aria-label="YouTube">
                                <i class="bi bi-youtube"></i>
                            </a>
                        @endif

                        @if ($pengaturanSitus->tiktok)
                            <a href="{{ $pengaturanSitus->tiktok }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               aria-label="TikTok">
                                <i class="bi bi-tiktok"></i>
                            </a>
                        @endif

                    </div>
                @endif

            </div>

        </div>


        <hr>


        <div class="footer-bottom">

            <span>
                © {{ date('Y') }}
                {{ $nama }}
            </span>

            <span>
                All Rights Reserved.
            </span>

        </div>

    </div>

</footer>