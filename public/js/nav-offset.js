/*
 |--------------------------------------------------------------------------
 | NAVBAR OFFSET & SPASI DINAMIS
 |--------------------------------------------------------------------------
 | Dijalankan di SEMUA halaman (bukan cuma
 | beranda).
 |
 | Fungsi:
 | 1. Mengukur tinggi navbar yang sebenarnya
 |    lalu menyimpannya ke --nav-h.
 |    Variabel ini dipakai CSS untuk memberi
 |    ruang atas pada konten yang berada
 |    di bawah navbar fixed.
 |
 | 2. Menjaga agar konten tidak tertutup
 |    navbar saat pindah anchor.
 |
 | 3. Menandai body sebagai "nav-fixed"
 |    supaya CSS tahu navbar-nya fixed
 |    (hanya di beberapa halaman).
 |--------------------------------------------------------------------------
 */

(function () {

    const navbar =
        document.querySelector('.navbar');

    const root =
        document.documentElement;

    if (!navbar) {
        return;
    }


    /* ---------- 1. UKUR TINGGI NAVBAR ---------- */

    function setNavHeight() {

        /*
         | PENTING: yang diukur adalah TINGGI
         | NAVBAR itu sendiri, TIDAK termasuk
         | panel menu yang sedang terbuka.
         |
         | Panel menu mobile memakai
         | position:absolute (overlay), jadi
         | panel itu tidak menambah tinggi
         | layout - tapi getBoundingClientRect()
         | tetap menghitungnya.
         |
         | Kalau panel ikut terukur, --nav-h
         | jadi 504px (bukan 82px) dan seluruh
         | konten di bawah navbar terdorong
         | jauh ke bawah.
         |
         | offsetHeight TIDAK menghitung anak
         | yang absolute/fixed, jadi NILainya
         | selalu benar baik menu terbuka
         | maupun tertutup.
         */
        let tinggi = navbar.offsetHeight;

        if (!tinggi || tinggi <= 0) {
            tinggi =
                navbar.getBoundingClientRect().height;
        }

        if (tinggi > 0) {
            root.style.setProperty(
                '--nav-h',
                Math.round(tinggi) + 'px'
            );
        }

        /*
         | Tandai navbar fixed supaya CSS bisa
         | memberi offset yang tepat.
         */
        const pos =
            window.getComputedStyle(navbar).position;

        if (pos === 'fixed') {
            document.body.classList.add('nav-fixed');
        } else {
            document.body.classList.remove('nav-fixed');
        }

    }


    /* ---------- 2. OFFSET KONTEN PERTAMA ---------- */

    /*
     | Kalau navbar-nya fixed, section
     | pertama diberi ruang atas lewat
     | margin-top: var(--nav-h).
     |
     | Kalau navbar-nya relative (mis. halaman
     | alumni), section pertama sudah aman
     | karena navbar ada di flow dokumen.
     */
    function applyOffset() {

        const pos =
            window.getComputedStyle(navbar).position;

        const first =
            document.querySelector(
                'body > section:first-of-type'
            );

        if (!first) {
            return;
        }

        if (pos === 'fixed') {
            first.classList.add('needs-nav-offset');
        } else {
            first.classList.remove('needs-nav-offset');
        }

    }


    /* ---------- 3. JALANKAN ---------- */

    function jalankan() {
        setNavHeight();
        applyOffset();
    }

    jalankan();

    window.addEventListener(
        'resize',
        jalankan,
        { passive: true }
    );

    window.addEventListener(
        'load',
        jalankan
    );

    if (document.fonts && document.fonts.ready) {
        document.fonts.ready.then(jalankan);
    }

    /*
     | Menu hamburger mengubah tinggi navbar
     | (wrap di mobile). Setelah diklik,
     | tinggi diukur ulang.
     */
    document.addEventListener(
        'click',
        function (e) {
            if (
                e.target
                && e.target.closest
                && e.target.closest('.navbar-toggler')
            ) {
                setTimeout(jalankan, 350);
            }
        }
    );

    /* Ukur ulang saat gambar logo selesai. */
    const logo =
        navbar.querySelector('img');

    if (logo && !logo.complete) {
        logo.addEventListener(
            'load',
            jalankan,
            { once: true }
        );
    }

})();
