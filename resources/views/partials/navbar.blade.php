<nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top">

    <div class="container">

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


        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar">

            <span class="navbar-toggler-icon"></span>

        </button>


        <div class="collapse navbar-collapse"
             id="mainNavbar">

            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a href="{{ route('home') }}"
                       class="nav-link active">
                        Home
                    </a>
                </li>

{{-- =====================================================
     MENU TENTANG
===================================================== --}}

<li class="nav-item dropdown">

    <a
        class="nav-link dropdown-toggle"
        href="#"
        id="tentangDropdown"
        role="button"
        data-bs-toggle="dropdown"
        aria-expanded="false"
    >
        Tentang
    </a>


    <ul
        class="dropdown-menu tentang-menu"
        aria-labelledby="tentangDropdown"
    >

        {{-- Profil Sekolah --}}

        <li>

            <a
                class="dropdown-item tentang-item"
                href="{{ route('tentang.profil') }}"
            >

                <span class="tentang-icon">

                    <i class="bi bi-building"></i>

                </span>

                <span class="tentang-text">

                    <strong>
                        Profil Sekolah
                    </strong>

                    <small>
                        Mengenal SMK PGRI 3 Denpasar
                    </small>

                </span>

            </a>

        </li>


        {{-- Sejarah Sekolah --}}

        <li>

            <a
                class="dropdown-item tentang-item"
                href="{{ route('tentang.sejarah') }}"
            >

                <span class="tentang-icon">

                    <i class="bi bi-clock-history"></i>

                </span>

                <span class="tentang-text">

                    <strong>
                        Sejarah Sekolah
                    </strong>

                    <small>
                        Perjalanan SMK PGRI 3 Denpasar
                    </small>

                </span>

            </a>

        </li>


        {{-- Visi & Misi --}}

        <li>

            <a
                class="dropdown-item tentang-item"
                href="{{ route('tentang.visi-misi') }}"
            >

                <span class="tentang-icon">

                    <i class="bi bi-bullseye"></i>

                </span>

                <span class="tentang-text">

                    <strong>
                        Visi & Misi
                    </strong>

                    <small>
                        Arah dan tujuan sekolah
                    </small>

                </span>

            </a>

        </li>

    </ul>

</li>

                <li class="nav-item">
                    <a href="#program"
                       class="nav-link">
                        Program Keahlian
                    </a>
                </li>

                <li class="nav-item">
                    <a href="#berita"
                       class="nav-link">
                        Berita
                    </a>
                </li>

                <li class="nav-item">
                    <a href="#galeri"
                       class="nav-link">
                        Galeri
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('alumni') }}"
                       class="nav-link">
                        Alumni
                    </a>
                </li>

                <li class="nav-item ms-lg-3">

                    <a href="#kontak"
                       class="btn btn-primary rounded-pill px-4">

                        Hubungi Kami

                        <i class="bi bi-arrow-right ms-2"></i>

                    </a>

                </li>

            </ul>

        </div>

    </div>

</nav>