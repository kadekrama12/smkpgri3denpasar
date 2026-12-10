document.addEventListener('DOMContentLoaded', function () {

    const navbar =
        document.querySelector('.navbar');


    window.addEventListener('scroll', function () {

        if (window.scrollY > 50) {

            navbar.classList.add('scrolled');

        } else {

            navbar.classList.remove('scrolled');

        }

    });


    /*
    |--------------------------------------------------------------------------
    | Tutup navbar mobile setelah menu diklik
    |--------------------------------------------------------------------------
    |
    | PENTING: toggle dropdown (mis. "Tentang")
    | juga memakai class .nav-link, sehingga
    | ikut terpilih bila selector terlalu luas.
    | Kalau ikut, klik toggle akan menutup
    | seluruh hamburger DAN membuka submenu
    | sekaligus, sehingga submenu tidak pernah
    | terlihat. Jadi toggle dikecualikan.
    |
    */

    const navbarCollapse =
        document.querySelector('#mainNavbar');

    const navLinks =
        document.querySelectorAll(
            '.navbar .nav-link:not(.dropdown-toggle)'
        );


    navLinks.forEach(function (link) {

        link.addEventListener('click', function () {

            /*
             | Yang diklik harus benar-benar
             | link navigasi, bukan elemen
             | lain yang hanya memakai
             | class .nav-link.
            */
            if (
                !link.matches('a[href]') ||
                link.getAttribute('href') === '#'
            ) {
                return;
            }

            if (
                navbarCollapse &&
                navbarCollapse.classList.contains('show')
            ) {

                const collapse =
                    bootstrap.Collapse
                        .getInstance(navbarCollapse);

                if (collapse) {
                    collapse.hide();
                }

            }

        });

    });


    /*
    |--------------------------------------------------------------------------
    | Tutup navbar ketika klik di luar area menu
    |--------------------------------------------------------------------------
    |
    | Dipisah dari loop di atas karena harus
    | menutup menu HANYA saat collapsed, dan
    | tidak boleh berjalan di desktop.
    |
    */

    document.addEventListener(
        'click',
        function (event) {

            if (!navbarCollapse) {
                return;
            }

            /* Hanya relevan di mode hamburger */
            if (
                !navbarCollapse.classList.contains(
                    'show'
                )
            ) {
                return;
            }

            /* Jangan tutup kalau klik di dalam navbar */
            if (
                navbar.contains(event.target)
            ) {
                return;
            }

            const collapse =
                bootstrap.Collapse.getInstance(
                    navbarCollapse
                );

            if (collapse) {
                collapse.hide();
            }

        }
    );


    /*
    |--------------------------------------------------------------------------
    | Escape menutup menu
    |--------------------------------------------------------------------------
    */

    document.addEventListener(
        'keydown',
        function (event) {

            if (event.key !== 'Escape') {
                return;
            }

            if (
                !navbarCollapse ||
                !navbarCollapse.classList.contains('show')
            ) {
                return;
            }

            const collapse =
                bootstrap.Collapse.getInstance(
                    navbarCollapse
                );

            if (collapse) {
                collapse.hide();
            }

        }
    );


    /*
    |--------------------------------------------------------------------------
    | ANIMASI SCROLL DUA ARAH
    |--------------------------------------------------------------------------
    |
    | Berbeda dari versi sebelumnya yang
    | sekali tampil lalu berhenti, di sini
    | elemen dismantled lagi saat keluar
    | viewport ke atas, sehingga animasi
    | bisa terulang saat user scroll naik.
    |
    | Arah animasi mengikuti arah scroll:
    |   ke bawah -> masuk dari bawah
    |   ke atas  -> masuk dari atas
    |
    */

    const reducedMotion =
        window.matchMedia(
            '(prefers-reduced-motion: reduce)'
        ).matches;

    let scrollDirection = 'down';
    let lastScrollY = window.scrollY;


    /*
    |--------------------------------------------------------------------------
    | TOMBOL LIKE BERITA
    |--------------------------------------------------------------------------
    |
    | Kirim POST lewat fetch, lalu perbarui
    | angka dan ikon di tempat tanpa
    | memuat ulang halaman.
    |
    */

    document.querySelectorAll(
        '[data-like-button]'
    ).forEach(function (tombol) {

        tombol.addEventListener(
            'click',
            async function () {

                if (tombol.classList.contains('is-busy')) {
                    return;
                }

                tombol.classList.add('is-busy');

                try {

                    const token =
                        document.querySelector(
                            'meta[name="csrf-token"]'
                        );

                    const kirim = await fetch(
                        tombol.dataset.url,
                        {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN':
                                    token ? token.content : '',
                                'X-Requested-With':
                                    'XMLHttpRequest',
                                'Accept':
                                    'application/json',
                            },
                        }
                    );

                    const data = await kirim.json();

                    const angka = tombol.querySelector(
                        '[data-like-count]'
                    );

                    const label = tombol.querySelector(
                        '[data-like-label]'
                    );

                    const ikon =
                        tombol.querySelector('i');

                    if (angka) {
                        angka.textContent =
                            data.jumlah.toLocaleString('id-ID');
                    }

                    if (data.sudah_like) {
                        tombol.classList.add('is-liked');
                        tombol.setAttribute('aria-pressed', 'true');

                        if (label) {
                            label.textContent = 'Disukai';
                        }

                        if (ikon) {
                            ikon.className = 'bi bi-heart-fill';
                        }
                    } else {
                        tombol.classList.remove('is-liked');
                        tombol.setAttribute('aria-pressed', 'false');

                        if (label) {
                            label.textContent = 'Sukai';
                        }

                        if (ikon) {
                            ikon.className = 'bi bi-heart';
                        }
                    }

                } catch (error) {
                    window.alert('Gagal menyimpan. Coba lagi.');
                }

                tombol.classList.remove('is-busy');

            }
        );

    });

    const revealTargets =
        document.querySelectorAll(
            '[data-reveal],' +
            '.section-title,' +
            '.section-label,' +
            '.section-description,' +
            '.program-card,' +
            '.advantage-card,' +
            '.news-card,' +
            '.stat-item,' +
            '.gallery-item,' +
            '.timeline-item,' +
            '.empty-state,' +
            '.major-check-list > div'
        );

    /*
     | Pasang class awal sesuai arah
     | scroll saat elemen pertama kali
     | dilihat.
    */
    function markDirection(el) {
        el.classList.toggle(
            'is-up',
            scrollDirection === 'up'
        );
    }

    if (reducedMotion || !('IntersectionObserver' in window)) {

        /*
         | Pengguna meminta pengurangan
         | animasi: semua konten langsung
         | ditampilkan tanpa transisi.
        */
        revealTargets.forEach(function (el) {
            el.classList.add('is-visible');
        });

    } else {

        revealTargets.forEach(function (el) {
            el.classList.add('reveal');
        });

        /*
         | Stagger: elemen di dalam satu
         | baris muncul sedikit bergantian.
        */
        revealTargets.forEach(function (el) {
            const siblings =
                el.parentElement
                    ? Array.from(
                        el.parentElement.children
                    )
                    : [];

            const index =
                siblings.indexOf(el);

            if (
                index > -1 &&
                siblings.length > 1 &&
                siblings.length <= 4
            ) {
                el.style.transitionDelay =
                    index * 90 + 'ms';
            }
        });

        const revealObserver =
            new IntersectionObserver(
                function (entries) {

                    entries.forEach(
                        function (entry) {

                            const el =
                                entry.target;

                            if (entry.isIntersecting) {

                                /*
                                 | Arah scroll bisa saja
                                 | berubah sejak elemen
                                 | terakhir terlihat,
                                 | jadi dihitung ulang
                                 | saat mau ditampilkan.
                                */
                                markDirection(el);

                                el.classList.add(
                                    'is-visible'
                                );

                                /*
                                 | Tandai sudah pernah
                                 | terlihat.
                                 |
                                 | Elemen yang sudah
                                 | ditampilkan TIDAK
                                 | boleh kembali
                                 | transparan, sehingga
                                 | konten di atas
                                 | viewport tetap
                                 | terlihat.
                                 */
                                el.setAttribute(
                                    'data-reveal-seen',
                                    '1'
                                );

                            }

                        }
                    );

                },
                {
                    threshold: 0.12,

                    /*
                     | Area bawah dipotong 60px
                     | supaya animasi dimulai
                     | sedikit sebelum elemen
                     | benar-benar di layar.
                    */
                    rootMargin:
                        '0px 0px -60px 0px'
                }
            );

        revealTargets.forEach(function (el) {
            revealObserver.observe(el);
        });

    }


    /*
    |--------------------------------------------------------------------------
    | PROGRESS BAR
    |--------------------------------------------------------------------------
    |
    | Tombol "kembali ke atas" DIHAPUS. Diganti
    | tombol WhatsApp di kanan bawah dan tombol
    | Trigriska AI di kiri bawah (lihat
    | partials/floating-actions.blade.php).
    |
    */

    let progressBar = null;

    if (!reducedMotion) {

        if (
            !document.querySelector(
                '.scroll-progress'
            )
        ) {
            const wrap =
                document.createElement('div');

            wrap.className = 'scroll-progress';

            wrap.innerHTML =
                '<div class="scroll-progress-bar"></div>';

            document.body.appendChild(wrap);
        }

        progressBar = document.querySelector(
            '.scroll-progress-bar'
        );

    }


    let ticking = false;

    function onScroll() {

        const y = window.scrollY;

        /* Deteksi arah scroll */
        if (y > lastScrollY + 4) {
            scrollDirection = 'down';
        } else if (y < lastScrollY - 4) {
            scrollDirection = 'up';
        }

        lastScrollY = y;

        if (progressBar) {
            const tinggi =
                document.documentElement
                    .scrollHeight -
                window.innerHeight;

            const persen =
                tinggi > 0
                    ? (y / tinggi) * 100
                    : 0;

            progressBar.style.width =
                Math.min(100, persen) + '%';
        }

        /*
         | Tombol kembali ke atas sudah dihapus,
         | digantikan tombol WhatsApp + Trigriska AI.
         */
        ticking = false;

    }

    window.addEventListener(
        'scroll',
        function () {

            if (!ticking) {
                ticking = true;

                window.requestAnimationFrame(
                    onScroll
                );

            }

        },
        { passive: true }
    );

    /*
    |--------------------------------------------------------------------------
    | PARALLAX GAMBAR HERO
    |--------------------------------------------------------------------------
    |
    | Skala dan pergeseran digabung dalam
    | satu transform supaya tidak saling
    | menimpa.
    |
    | Arah ke atas (nilai negatif) dipilih
    | agar foto bergerak lebih lambat dari
    | halaman dan tidak memperlihatkan
    | celah di bagian atas.
    |
    */

    /*
    |--------------------------------------------------------------------------
    | SLIDER GALERI
    |--------------------------------------------------------------------------
    |
    | Memakai scroll-snap native browser.
    | Hanya butuh logika panah, titik
    | indikator, dan.disable panah saat
    | sudah di ujung.
    |
    | Cocok untuk foto berjumlah banyak
    | karena tidak memuat semua gambar
    | sekaligus di layout.
    |
    */

    document.querySelectorAll(
        '[data-gallery-slider]'
    ).forEach(function (slider) {

        let galleryTicking = false;

        const track =
            slider.querySelector(
                '[data-gallery-track]'
            );

        const prevBtn =
            slider.querySelector(
                '[data-gallery-prev]'
            );

        const nextBtn =
            slider.querySelector(
                '[data-gallery-next]'
            );

        const dotsWrap =
            slider.querySelector(
                '[data-gallery-dots]'
            );

        if (!track) {
            return;
        }

        const slides =
            Array.from(
                track.querySelectorAll(
                    '.gallery-slide'
                )
            );

        if (slides.length < 2) {

            /* Tombol dan titik tidak perlu
               kalau hanya ada satu foto */
            if (prevBtn) prevBtn.remove();
            if (nextBtn) nextBtn.remove();
            if (dotsWrap) dotsWrap.remove();

            return;
        }


        /* Jarak scroll satu slide */
        const step = function () {
            const first = slides[0];

            if (!first) {
                return 300;
            }

            const gap =
                parseFloat(
                    getComputedStyle(track)
                        .columnGap
                ) || 18;

            return first.getBoundingClientRect()
                .width + gap;
        };


        /* Jarak scroll untuk satu halaman */
        const page = function () {
            return track.clientWidth * 0.8;
        };


        const atStart = function () {
            return track.scrollLeft <= 2;
        };

        const atEnd = function () {
            return (
                track.scrollLeft >=
                track.scrollWidth -
                    track.clientWidth - 2
            );
        };


        /* Sinkronkan tampilan tombol */
        const syncArrows = function () {
            if (prevBtn) {
                prevBtn.classList.toggle(
                    'is-disabled',
                    atStart()
                );
            }

            if (nextBtn) {
                nextBtn.classList.toggle(
                    'is-disabled',
                    atEnd()
                );
            }
        };


        /* Buat titik indikator */
        if (dotsWrap) {

            slides.forEach(function (_, i) {

                const dot =
                    document.createElement('button');

                dot.type = 'button';
                dot.setAttribute(
                    'aria-label',
                    'Foto ke-' + (i + 1)
                );

                dot.addEventListener(
                    'click',
                    function () {
                        track.scrollTo({
                            left: i * step(),
                            behavior: 'smooth'
                        });
                    }
                );

                dotsWrap.appendChild(dot);

            });

        }

        const dots = dotsWrap
            ? Array.from(
                dotsWrap.querySelectorAll('button')
            )
            : [];


        /* Tandai titik sesuai posisi scroll */
        const syncDots = function () {
            if (!dots.length) {
                return;
            }

            const now =
                Math.round(
                    track.scrollLeft / step()
                );

            dots.forEach(function (dot, i) {
                dot.classList.toggle(
                    'is-active',
                    i === now
                );
            });
        };


        const onScroll = function () {
            syncArrows();
            syncDots();
        };


        if (prevBtn) {
            prevBtn.addEventListener(
                'click',
                function () {
                    track.scrollBy({
                        left: -page(),
                        behavior: 'smooth'
                    });
                }
            );
        }

        if (nextBtn) {
            nextBtn.addEventListener(
                'click',
                function () {
                    track.scrollBy({
                        left: page(),
                        behavior: 'smooth'
                    });
                }
            );
        }

        track.addEventListener(
            'scroll',
            function () {
                if (!galleryTicking) {
                    galleryTicking = true;

                    window.requestAnimationFrame(
                        function () {
                            onScroll();
                            galleryTicking = false;
                        }
                    );
                }
            },
            { passive: true }
        );

        window.addEventListener(
            'resize',
            function () {
                syncArrows();
                syncDots();
            }
        );

        onScroll();

    });


    /*
    |--------------------------------------------------------------------------
    | SLIDER PARTNERSHIP
    |--------------------------------------------------------------------------
    |
    | MARQUEE PARTNERSHIP
    |--------------------------------------------------------------------------
    |
    | Tombol panah sudah dihapus.
    | Sekarang logo berjalan sendiri dari
    | kanan ke kiri memakai animasi CSS,
    | sehingga tidak perlu JavaScript.
    |
    */

    /*
    |--------------------------------------------------------------------------
    | PARALLAX GAMBAR HERO - DIHAPUS
    |--------------------------------------------------------------------------
    |
    | Gambar hero tidak lagi digeser saat
    | scroll. Dahulu transform-nya diubah
    | jadi scale(1.08) translate3d(0, -60px).
    |
    | Sekarang gambar & teks bergerak normal
    | bersama halaman.
    |
    */




    /*
    |--------------------------------------------------------------------------
    | SLIDER FOTO PROGRAM
    |--------------------------------------------------------------------------
    */

    document.querySelectorAll(
        '[data-program-slider]'
    ).forEach(function (wrap) {

        let fotoTicking = false;

        const track =
            wrap.querySelector(
                '[data-program-track]'
            );

        const prevBtn =
            wrap.querySelector(
                '[data-program-prev]'
            );

        const nextBtn =
            wrap.querySelector(
                '[data-program-next]'
            );

        const counter =
            wrap.querySelector(
                '[data-program-counter]'
            );

        if (!track) {
            return;
        }

        const total =
            track.querySelectorAll(
                '.program-photo-item'
            ).length;

        if (total < 2) {
            return;
        }

        let index = 0;


        const geserKe = function (nomor) {
            index = Math.max(
                0,
                Math.min(nomor, total - 1)
            );

            track.scrollTo({
                left: index * track.clientWidth,
                behavior: 'smooth'
            });
        };


        const sync = function () {
            index = Math.round(
                track.scrollLeft / track.clientWidth
            );

            index = Math.max(
                0,
                Math.min(index, total - 1)
            );

            if (prevBtn) {
                prevBtn.classList.toggle(
                    'is-disabled',
                    index <= 0
                );
            }

            if (nextBtn) {
                nextBtn.classList.toggle(
                    'is-disabled',
                    index >= total - 1
                );
            }

            if (counter) {
                counter.textContent =
                    (index + 1) + ' / ' + total;
            }
        };


        if (prevBtn) {
            prevBtn.addEventListener(
                'click',
                function () {
                    geserKe(index - 1);
                }
            );
        }

        if (nextBtn) {
            nextBtn.addEventListener(
                'click',
                function () {
                    geserKe(index + 1);
                }
            );
        }

        track.addEventListener(
            'scroll',
            function () {
                if (!fotoTicking) {
                    fotoTicking = true;

                    window.requestAnimationFrame(
                        function () {
                            sync();
                            fotoTicking = false;
                        }
                    );
                }
            },
            { passive: true }
        );

        window.addEventListener(
            'resize',
            sync
        );

        sync();

    });

});
/* =====================================================
   UNIFORM SLIDER
===================================================== */

