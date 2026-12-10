{{--
    | navbar-expand-xl : menu penuh pada
    | lebar >= 1200px (titik Bootstrap xl).
    | Pada 1200-1279px kita paksa collapse
    | lewat CSS supaya batasnya tepat 1280px.
--}}

<nav class="navbar navbar-expand-xl navbar-light bg-white fixed-top">

    <div class="container">

        {{-- =====================================================
             BRAND
        ===================================================== --}}

        <a href="{{ route('home') }}"
           class="navbar-brand">

            <div class="brand-wrapper">

                <div class="brand-logo">

                    <img
                        src="{{ asset('assets/images/logo.jpg') }}"
                        alt="Logo SMK PGRI 3 Denpasar"
                    >

                </div>

                <div class="brand-text">

                    <span class="brand-name">
                        SMK PGRI 3
                    </span>

                    <small>
                        DENPASAR
                    </small>

                </div>

            </div>

        </a>


        {{-- =====================================================
             TOGGLER
        ===================================================== --}}

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar"
                aria-controls="mainNavbar"
                aria-expanded="false"
                aria-label="Buka menu navigasi">

            <span class="navbar-toggler-icon"></span>

        </button>


        {{-- =====================================================
             MENU
        ===================================================== --}}

        <div class="collapse navbar-collapse"
             id="mainNavbar">

            <ul class="navbar-nav ms-auto align-items-lg-center navbar-nav-main">

                {{-- HOME --}}

                <li class="nav-item">
                    <a href="{{ route('home') }}"
                       class="nav-link">
                        Home
                    </a>
                </li>


                {{-- =====================================================
                     MENU TENTANG
                ===================================================== --}}

                <li class="nav-item dropdown">

                    <a class="nav-link dropdown-toggle"
                       href="#"
                       id="tentangDropdown"
                       role="button"
                       data-bs-toggle="dropdown"
                       aria-haspopup="true"
                       aria-expanded="false">
                        Tentang
                    </a>


                    <ul class="dropdown-menu tentang-menu"
                        aria-labelledby="tentangDropdown">

                        {{-- Profil Sekolah --}}

                        <li>
                            <a class="dropdown-item tentang-item"
                               href="{{ route('tentang.profil') }}">

                                <span class="tentang-icon">
                                    <i class="bi bi-building"></i>
                                </span>

                                <span class="tentang-text">
                                    <strong>Profil Sekolah</strong>
                                    <small>Mengenal SMK PGRI 3 Denpasar</small>
                                </span>

                            </a>
                        </li>


                        {{-- Sejarah Sekolah --}}

                        <li>
                            <a class="dropdown-item tentang-item"
                               href="{{ route('tentang.sejarah') }}">

                                <span class="tentang-icon">
                                    <i class="bi bi-clock-history"></i>
                                </span>

                                <span class="tentang-text">
                                    <strong>Sejarah Sekolah</strong>
                                    <small>Perjalanan SMK PGRI 3 Denpasar</small>
                                </span>

                            </a>
                        </li>


                        {{-- Visi & Misi --}}

                        <li>
                            <a class="dropdown-item tentang-item"
                               href="{{ route('tentang.visi-misi') }}">

                                <span class="tentang-icon">
                                    <i class="bi bi-bullseye"></i>
                                </span>

                                <span class="tentang-text">
                                    <strong>Visi &amp; Misi</strong>
                                    <small>Arah dan tujuan sekolah</small>
                                </span>

                            </a>
                        </li>


                        {{-- Fasilitas --}}

                        <li>
                            <a class="dropdown-item tentang-item"
                               href="{{ route('fasilitas.index') }}">

                                <span class="tentang-icon">
                                    <i class="bi bi-building"></i>
                                </span>

                                <span class="tentang-text">
                                    <strong>Fasilitas</strong>
                                    <small>Sarana dan prasarana sekolah</small>
                                </span>

                            </a>
                        </li>

                    </ul>

                </li>


                {{-- =====================================================
                     MENU KESISWAAN
                ===================================================== --}}

                <li class="nav-item dropdown">

                    <a class="nav-link dropdown-toggle"
                       href="#"
                       id="kesiswaanDropdown"
                       role="button"
                       data-bs-toggle="dropdown"
                       aria-haspopup="true"
                       aria-expanded="false">
                        Kesiswaan
                    </a>

                    <ul class="dropdown-menu tentang-menu"
                        aria-labelledby="kesiswaanDropdown">

                        {{-- Ekstrakurikuler --}}

                        <li>
                            <a class="dropdown-item tentang-item"
                               href="{{ route('kesiswaan.index', 'ekstrakurikuler') }}">

                                <span class="tentang-icon">
                                    <i class="bi bi-trophy"></i>
                                </span>

                                <span class="tentang-text">
                                    <strong>Ekstrakurikuler</strong>
                                    <small>Kegiatan mengembangkan bakat</small>
                                </span>

                            </a>
                        </li>


                        {{-- Tata Tertib Siswa --}}

                        <li>
                            <a class="dropdown-item tentang-item"
                               href="{{ route('kesiswaan.index', 'tataterib-siswa') }}">

                                <span class="tentang-icon">
                                    <i class="bi bi-shield-check"></i>
                                </span>

                                <span class="tentang-text">
                                    <strong>Tata Tertib Siswa</strong>
                                    <small>Peraturan dan kedisiplinan</small>
                                </span>

                            </a>
                        </li>


                        {{-- OSIS --}}

                        <li>
                            <a class="dropdown-item tentang-item"
                               href="{{ route('kesiswaan.index', 'osis') }}">

                                <span class="tentang-icon">
                                    <i class="bi bi-megaphone"></i>
                                </span>

                                <span class="tentang-text">
                                    <strong>OSIS</strong>
                                    <small>Organisasi siswa</small>
                                </span>

                            </a>
                        </li>

                    </ul>

                </li>


                {{-- =====================================================
                     MENU KURIKULUM

                     Menu ini punya submenu, jadi memakai
                     class dropdown-toggle supaya chevron
                     panah muncul (dibuat lewat CSS, bukan
                     gambar).

                     Letak: tepat di sebelah kanan menu
                     "Kesiswaan".
                     ===================================================== --}}

                <li class="nav-item dropdown">

                    <a class="nav-link dropdown-toggle {{ request()->routeIs('kurikulum.*') ? 'active' : '' }}"
                       href="#"
                       id="kurikulumDropdown"
                       role="button"
                       data-bs-toggle="dropdown"
                       aria-haspopup="true"
                       aria-expanded="false">
                        Kurikulum
                    </a>

                    <ul class="dropdown-menu tentang-menu"
                        aria-labelledby="kurikulumDropdown">

                        {{-- Jadwal Pelajaran --}}

                        <li>
                            <a class="dropdown-item tentang-item"
                               href="{{ route('kurikulum.jadwal-pelajaran') }}">

                                <span class="tentang-icon">
                                    <i class="bi bi-journal-text"></i>
                                </span>

                                <span class="tentang-text">
                                    <strong>Jadwal Pelajaran</strong>
                                    <small>Jadwal kelas X, XI, XII, dan praktik</small>
                                </span>

                            </a>
                        </li>

                    </ul>

                </li>


                {{-- =====================================================
                     MENU HUMAS

                     Menu ini punya submenu, jadi memakai
                     class dropdown-toggle supaya chevron
                     panah muncul (dibuat lewat CSS, bukan
                     gambar).

                     Letak: tepat di sebelah kanan menu
                     "Kurikulum".

                     Menu "Alumni" yang sebelumnya ada di
                     level atas dipindahkan ke sini.
                     ===================================================== --}}

                <li class="nav-item dropdown">

                    <a class="nav-link dropdown-toggle {{ request()->routeIs('humas.*', 'alumni') ? 'active' : '' }}"
                       href="#"
                       id="humasDropdown"
                       role="button"
                       data-bs-toggle="dropdown"
                       aria-haspopup="true"
                       aria-expanded="false">
                        Humas
                    </a>

                    <ul class="dropdown-menu tentang-menu"
                        aria-labelledby="humasDropdown">

                        {{-- Partnership / Kerja Sama --}}

                        <li>
                            <a class="dropdown-item tentang-item"
                               href="{{ route('humas.partnership') }}">

                                <span class="tentang-icon">
                                    <i class="bi bi-briefcase"></i>
                                </span>

                                <span class="tentang-text">
                                    <strong>Partnership / Kerja Sama</strong>
                                    <small>Dokumen kerja sama sekolah</small>
                                </span>

                            </a>
                        </li>


                        {{-- Prakrin --}}

                        <li>
                            <a class="dropdown-item tentang-item"
                               href="{{ route('humas.prakrin') }}">

                                <span class="tentang-icon">
                                    <i class="bi bi-building-gear"></i>
                                </span>

                                <span class="tentang-text">
                                    <strong>Prakrin</strong>
                                    <small>Praktik industri siswa</small>
                                </span>

                            </a>
                        </li>


                        {{-- BKK --}}

                        <li>
                            <a class="dropdown-item tentang-item"
                               href="{{ route('humas.bkk') }}">

                                <span class="tentang-icon">
                                    <i class="bi bi-briefcase-fill"></i>
                                </span>

                                <span class="tentang-text">
                                    <strong>BKK</strong>
                                    <small>Bursa Kerja Khusus</small>
                                </span>

                            </a>
                        </li>


                        {{-- Alumni --}}

                        <li>
                            <a class="dropdown-item tentang-item"
                               href="{{ route('alumni') }}">

                                <span class="tentang-icon">
                                    <i class="bi bi-person-vcard"></i>
                                </span>

                                <span class="tentang-text">
                                    <strong>Alumni</strong>
                                    <small>Jejak alumni sekolah</small>
                                </span>

                            </a>
                        </li>

                    </ul>

                </li>


                {{-- =====================================================
                     PROGRAM KEAHLIAN

                     Menu ini punya submenu, jadi
                     memakai class dropdown-toggle
                     supaya chevron panah muncul
                     (dibuat lewat CSS, bukan gambar).

                     Isinya program keahlian yang
                     aktif, sama seperti section
                     Program Keahlian di beranda.
                     ===================================================== --}}

                <li class="nav-item dropdown">

                    <a class="nav-link dropdown-toggle"
                       href="#"
                       id="programDropdown"
                       role="button"
                       data-bs-toggle="dropdown"
                       aria-haspopup="true"
                       aria-expanded="false">
                        Program Keahlian
                    </a>

                    <ul class="dropdown-menu tentang-menu"
                        aria-labelledby="programDropdown">

                        @forelse ($programsNavbar as $program)

                            <li>
                                <a class="dropdown-item tentang-item"
                                   href="{{ route('program.show', $program->slug) }}">

                                    <span class="tentang-icon">
                                        <i class="bi {{ $program->icon ?: 'bi-mortarboard' }}"></i>
                                    </span>

                                    <span class="tentang-text">
                                        <strong>{{ $program->title }}</strong>

                                        @if ($program->tagline)
                                            <small>{{ $program->tagline }}</small>
                                        @endif
                                    </span>

                                </a>
                            </li>

                        @empty

                            <li>
                                <a class="dropdown-item tentang-item"
                                   href="{{ route('home') }}#program">

                                    <span class="tentang-icon">
                                        <i class="bi bi-mortarboard"></i>
                                    </span>

                                    <span class="tentang-text">
                                        <strong>Program Keahlian</strong>
                                        <small>Lihat program yang tersedia</small>
                                    </span>

                                </a>
                            </li>

                        @endforelse

                    </ul>

                </li>


                {{-- BERITA --}}

                <li class="nav-item">
                    <a href="#berita"
                       class="nav-link">
                        Berita
                    </a>
                </li>


                {{-- GALERI --}}

                <li class="nav-item">
                    <a href="#galeri"
                       class="nav-link">
                        Galeri
                    </a>
                </li>


                {{-- CTA --}}

                <li class="nav-item nav-item-cta">

                    <a href="https://spmbtrigriska.io/"
                       class="btn btn-primary rounded-pill px-4 nav-cta-carousel">

                        {{--
                            | Teks tombol SPMB.
                            |
                            | Di desktop (>=1280px) teksnya
                            | tersembunyi: tombol hanya
                            | menampilkan ikon panah. Saat
                            | kursor diarahkan ke tombol,
                            | tombol melebar ke kiri dan
                            | teks ini muncul di dalamnya.
                            |
                            | Di panel menu (mobile/tablet)
                            | teksnya langsung terlihat.
                        --}}

                        <span class="nav-cta-text">
                            <span class="nav-cta-slide is-active">
                                Daftar SPMB 2026
                            </span>
                        </span>

                        <i class="bi bi-arrow-right ms-2"></i>

                    </a>

                </li>

            </ul>

        </div>

    </div>

</nav>