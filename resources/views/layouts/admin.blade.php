<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <meta
        name="csrf-token"
        content="{{ csrf_token() }}"
    >

    @php
        /*
            | Ikon tab browser (favicon) + cache busting.
         */
        $faviconV = @filemtime(
            public_path('favicon.ico')
        ) ?: 1;
    @endphp

    <title>
        @yield('title', 'Dashboard Admin')
        - SMK PGRI 3 DENPASAR
    </title>

    {{--
        | ICON TAB BROWSER (FAVICON)
        |
        | Logo sekolah yang sama dengan halaman
        | depan, supaya tab dashboard punya ikon
        | yang recognizable.
    --}}
    <link rel="icon"
          type="image/x-icon"
          href="{{ asset('favicon.ico') }}?v={{ $faviconV }}">

    <link rel="icon"
          type="image/png"
          sizes="32x32"
          href="{{ asset('assets/images/favicon-32x32.png') }}?v={{ $faviconV }}">

    <link rel="icon"
          type="image/png"
          sizes="16x16"
          href="{{ asset('assets/images/favicon-16x16.png') }}?v={{ $faviconV }}">

    <link rel="apple-touch-icon"
          sizes="180x180"
          href="{{ asset('assets/images/apple-touch-icon.png') }}?v={{ $faviconV }}">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet"
    >

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="{{ asset('css/admin.css') }}"
    >

    {{--
        | Teks kaya dari editor Quill (perataan teks)
        | supaya pratinjau di dashboard sama dengan
        | tampilan di website.
    --}}
    <link
        rel="stylesheet"
        href="{{ asset('css/content.css') }}"
    >

    @stack('styles')

</head>

<body>