/* =====================================================
   CAROUSEL TEKS - TOMBOL HUBUNGI KAMI
   ===================================================== */

document.addEventListener('DOMContentLoaded', function () {

    const ctaButton =
        document.querySelector(
            '.nav-cta-carousel'
        );


    if (!ctaButton) {
        return;
    }


    const ctaSlides =
        Array.from(
            ctaButton.querySelectorAll(
                '.nav-cta-slide'
            )
        );


    if (ctaSlides.length < 2) {
        return;
    }


    /* Jeda sebelum teks berganti (ms) */

    const CTA_INTERVAL = 2600;

    /* Durasi transisi (ms) */

    const CTA_TRANSITION = 450;

    let ctaIndex = 0;

    let ctaTimer = null;


    function rotateCta() {

        const current =
            ctaSlides[ctaIndex];

        const next =
            ctaSlides[
                (ctaIndex + 1) %
                ctaSlides.length
            ];


        /* Teks lama keluar ke atas */

        current.classList.remove(
            'is-active'
        );

        current.classList.add(
            'is-leaving'
        );


        /* Teks baru masuk dari bawah */

        next.classList.remove(
            'is-leaving'
        );

        next.classList.add(
            'is-active'
        );


        setTimeout(function () {

            current.classList.remove(
                'is-leaving'
            );

        }, CTA_TRANSITION);


        ctaIndex =
            (ctaIndex + 1) %
            ctaSlides.length;

    }


    function startCta() {

        clearInterval(ctaTimer);

        ctaTimer =
            setInterval(
                rotateCta,
                CTA_INTERVAL
            );

    }


    function stopCta() {

        clearInterval(ctaTimer);

    }


    /* Jeda saat kursor di atas tombol */

    ctaButton.addEventListener(
        'mouseenter',
        stopCta
    );


    /* Lanjutkan lagi setelah kursorAway */

    ctaButton.addEventListener(
        'mouseleave',
        startCta
    );


    /* Jangan jalan saat tab tidak terlihat */

    document.addEventListener(
        'visibilitychange',
        function () {

            if (document.hidden) {
                stopCta();
            } else {
                startCta();
            }

        }
    );


    startCta();

});


