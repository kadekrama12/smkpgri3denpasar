/*
 |--------------------------------------------------------------------------
 | MENU HAMBURGER (MOBILE & TABLET)
 |--------------------------------------------------------------------------
 |
 | Menambahkan perilaku yang tidak bisa
 | dilakukan murni dengan CSS:
 |
 | 1. ARIA
 |    - aria-expanded pada tombol hamburger
 |      berubah true/false.
 |    - aria-label berubah antara
 |      "Buka menu navigasi" dan
 |      "Tutup menu navigasi".
 |
 | 2. SCROLL LOCK
 |    - body diberi class .nav-menu-open
 |      supaya halaman di belakang tidak
 |      bisa digeser saat menu terbuka.
 |
 | 3. ACCORDION DROPDOWN
 |    - Di layar kecil, dropdown "Tentang"
 |      dan "Kesiswaan" jadi accordion:
 |      terbuka di dalam panel, bukan
 |      melayang.
 |    - Hanya satu dropdown boleh terbuka
 |      pada satu waktu.
 |
 | 4. MENUTUTUP OTOMATIS
 |    - Saat panel ditutup, semua dropdown
 |      ikut ditutup dan class
 |      .nav-menu-open dihapus dari body.
 |
 */

(function () {

    'use strict';

    const navbar =
        document.querySelector('.navbar');

    const toggler =
        document.querySelector('.navbar-toggler');

    const collapse =
        document.querySelector('#mainNavbar');

    if (!navbar || !toggler || !collapse) {
        return;
    }

    const LABEL_BUKA = 'Buka menu navigasi';
    const LABEL_TUTUP = 'Tutup menu navigasi';

    const isMobile = function () {
        return window.matchMedia(
            '(max-width: 1199.98px)'
        ).matches;
    };

    /* ---------- 1. ARIA + SCROLL LOCK ---------- */

    const syncAria = function () {

        const terbuka =
            collapse.classList.contains('show');

        toggler.setAttribute(
            'aria-expanded',
            terbuka ? 'true' : 'false'
        );

        toggler.setAttribute(
            'aria-label',
            terbuka ? LABEL_TUTUP : LABEL_BUKA
        );

        document.body.classList.toggle(
            'nav-menu-open',
            terbuka && isMobile()
        );

    };

    /*
     | Bootstrap menambah class .show dengan
     | urutan yang berbeda dari event
     | shown.bs.collapse (event-nya
     | ditembakkan sebelum class .show
     | selesai dipasang di semua browser).
     |
     | Observer dipakai supaya sinkronisasi
     | SELALU mencerminkan state sebenarnya,
     | apa pun urutannya.
     */
    const observer = new MutationObserver(
        function () {
            syncAria();
        }
    );

    observer.observe(collapse, {
        attributes: true,
        attributeFilter: ['class']
    });

    /* Jalankan tiap kali collapse berubah. */
    collapse.addEventListener(
        'show.bs.collapse',
        syncAria
    );

    collapse.addEventListener(
        'shown.bs.collapse',
        syncAria
    );

    collapse.addEventListener(
        'hide.bs.collapse',
        syncAria
    );

    collapse.addEventListener(
        'hidden.bs.collapse',
        function () {

            syncAria();

            /*
             | Pastikan dropdown ikut tertutup
             | supaya panel benar-benar bersih
             | saat dibuka lagi.
             */
            collapse.querySelectorAll(
                '.dropdown-menu.show'
            ).forEach(function (menu) {

                const toggle =
                    menu.parentElement
                        .querySelector(
                            '.dropdown-toggle'
                        );

                if (toggle) {
                    toggle.setAttribute(
                        'aria-expanded',
                        'false'
                    );
                }

                menu.classList.remove('show');

            });

        }
    );

    /* Set state awal */
    syncAria();

    /* ---------- 2. ACCORDION DROPDOWN ---------- */

    collapse.querySelectorAll(
        '.dropdown-toggle'
    ).forEach(function (toggle) {

        const parent =
            toggle.parentElement;

        const menu =
            parent.querySelector('.dropdown-menu');

        if (!menu) {
            return;
        }

        /*
         | Di layar kecil, dropdown diubah jadi
         | accordion murni.
         |
         | Atribut data-bs-toggle="dropdown"
         | DIHAPUS supaya Bootstrap tidak
         | ikut memproses klik (dan tidak
         | membuka dropdown melayang).
         |
         | Atribut aslinya disimpan supaya bisa
         | dikembalikan saat layar jadi desktop.
         */
        const togglesAsli =
            toggle.getAttribute('data-bs-toggle');

        const aktifkanAccordion = function () {

            if (toggle.getAttribute(
                'data-bs-toggle'
            ) === 'dropdown') {

                toggle.setAttribute(
                    'data-bs-toggle-original',
                    togglesAsli || 'dropdown'
                );

                toggle.removeAttribute('data-bs-toggle');
            }

        };

        const kembalikanDropdown = function () {

            const asli =
                toggle.getAttribute(
                    'data-bs-toggle-original'
                );

            if (asli) {
                toggle.setAttribute(
                    'data-bs-toggle',
                    asli
                );

                toggle.removeAttribute(
                    'data-bs-toggle-original'
                );
            }

        };

        if (isMobile()) {
            aktifkanAccordion();
        }

        toggle.addEventListener(
            'click',
            function (event) {

                /* Di desktop dropdown normal. */
                if (!isMobile()) {
                    return;
                }

                /*
                 | Cegah navigasi / perilaku lain.
                 */
                event.preventDefault();
                event.stopPropagation();

                const akanBuka =
                    !menu.classList.contains('show');

                /* Tutup dropdown lain */
                collapse.querySelectorAll(
                    '.dropdown-menu.show'
                ).forEach(function (lain) {

                    lain.classList.remove('show');

                    const t =
                        lain.parentElement
                            .querySelector(
                                '.dropdown-toggle'
                            );

                    if (t) {
                        t.setAttribute(
                            'aria-expanded',
                            'false'
                        );
                    }

                });

                if (akanBuka) {
                    menu.classList.add('show');
                    toggle.setAttribute(
                        'aria-expanded',
                        'true'
                    );
                } else {
                    menu.classList.remove('show');
                    toggle.setAttribute(
                        'aria-expanded',
                        'false'
                    );
                }

            }
        );

        /* Kembalikan perilaku Bootstrap saat
           layar jadi desktop. */
        window.addEventListener(
            'resize',
            function () {

                if (isMobile()) {
                    aktifkanAccordion();
                } else {
                    kembalikanDropdown();
                }

            },
            { passive: true }
        );

    });

    /* ---------- 3. JAGA STATE SAAT RESIZE ---------- */

    /*
     | Kalau layar diperbesar ke desktop
     | sementara menu masih terbuka, body
     | tidak boleh terkunci scroll.
     */
    window.addEventListener(
        'resize',
        function () {

            if (!isMobile()) {
                document.body.classList.remove(
                    'nav-menu-open'
                );
            }

            syncAria();

        },
        { passive: true }
    );

})();
