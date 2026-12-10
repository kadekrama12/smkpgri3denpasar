/*
 |--------------------------------------------------------------------------
 | HERO BANNER
 |--------------------------------------------------------------------------
 |
 | 1. Parallax ringan pada gambar (bukan
 |    pada carousel) supaya teks tetap
 |    diam dan tidak ikut bergeser.
 | 2. Swipe touch untuk ganti slide di
 |    perangkat sentuh.
 | 3. Tinggi banner dibatasi agar tidak
 |    melebihi tinggi viewport pada layar
 |    pendek (mis. HP mode landscape).
 |--------------------------------------------------------------------------
 */

(function () {

    const heroCarousel =
        document.querySelector('.hero-carousel');

    if (!heroCarousel) {
        return;
    }


    const reducedMotion =
        window.matchMedia(
            '(prefers-reduced-motion: reduce)'
        ).matches;

    /*
     | Lebar layar di bawah ini memakai layout
     | mobile/tablet: foto memenuhi banner dan
     | teks menumpang di atasnya.
     */
    const BREAKPOINT_MOBILE = 992;

    /*
     | Tinggi blok teks terbesar yang pernah
     | diukur (mobile/tablet).
     |
     | Dipakai supaya posisi tombol panah TIDAK
     | melompat-lompat saat slide berganti:
     | yang dipakai selalu slide dengan teks
     | paling tinggi.
     */
    let tinggiTeksMaks = 0;

    /* ---------- 0. AKSESIBILITAS: AUTOPLAY ---------- */

    /*
     | Kalau pengguna meminta pengurangan
     | gerakan, carousel tidak boleh
     | berganti slide otomatis.
     |
     | Slide masih bisa diganti manual lewat
     | tombol panah, indikator, atau geser
     | (swipe).
     */
    if (reducedMotion) {

        heroCarousel.removeAttribute('data-bs-ride');

        heroCarousel.setAttribute(
            'data-bs-interval',
            'false'
        );

    }

    /* ---------- 1. TIDAK ADA PARALLAX ---------- */

    /*
     | Gambar banner TIDAK lagi bergerak ke
     | atas saat halaman di-scroll.
     |
     | Sebelumnya ada event listener scroll
     | yang mengubah transform gambar jadi:
     |
     |   scale(1.04) translate3d(0, -40px, 0)
     |
     | Akibatnya gambar melesat ke atas lebih
     | cepat dari teksnya dan CELAH putih
     | muncul di tepi banner.
     |
     | Sekarang gambar & teks bergerak NORMAL
     | bersama halaman. Efek zoom halus tetap
     | ada lewat CSS (scale), tapi TIDAK
     | terikat posisi scroll.
     |
     | Progress bar autoplay juga sudah
     | dihapus, jadi tidak ada lagi animasi
     | yang perlu dijalankan di sini.
     */


    /* ---------- 1b. KEYBOARD ---------- */

    /*
     | Panah kiri / kanan untuk ganti slide.
     |
     | Hanya aktif kalau fokus berada di dalam
     | banner, supaya tidak mengganggu
     | navigasi halaman lain.
     */
    heroCarousel.addEventListener(
        'keydown',
        function (e) {

            if (
                e.key !== 'ArrowLeft' &&
                e.key !== 'ArrowRight'
            ) {
                return;
            }

            const bs = window.bootstrap;

            const inst =
                bs &&
                bs.Carousel &&
                bs.Carousel.getInstance(heroCarousel);

            if (!inst) {
                return;
            }

            if (e.key === 'ArrowLeft') {
                inst.prev();
            } else {
                inst.next();
            }

            e.preventDefault();
        }
    );

    /* ---------- 2. SWIPE TOUCH ---------- */

    if (
        window.matchMedia('(hover: none)').matches
        || 'ontouchstart' in window
    ) {

        const heroInner =
            heroCarousel.querySelector('.carousel-inner');

        if (heroInner) {

            let swipeX = 0;
            let swipeY = 0;
            let swipeActive = false;

            heroInner.addEventListener(
                'touchstart',
                function (e) {
                    swipeX = e.touches[0].clientX;
                    swipeY = e.touches[0].clientY;
                    swipeActive = true;
                },
                { passive: true }
            );

            heroInner.addEventListener(
                'touchend',
                function (e) {

                    if (!swipeActive) {
                        return;
                    }

                    swipeActive = false;

                    const diffX =
                        e.changedTouches[0].clientX - swipeX;

                    const diffY =
                        e.changedTouches[0].clientY - swipeY;

                    /*
                     | Hanya dianggap swipe kalau
                     | movement horizontal jelas lebih
                     | besar dari vertikal, supaya
                     | scroll halaman tidak ikut
                     | tertangkap.
                     */
                    if (
                        Math.abs(diffX) > 50
                        && Math.abs(diffX) > Math.abs(diffY)
                    ) {
                        const bs = window.bootstrap;

                        const inst =
                            bs
                            && bs.Carousel
                            && bs.Carousel.getInstance(
                                heroCarousel
                            );

                        if (inst) {
                            if (diffX < 0) {
                                inst.next();
                            } else {
                                inst.prev();
                            }
                        }
                    }

                },
                { passive: true }
            );

        }

    }


    /* ---------- 3. TINGGI BANNER ADAPTIF ---------- */

    /*
     | Di mobile & tablet (<992px) tombol panah
     | harus berada di TENGAH VERTIKAL AREA
     | GAMBAR, bukan tengah seluruh banner.
     |
     | Di layout mobile/tablet, foto memenuhi
     | SELURUH banner dan blok teks menumpang di
     | atasnya (di bagian bawah). Jadi area
     | gambar yang "bersih" - yang tidak
     | tertutup teks - adalah:
     |
     |   tinggi banner - tinggi blok teks
     |
     | Tombol diletakkan di tengah area itu,
     | sehingga tidak pernah menimpa teks.
     |
     | Nilai ini disimpan di --hero-img-h
     | lalu dipakai CSS untuk top tombol.
     |
     | Di desktop .hero-media mengisi seluruh
     | banner, jadi --hero-img-h = tinggi
     | banner dan tombol tetap di tengah
     | banner (tidak berubah).
     */
    function setImageAreaHeight() {

        const media =
            heroCarousel.querySelector(
                '.carousel-item.active .hero-media'
            );

        if (!media) {
            return;
        }

        const tinggiBanner =
            media.getBoundingClientRect().height;

        let tinggi = tinggiBanner;

        if (window.innerWidth < BREAKPOINT_MOBILE) {

            const caption =
                heroCarousel.querySelector(
                    '.carousel-item.active .hero-caption'
                );

            if (caption) {

                const tinggiTeks =
                    caption.getBoundingClientRect().height;

                /*
                 | Simpan yang terbesar antar slide
                 | supaya posisi tombol stabil.
                 */
                if (tinggiTeks > tinggiTeksMaks) {
                    tinggiTeksMaks = tinggiTeks;
                }

                /* Minimal 140px supaya tombol tetap
                   punya area foto yang nyaman. */
                tinggi = Math.max(
                    140,
                    tinggiBanner - tinggiTeksMaks
                );
            }
        }

        if (tinggi > 0) {
            heroCarousel.style.setProperty(
                '--hero-img-h',
                Math.round(tinggi) + 'px'
            );
        }

    }


    /* ---------- 3b. SYNC INDIKATOR BERGANDA ---------- */

    /*
     | Jarak aman antara tombol panah tepi dan
     | blok teks.
     |
     | TOMBOL PANAH ADA DI TEPI BANNER, sedangkan
     | TEKS memakai container yang sama dengan
     | navbar (1280px, ter-center).
     |
     | Di layar lebar (>=1300px) container
     | ter-center sehingga teksnya jauh dari
     | tombol -> jarak 0px dan teks tepat
     | sejajar dengan logo navbar.
     |
     | Di layar lebih sempit (992-1300px)
     | container mengisi seluruh lebar, jadi
     | tombol bisa menutupi teks.
     | Jarak yang dihitung di sini membuat
     | tombol TIDAK PERNAH menimpa teks.
     |
     | Di mobile & tablet (<992px) tidak
     | dipakai: teksnya menumpang di bagian
     | bawah banner sementara tombol panah
     | berada di area gambar DI ATAS teks, jadi
     | keduanya tidak pernah bertabrakan. Teks
     | pun bisa mulai persis di garis container
     | yang sama dengan logo navbar.
     |
     | Dihitung dari posisi SEBENARNYA
     | (bukan dari 100vw) supaya akurat
     | di semua lebar layar.
     */
    function syncControlClearance() {

        const container =
            heroCarousel.querySelector(
                '.hero-caption .hero-container'
            );

        const inner =
            heroCarousel.querySelector(
                '.hero-caption-inner'
            );

        const prev =
            heroCarousel.querySelector(
                '.hero-control-prev'
            );

        /* Elemen teks paling atas (eyebrow atau
           judul) sebagai penanda posisi teks. */
        const refEl =
            heroCarousel.querySelector(
                '.hero-subtitle'
            ) ||
            heroCarousel.querySelector(
                '.hero-title'
            );

        if (!container || !inner || !prev || !refEl) {
            return;
        }

        /* Reset dulu supaya perhitungan ulang
           tidak menumpuk. */
        inner.style.paddingLeft = '';

        /* Mobile & tablet: tombol panah ada di area
           gambar, di atas blok teks. */
        if (window.innerWidth < BREAKPOINT_MOBILE) {
            return;
        }

        const pRect = prev.getBoundingClientRect();

        /* Posisi teks SEBENARNYA (sudah termasuk
           padding container maupun padding inner). */
        const teksKiri =
            refEl.getBoundingClientRect().left;

        /* Tombol butuh ruang sampai 12px setelah
           tepi kanannya. */
        const butuh = Math.max(
            0,
            Math.ceil(pRect.right + 12 - teksKiri)
        );

        if (butuh > 0) {
            inner.style.paddingLeft = butuh + 'px';
        }

    }


    /*
     | Di mobile & tablet ada DUA set indikator:
     |
     |  1. .hero-indicators--desktop  (di luar
     |     carousel, disembunyikan di mobile)
     |  2. .hero-indicators--mobile   (di dalam
     |     blok navy tiap slide)
     |
     | Bootstrap hanya mengelola set PERTAMA
     | yangtemukannya (this._indicatorsElement).
     | Jadi set mobile perlu disinkronkan
     | sendiri setiap slide berganti.
     */
    function syncIndicators() {

        const items = Array.prototype.slice.call(
            heroCarousel.querySelectorAll(
                '.carousel-item'
            )
        );

        const aktif = items.findIndex(function (item) {
            return item.classList.contains('active');
        });

        if (aktif < 0) {
            return;
        }

        heroCarousel.querySelectorAll(
            '[data-bs-slide-to]'
        ).forEach(function (btn) {

            const on =
                Number(
                    btn.getAttribute('data-bs-slide-to')
                ) === aktif;

            btn.classList.toggle('active', on);

            if (on) {
                btn.setAttribute('aria-current', 'true');
            } else {
                btn.removeAttribute('aria-current');
            }

        });

    }

    heroCarousel.addEventListener(
        'slid.bs.carousel',
        function () {
            syncIndicators();
            setImageAreaHeight();
            syncControlClearance();
        }
    );

    heroCarousel.addEventListener(
        'shown.bs.carousel',
        function () {
            syncIndicators();
            setImageAreaHeight();
            syncControlClearance();
        }
    );


    /*
     | Banner TIDAK lagi diberi max-height
     | dari JS.
     |
     | Previously max-height ini bisa
     | memotong teks yang lebih tinggi
     | dari batas itu (teks keluar ke atas
     | dan tertutup navbar).
     |
     | Sekarang tinggi banner ditentukan:
     |  1. min-height (--hero-min-h di hero.css)
     |  2. tinggi isi teks, karena .hero-caption
     |     ikut flow (bukan absolut)
     |
     | Jadi banner otomatis bertambah tinggi
     | kalau teksnya lebih besar, dan teks
     | tidak pernah terpotong.
     *
     | Fungsi ini tetap dipanggil supaya
     | variable --hero-min-h bisa disesuaikan
     * per ukuran layar (mis. HP landscape
     * yang hanya punya sedikit tinggi).
     */
    function setHeroHeight() {

        const tinggiLayar = window.innerHeight;

        /*
         | Di layar pendek (HP mode landscape),
         | tinggi minimum dikecilkan supaya
         | banner tidak menutupi semua layar.
         */
        const minH =
            window.innerWidth <= 767.98
                ? Math.round(
                    Math.max(360, tinggiLayar * 0.92)
                )
                : Math.round(
                    Math.max(420, tinggiLayar * 0.70)
                );

        heroCarousel.style.setProperty(
            '--hero-min-h',
            minH + 'px'
        );

        /* Posisi tombol panah mengikuti tinggi
           area gambar. */
        setImageAreaHeight();

        /* Jarak aman tombol panah vs teks. */
        syncControlClearance();

    }


    /* ---------- 4. TINGGI NAVBAR ---------- */

    /*
     | Navbar memakai position: fixed, jadi
     | banner harus diberi ruang atas sebesar
     | tinggi navbar yang sebenarnya supaya
     | foto tidak tertutup navbar.
     |
     | Tinggi navbar berubah-ubah (isi menu,
     | mode collapsed, scroll), jadi diukur
     | ulang setiap resize.
     */
    function setNavHeight() {

        const navbar =
            document.querySelector('.navbar');

        if (!navbar) {
            return;
        }

        const tinggi =
            navbar.getBoundingClientRect().height;

        if (tinggi > 0) {
            document.documentElement.style.setProperty(
                '--nav-h',
                Math.round(tinggi) + 'px'
            );
        }

    }

    setNavHeight();
    setHeroHeight();
    syncIndicators();
    syncControlClearance();

    window.addEventListener(
        'resize',
        function () {
            /* Lebar berubah -> tinggi teks juga
               berubah, jadi batasnya direset. */
            tinggiTeksMaks = 0;

            setNavHeight();
            setHeroHeight();
            syncIndicators();
            syncControlClearance();
        },
        { passive: true }
    );

    /*Navbar bisa berubah tinggi setelah
       script lain selesai, mis. saat gambar
       logo selesai dimuat. */
    window.addEventListener(
        'load',
        function () {
            setNavHeight();
            setHeroHeight();
            syncIndicators();
            syncControlClearance();
        }
    );

    if (document.fonts && document.fonts.ready) {
        document.fonts.ready.then(function () {
            setNavHeight();
            setHeroHeight();
            syncIndicators();
            syncControlClearance();
        });
    }

    setHeroHeight();
    syncIndicators();
    syncControlClearance();

    window.addEventListener(
        'resize',
        setHeroHeight,
        { passive: true }
    );

})();