/*
 | Data seragam dikirim dari server melalui
 | tag <script id="uniformData"> di blade.
 | Bila tag tidak ada (misalnya script ini
 | dipakai halaman lain), dipakai data
 | cadangan agar slider tidak error.
 */
const fallbackUniformData = [

    {
        day: 'SENIN',
        number: '01',
        title: 'Seragam Senin',
        image: '/assets/images/uniform/senin.jpeg',
        description:
            'Seragam formal sekolah yang digunakan pada hari Senin.'
    },

];

const uniformDataEl =
    document.getElementById('uniformData');


const uniformData =
    uniformDataEl
        ? JSON.parse(uniformDataEl.textContent)
        : fallbackUniformData;


let currentUniform = 0;


const uniformImage =
    document.getElementById('uniformImage');

const uniformDay =
    document.getElementById('uniformDay');

const uniformDayNumber =
    document.getElementById('uniformDayNumber');

const uniformTitle =
    document.getElementById('uniformTitle');

const uniformDescription =
    document.getElementById('uniformDescription');

const uniformButtons =
    document.querySelectorAll('.uniform-day-btn');

const uniformPrev =
    document.getElementById('uniformPrev');

const uniformNext =
    document.getElementById('uniformNext');


/*
 | Rasio frame foto dikendalikan oleh CSS
 | (uniform-fix.css):
 |   desktop  4 / 5
 |   mobile   3 / 4
 |
 | Script ini TIDAK lagi overriding
 | aspect-ratio dengan rasio foto asli,
 | karena foto seragam berorientasi
 | portrait sehingga frame jadi sangat
 | tinggi (800px+) dan section memenuhi
 | layar.
 |
 | Yang dilakukan script ini hanya:
 |  - memastikan gambar memakai object-fit
 |    cover + object-position center top
 |    supaya wajah siswa tetap terlihat
 |  - memberi tahu browser ukuran gambar
 |    asli untuk mencegah layout shift.
 */
