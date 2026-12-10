<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="description"
          content="Website Resmi SMK PGRI 3 Denpasar">

    {{--
        Token CSRF dibutuhkan oleh fetch()
        untuk tombol like berita.
    --}}
    <meta name="csrf-token"
          content="{{ csrf_token() }}">

    <title>
        @yield('title', 'SMK PGRI 3 Denpasar')
    </title>

    @php
        /*
            | Ikon tab browser (favicon).
            |
            | Cache busting sama seperti file CSS:
            | begitu favicon diganti, browser langsung
            | mengambil versi terbaru.
         */
        $faviconV = @filemtime(
            public_path('favicon.ico')
        ) ?: 1;
    @endphp

    {{--
        | ICON TAB BROWSER (FAVICON)
        |
        | Logo sekolah SMK PGRI 3 Denpasar.
        |
        | - favicon.ico      : ikon tab (16/32/48/64)
        | - PNG 16 & 32      : browser modern
        | - apple-touch-icon : ikon layar utama iOS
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

    {{-- Manifest: ikon yang sama dipakai Chrome & Android --}}
    <link rel="manifest"
          href="{{ asset('site.webmanifest') }}?v={{ $faviconV }}">

    {{-- Google Fonts --}}
    <link rel="preconnect"
          href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap"
          rel="stylesheet">

    {{-- Bootstrap 5.3 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    {{--
        | Cache busting otomatis: file diberi
        | ?v=timestamp, sehingga setiap kali file
        | diubah browser otomatis mengambil versi
        | terbaru. Tidak perlu lagi Ctrl+F5.
    --}}
    @php
        $cssV = @filemtime(
            public_path('css/style.css')
        ) ?: 1;

        $polishV = @filemtime(
            public_path('css/polish.css')
        ) ?: 1;

        /*
            | Aturan hero banner (gambar, overlay,
            | tipografi, tombol carousel) dibuat
            | terpisah supaya mudah dirawat.
            | Dimuat TERAKHIR supaya menang atas
            | aturan hero yang lebih umum.
         */
        $heroV = @filemtime(
            public_path('css/hero.css')
        ) ?: 1;

        /*
            | Perbaikan overflow horizontal +
            | tombol slide prev/next.
            |
            | Dimuat paling akhir supaya aturan
            | ini menang atas aturan Bootstrap
            | dan style bawaan tema.
         */
        $overflowV = @filemtime(
            public_path('css/overflow-fix.css')
        ) ?: 1;

        /*
            | Perbaikan section "Gaya seragam
            | setiap hari": batas ukuran foto,
            | layout 2 kolom seimbang, dan
            | padding section yang proporsional.
         */
        $uniformV = @filemtime(
            public_path('css/uniform-fix.css')
        ) ?: 1;

        /*
            | Sistem spasi terpusat.
            |
            | Satu-satunya sumber angka margin &
            | padding untuk seluruh halaman depan.
            | Dimuat paling akhir supaya menang atas
            | aturan spasi lama di file lain.
         */
        $spacingV = @filemtime(
            public_path('css/spacing.css')
        ) ?: 1;

        /*
            | Design system terpusat: warna,
            | tipografi, bentuk, dan komponen.
            |
            | Dimuat paling akhir supaya nilainya
            | menormalkan aturan yang tersebar di
            | file CSS lain.
         */
        $designV = @filemtime(
            public_path('css/design-system.css')
        ) ?: 1;

        $jsV = @filemtime(
            public_path('js/script.js')
        ) ?: 1;

        /*
            | Script khusus hero banner:
            | parallax gambar, swipe touch,
            | dan tinggi banner adaptif.
         */
        $heroJsV = @filemtime(
            public_path('js/hero.js')
        ) ?: 1;

        /*
            | Offset navbar: mengukur tinggi
            | navbar dan menyimpannya ke --nav-h.
            | Dipakai di SEMUA halaman.
         */
        $navJsV = @filemtime(
            public_path('js/nav-offset.js')
        ) ?: 1;

        /*
            | Script menu hamburger:
            | aria-expanded, scroll lock, dan
            | accordion untuk dropdown.
         */
        $navMenuV = @filemtime(
            public_path('js/nav-menu.js')
        ) ?: 1;

        /*
            | Tombol floating (WhatsApp + Trigriska AI)
            | dan panel chat.
            */
        $trigriskaV = @filemtime(
            public_path('css/trigriska.css')
        ) ?: 1;

        $trigriskaJsV = @filemtime(
            public_path('js/trigriska.js')
        ) ?: 1;

        /*
            | Halaman Jadwal Pelajaran: tab
            | kategori, daftar file PDF, dan
            | viewer PDF.
         */
        $dokumenV = @filemtime(
            public_path('css/dokumen.css')
        ) ?: 1;

        /*
            | Halaman humas: mitra, prakerin, BKK.
         */
        $humasV = @filemtime(
            public_path('css/humas.css')
        ) ?: 1;

        /*
            | Teks kaya dari editor Quill (isi berita,
            | profil singkat). Berisi perataan teks
            | (justify, center, right) supaya hasil
            | edit di dashboard sama dengan tampilan
            | di website.
         */
        $contentV = @filemtime(
            public_path('css/content.css')
        ) ?: 1;
    @endphp

    {{-- CSS --}}
    <link rel="stylesheet"
          href="{{ asset('css/style.css') }}?v={{ $cssV }}">

    <link rel="stylesheet"
          href="{{ asset('css/polish.css') }}?v={{ $polishV }}">

    <link rel="stylesheet"
          href="{{ asset('css/hero.css') }}?v={{ $heroV }}">

    <link rel="stylesheet"
          href="{{ asset('css/overflow-fix.css') }}?v={{ $overflowV }}">

    <link rel="stylesheet"
          href="{{ asset('css/uniform-fix.css') }}?v={{ $uniformV }}">

    <link rel="stylesheet"
          href="{{ asset('css/spacing.css') }}?v={{ $spacingV }}">

    <link rel="stylesheet"
          href="{{ asset('css/design-system.css') }}?v={{ $designV }}">

    {{--
        | Halaman Jadwal Pelajaran.
    --}}
    <link rel="stylesheet"
          href="{{ asset('css/dokumen.css') }}?v={{ $dokumenV }}">

    <link rel="stylesheet"
          href="{{ asset('css/humas.css') }}?v={{ $humasV }}">

    {{-- Teks kaya dari editor Quill --}}
    <link rel="stylesheet"
          href="{{ asset('css/content.css') }}?v={{ $contentV }}">

    {{--
        | Tombol floating + panel chat Trigriska AI.
        | Dimuat terakhir supaya menang atas aturan
        | posisi fixed di file lain.
    --}}
    <link rel="stylesheet"
          href="{{ asset('css/trigriska.css') }}?v={{ $trigriskaV }}">

    @stack('styles')
  

</head>

<body>

    @if(isset($specialNavbar))

    @include($specialNavbar)

@else

    @include('partials.navbar')

@endif

    {{-- Content --}}
    <main id="konten-utama">
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('partials.footer')

    {{--
        | Tombol mengambang (WhatsApp + Trigriska AI)
        | dan panel chat.
    --}}
    @include('partials.floating-actions')

   <script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>

<script src="{{ asset('js/script.js') }}?v={{ $jsV }}"></script>

    {{--
        Menu hamburger (mobile & tablet):
        aria-expanded, scroll lock, dan
        accordion untuk dropdown.
    --}}
    <script src="{{ asset('js/nav-menu.js') }}?v={{ $navMenuV }}"></script>

    <script src="{{ asset('js/hero.js') }}?v={{ $heroJsV }}"></script>

    <script src="{{ asset('js/nav-offset.js') }}?v={{ $navJsV }}"></script>

    {{--
        | Trigriska AI: tombol mengambang + panel chat.
        | Semua panggilan AI lewat server (POST /api/chat).
    --}}
    <script src="{{ asset('js/trigriska.js') }}?v={{ $trigriskaJsV }}"></script>

</body>

</html>