<div class="admin-wrapper">


    {{-- SIDEBAR --}}
    <aside
        class="sidebar"
        id="sidebar"
    >

        <div class="sidebar-brand">

            <img
        src="{{ asset('assets/images/logo.jpg') }}"
        alt="Logo SMK PGRI 3 Denpasar"
            >
            

            <div>
                <strong>SMK PGRI 3</strong>

                <small>DENPASAR</small>
            </div>

        </div>


        <div class="sidebar-menu">

            @php
                /*
                 | Peran pengguna menentukan menu
                 | yang tampil di sidebar.
                 */
                $pengguna = auth()->user();

                $superadmin = $pengguna?->isSuperadmin()
                    ?? false;

                $osis = $pengguna?->isOsis()
                    ?? false;
            @endphp


            <div class="menu-label">
                UTAMA
            </div>

            <a href="{{ route('admin.dashboard') }}"
               class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>


            @if ($osis)

                {{--  OSIS hanya boleh membuka menu Berita.  --}}

                <div class="menu-label">
                    INFORMASI
                </div>

                <a href="{{ route('admin.berita.index') }}"
                   class="menu-item {{ request()->routeIs('admin.berita.*') ? 'active' : '' }}">
                    <i class="bi bi-newspaper"></i>
                    <span>Berita</span>
                </a>

            @else

            <div class="menu-label">
                KONTEN WEBSITE
            </div>


            <a href="{{ route('admin.beranda') }}"
               class="menu-item {{ request()->routeIs('admin.beranda', 'admin.beranda.*') ? 'active' : '' }}">
                <i class="bi bi-house-door"></i>
                <span>Beranda</span>

                <i class="bi bi-chevron-right ms-auto
                          menu-item-arrow"></i>
            </a>


            <div class="menu-sub {{ request()->routeIs('admin.beranda.hero.*', 'admin.beranda.profil.*') ? 'show' : '' }}">

                <a href="{{ route('admin.beranda.hero.index') }}"
                   class="menu-sub-item {{ request()->routeIs('admin.beranda.hero.*') ? 'active' : '' }}">
                    Hero Slider
                </a>

                <a href="{{ route('admin.beranda.profil.index') }}"
                   class="menu-sub-item {{ request()->routeIs('admin.beranda.profil.*') ? 'active' : '' }}">
                    Profil Singkat
                </a>

            </div>



            <a href="{{ route('admin.sejarah.index') }}"
               class="menu-item {{ request()->routeIs('admin.sejarah.*') ? 'active' : '' }}">
                <i class="bi bi-clock-history"></i>
                <span>Sejarah Sekolah</span>
            </a>


            <a href="{{ route('admin.visi.index') }}"
               class="menu-item {{ request()->routeIs('admin.visi.*') ? 'active' : '' }}">
                <i class="bi bi-bullseye"></i>
                <span>Visi &amp; Misi</span>
            </a>


            <a href="{{ route('admin.fasilitas.index') }}"
               class="menu-item {{ request()->routeIs('admin.fasilitas.*') ? 'active' : '' }}">
                <i class="bi bi-building"></i>
                <span>Fasilitas</span>
            </a>


            <a href="{{ route('admin.kesiswaan.index') }}"
               class="menu-item {{ request()->routeIs('admin.kesiswaan.*') ? 'active' : '' }}">
                <i class="bi bi-stars"></i>
                <span>Kesiswaan</span>
            </a>


            <a href="{{ route('admin.jadwal.index') }}"
               class="menu-item {{ request()->routeIs('admin.jadwal.*') ? 'active' : '' }}">
                <i class="bi bi-journal-text"></i>
                <span>Kurikulum</span>

                <i class="bi bi-chevron-right ms-auto
                          menu-item-arrow"></i>
            </a>


            <div class="menu-sub {{ request()->routeIs('admin.jadwal.*') ? 'show' : '' }}">

                <a href="{{ route('admin.jadwal.index') }}"
                   class="menu-sub-item {{ request()->routeIs('admin.jadwal.*') ? 'active' : '' }}">
                    Jadwal Pelajaran
                </a>

            </div>


            <div class="menu-label">
                PROGRAM KEAHLIAN
            </div>


            <a href="{{ route('admin.program.index') }}"
               class="menu-item {{ request()->routeIs('admin.program.*') ? 'active' : '' }}">
                <i class="bi bi-mortarboard"></i>
                <span>Program Keahlian</span>
            </a>


            <div class="menu-label">
                INFORMASI
            </div>


            <a href="{{ route('admin.berita.index') }}"
               class="menu-item {{ request()->routeIs('admin.berita.*') ? 'active' : '' }}">
                <i class="bi bi-newspaper"></i>
                <span>Berita</span>
            </a>


            <a href="{{ route('admin.komentar.index') }}"
               class="menu-item {{ request()->routeIs('admin.komentar.*') ? 'active' : '' }}">
                <i class="bi bi-chat-square-text"></i>
                <span>Komentar</span>
            </a>


            <a href="{{ route('admin.galeri.index') }}"
               class="menu-item {{ request()->routeIs('admin.galeri.*') ? 'active' : '' }}">
                <i class="bi bi-images"></i>
                <span>Galeri</span>
            </a>




            <a href="{{ route('admin.seragam.index') }}"
               class="menu-item {{ request()->routeIs('admin.seragam.*') ? 'active' : '' }}">
                <i class="bi bi-person-workspace"></i>
                <span>Seragam</span>
            </a>


            <div class="menu-label">
                HUMAS
            </div>


            <a href="{{ route('admin.prakerin.index') }}"
               class="menu-item {{ request()->routeIs('admin.partnership.*', 'admin.prakerin.*', 'admin.bkk.*', 'admin.alumni.*') ? 'active' : '' }}">
                <i class="bi bi-megaphone"></i>
                <span>Humas</span>

                <i class="bi bi-chevron-right ms-auto
                          menu-item-arrow"></i>
            </a>


            <div class="menu-sub {{ request()->routeIs('admin.partnership.*', 'admin.prakerin.*', 'admin.bkk.*', 'admin.alumni.*') ? 'show' : '' }}">

                <a href="{{ route('admin.partnership.index') }}"
                   class="menu-sub-item {{ request()->routeIs('admin.partnership.*') ? 'active' : '' }}">
                    Partnership
                </a>

                <a href="{{ route('admin.prakerin.index') }}"
                   class="menu-sub-item {{ request()->routeIs('admin.prakerin.*') ? 'active' : '' }}">
                    Prakrin
                </a>

                <a href="{{ route('admin.bkk.index') }}"
                   class="menu-sub-item {{ request()->routeIs('admin.bkk.*') ? 'active' : '' }}">
                    BKK
                </a>

                <a href="{{ route('admin.alumni.index') }}"
                   class="menu-sub-item {{ request()->routeIs('admin.alumni.*') ? 'active' : '' }}">
                    Alumni
                </a>

            </div>


            <div class="menu-label">
                SISTEM
            </div>


            <a href="{{ route('admin.pengaturan.index') }}"
               class="menu-item {{ request()->routeIs('admin.pengaturan.*') ? 'active' : '' }}">
                <i class="bi bi-gear"></i>
                <span>Pengaturan</span>
            </a>


            @if ($superadmin)

                {{--  Menu khusus Super Admin.  --}}

                <div class="menu-label">
                    SUPER ADMIN
                </div>

                <a href="{{ route('admin.akun.index') }}"
                   class="menu-item {{ request()->routeIs('admin.akun.*') ? 'active' : '' }}">
                    <i class="bi bi-person-badge"></i>
                    <span>Kelola Akun</span>
                </a>

                <a href="{{ route('admin.fitur.index') }}"
                   class="menu-item {{ request()->routeIs('admin.fitur.*') ? 'active' : '' }}">
                    <i class="bi bi-toggle2-on"></i>
                    <span>Akses CRUD</span>
                </a>

            @endif

            @endif


        </div>


        <div class="sidebar-bottom">

            <form
                action="{{ route('logout') }}"
                method="POST"
            >

                @csrf

                <button
                    type="submit"
                    class="logout-button"
                >

                    <i class="bi bi-box-arrow-left"></i>

                    <span>Keluar</span>

                </button>

            </form>

        </div>

    </aside>


    {{-- MAIN --}}
    <main class="main-content">


        {{-- TOPBAR --}}
        <header class="topbar">

            <button
                class="mobile-menu-button"
                onclick="toggleSidebar()"
            >
                <i class="bi bi-list"></i>
            </button>


            <div>

                <h1 class="visually-hidden">
                    @yield('page-title', 'Dashboard')
                </h1>

                <div class="topbar-title" aria-hidden="true">
                    @yield('page-title', 'Dashboard')
                </div>

                <div class="topbar-subtitle">
                    Panel Administrasi Website Sekolah
                </div>

            </div>


            <div class="admin-profile">

                <div class="admin-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div class="admin-info">

                    <strong>
                        {{ auth()->user()->name }}
                    </strong>

                    <small>
                        Administrator
                    </small>

                </div>

            </div>

        </header>


        {{-- CONTENT --}}
        <section class="content-area">

            @yield('content')

        </section>

    </main>