(function setUniformRatio() {

    if (!uniformImage) {
        return;
    }

    const wrapper =
        document.querySelector(
            '.uniform-image-wrapper'
        );

    if (!wrapper) {
        return;
    }

    /*
     | Rasio asli foto disimpan sebagai
     | atribut data, bukan dipakai untuk
     | mengatur tinggi frame.
     */
    function catatRasio() {

        const w = uniformImage.naturalWidth;
        const h = uniformImage.naturalHeight;

        if (!w || !h) {
            return;
        }

        wrapper.dataset.rasio =
            String((w / h).toFixed(3));
    }

    if (uniformImage.complete) {
        catatRasio();
    } else {
        uniformImage.addEventListener(
            'load',
            catatRasio,
            { once: true }
        );
    }

})();


/*
 | LATAR KABUR FOTO SERAGAM
 |
 | Foto seragam berorientasi potrait (2/3).
 | Supaya seluruh seragam (kepala sampai kaki)
 | terlihat utuh, fotenya memakai
 | object-fit: contain. Efeknya muncul ruang
 | kosong di kiri & kanan, dan ruang itu
 | ditutup oleh latar kabur (::before) yang
 | memakai foto yang sama.
 |
 | Variabel --uniform-bg diisi di sini dengan
 | URL foto yang SEDANG dimuat (currentSrc):
 |  - latar selalu sama dengan fotonya,
 |    termasuk saat slide berganti
 |  - tidak ada request gambar tambahan karena
 |    file yang sama sudah tersimpan di cache
 |    browser
 */
(function setUniformBackdrop() {

    if (!uniformImage) {
        return;
    }

    const wrapper =
        document.querySelector(
            '.uniform-image-wrapper'
        );

    if (!wrapper) {
        return;
    }

    function catatLatar() {

        const url =
            uniformImage.currentSrc
            || uniformImage.src;

        if (!url) {
            return;
        }

        wrapper.style.setProperty(
            '--uniform-bg',
            'url("' + url + '")'
        );

    }

    if (uniformImage.complete) {
        catatLatar();
    }

    uniformImage.addEventListener(
        'load',
        catatLatar
    );

})();


function changeUniform(index) {

    if (!uniformImage) {
        return;
    }


    currentUniform = index;


    const data =
        uniformData[currentUniform];


    uniformImage.classList.add('fade');


    setTimeout(function () {

        /*
         | Foto belum diunggah berarti
         | data.image bernilai null.
         | Kalau tetap di-set, URL-nya
         | jadi "null" dan muncul gambar
         | rusak. Biarkan foto yang lama.
         */
        if (data.image) {
            /*
             | <source> di dalam <picture> ikut
             | diperbarui supaya varian WebP
             | sesuai dengan hari yang dipilih.
             */
            const picture =
                uniformImage.parentElement;

            if (
                picture
                && picture.tagName === 'PICTURE'
            ) {
                const sources =
                    picture.querySelectorAll(
                        'source'
                    );

                const varian =
                    data.variants || {};

                sources.forEach(function (source) {
                    const media =
                        source.getAttribute('media') || '';

                    let kunci = null;

                    if (media.indexOf('1200') !== -1) {
                        kunci = 'desktop';
                    } else if (
                        media.indexOf('768') !== -1
                    ) {
                        kunci = 'tablet';
                    } else if (
                        media.indexOf('767') !== -1
                    ) {
                        kunci = 'mobile';
                    }

                    if (
                        kunci
                        && varian[kunci]
                    ) {
                        source.setAttribute(
                            'srcset',
                            varian[kunci]
                        );
                    }
                });
            }

            uniformImage.src = data.image;

            uniformImage.alt =
                `Seragam ${data.day} SMK PGRI 3 Denpasar`;

            /*
             | Titik fokus foto mengikuti slide
             | yang sedang aktif supaya wajah
             | siswa tidak terpotong.
             */
            uniformImage.style.objectPosition =
                data.object_position || 'center center';
        }

        uniformDay.textContent =
            data.day;

        uniformDayNumber.textContent =
            data.number;

        uniformTitle.textContent =
            data.title;

        uniformDescription.textContent =
            data.description;


        uniformButtons.forEach(function (button) {

            button.classList.remove('active');

        });


        if (uniformButtons[currentUniform]) {

            uniformButtons[currentUniform]
                .classList.add('active');

        }


        uniformImage.classList.remove('fade');

    }, 200);

}