</div>


<script>

function toggleSidebar()
{
    document
        .getElementById('sidebar')
        .classList.toggle('show');
}

/*
 | FILTER BAR (PENCARIAN & URUTAN)
 |
 | - Pencarian otomatis submit setelah
 |   berhenti diketik 400ms (debounce).
 | - Tombol silang menghapus kata kunci.
 | - Select dan tanggal langsung submit.
 |
 | Karena form tidak membawa parameter
 | "page", setiap perubahan filter otomatis
 | kembali ke halaman 1.
 */
(function filterBar() {

    var forms = document.querySelectorAll(
        '[data-filter-bar]'
    );

    Array.prototype.forEach.call(
        forms,
        function (form) {

            var search = form.querySelector(
                '[data-filter-search]'
            );

            var clear = form.querySelector(
                '[data-filter-clear]'
            );

            var timer = null;

            function submit() {
                form.submit();
            }

            if (search) {
                search.addEventListener(
                    'input',
                    function () {

                        if (clear) {
                            clear.hidden =
                                search.value === '';
                        }

                        window.clearTimeout(timer);

                        timer = window.setTimeout(
                            submit,
                            400
                        );

                    }
                );

                search.addEventListener(
                    'keydown',
                    function (event) {

                        if (event.key === 'Escape') {

                            search.value = '';

                            if (clear) {
                                clear.hidden = true;
                            }

                            submit();

                        }

                    }
                );
            }

            if (clear) {
                clear.addEventListener(
                    'click',
                    function () {

                        if (search) {
                            search.value = '';
                            search.focus();
                        }

                        clear.hidden = true;

                        submit();

                    }
                );
            }

            Array.prototype.forEach.call(
                form.querySelectorAll(
                    '[data-filter-select]'
                ),
                function (element) {

                    element.addEventListener(
                        'change',
                        submit
                    );

                }
            );

        }
    );

})();


/*
 | MODAL KONFIRMASI HAPUS
 |
 | Semua tombol hapus memakai atribut
 | data-hapus-url dan data-bs-target.
 |
 | Script ini mengisi form dan judul di dalam
 | modal sesuai data yang ditekan.
 */
(function modalHapus() {

    var tombol = document.querySelectorAll(
        '[data-hapus-url]'
    );

    Array.prototype.forEach.call(
        tombol,
        function (satu) {

            satu.addEventListener(
                'click',
                function () {

                    var target = this.getAttribute(
                        'data-bs-target'
                    );

                    if (!target) {
                        return;
                    }

                    var modal = document.querySelector(
                        target
                    );

                    if (!modal) {
                        return;
                    }

                    var form = modal.querySelector(
                        'form'
                    );

                    var judul = modal.querySelector(
                        '[data-hapus-judul]'
                    );

                    if (form) {
                        form.action = this.getAttribute(
                            'data-hapus-url'
                        );
                    }

                    if (judul) {
                        judul.textContent =
                            this.getAttribute(
                                'data-hapus-judul'
                            ) || '';
                    }

                }
            );

        }
    );

})();

</script>


<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>

@stack('scripts')

</body>

</html>