/* DAY BUTTON */

uniformButtons.forEach(function (button) {

    button.addEventListener('click', function () {

        const index =
            parseInt(
                this.dataset.day
            );

        changeUniform(index);

    });

});


/* NEXT */

if (uniformNext) {

    uniformNext.addEventListener('click', function () {

        currentUniform++;

        if (currentUniform >= uniformData.length) {

            currentUniform = 0;

        }

        changeUniform(currentUniform);

    });

}


/* PREVIOUS */

if (uniformPrev) {

    uniformPrev.addEventListener('click', function () {

        currentUniform--;

        if (currentUniform < 0) {

            currentUniform =
                uniformData.length - 1;

        }

        changeUniform(currentUniform);

    });

}


/* =====================================================
   ANGKA STATISTIK BERHITUNG
   =====================================================
   | Angka naik dari 0 ke nilai tujuan saat
   | elemen masuk layar.
   |
   | Saat elemen keluar layar, angka
   | dikembalikan ke 0. Jadi animasi
   | terulang baik saat scroll ke bawah
   | maupun saat scroll ke atas.
   |
   | Teks asli disimpan lebih dulu supaya
   | format awal (mis. "1.000+") tetap
   | utuh kalau JavaScript tidak jalan.
   ===================================================== */

(function () {

    const targets =
        document.querySelectorAll(
            '[data-count-to]'
        );

    if (!targets.length) {
        return;
    }

    /* Simpan teks asli */
    targets.forEach(function (el) {
        el.dataset.countAsli =
            el.textContent.trim();
    });


    function formatAngka(
        nilai,
        pola,
        akhiran
    ) {
        let teks;

        if (pola === 'dot') {
            teks = nilai.toLocaleString('id-ID');
        } else {
            teks = String(nilai);
        }

        return teks + (akhiran || '');
    }


    function hitung(el) {
        const target =
            parseInt(el.dataset.countTo, 10) || 0;

        const pola =
            el.dataset.countSep || 'plain';

        const suffix =
            el.dataset.countSuffix || '';

        const durasi =
            parseInt(
                el.dataset.countDuration,
                10
            ) || 1600;

        const mulai = performance.now();

        function langkah(now) {
            /*
             | Easing EaseOutCubic: melambat
             | mendekati nilai akhir supaya
             | tidak terasa mendadak berhenti.
             */
            const waktu = Math.min(
                (now - mulai) / durasi,
                1
            );

            const eased =
                1 - Math.pow(1 - waktu, 3);

            const nilai = Math.round(
                eased * target
            );

            el.textContent = formatAngka(
                nilai,
                pola,
                suffix
            );

            if (waktu < 1) {
                requestAnimationFrame(langkah);
            }
        }

        requestAnimationFrame(langkah);
    }


    function reset(el) {
        el.textContent =
            el.dataset.countAsli;
    }


    if ('IntersectionObserver' in window) {

        const observer =
            new IntersectionObserver(
                function (entries) {

                    entries.forEach(
                        function (entry) {

                            if (entry.isIntersecting) {
                                hitung(entry.target);
                            } else {
                                /*
                                 | Dikembalikan ke 0 supaya
                                 | animasi terulang lagi
                                 | saat user scroll naik.
                                 */
                                reset(entry.target);
                            }

                        }
                    );

                },
                {
                    threshold: 0.35,
                }
            );

        targets.forEach(function (el) {
            observer.observe(el);
        });

        return;
    }

    /* Tanpa IntersectionObserver:
       tampilkan angka aslinya */
    targets.forEach(function (el) {
        reset(el);
    });

})();