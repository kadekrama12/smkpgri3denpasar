/*
 |--------------------------------------------------------------------------
 | TRIGRISKA AI - FRONTEND
 |--------------------------------------------------------------------------
 |
 | Mengatur dua tombol mengambang + panel chat:
 |
 |  1. Tombol WhatsApp (kanan bawah)
 |  2. Tombol Trigriska AI (kiri bawah)
 |  3. Panel chat
 |
 | Robot AI punya 2 state:
 |
 |  - TERBANGUN: saat web berjalan dan pengunjung
 |              masih aktif (mouse bergerak, scroll,
 |              klik, ketik, sentuh), atau saat panel
 |              chat dibuka / sedang menjawab.
 |              Mata terbuka + berkedip, tangan
 |              melambai, suara lonceng ceria.
 |  - TIDUR    : saat tidak ada aktivitas selama
 |              30 detik (bisa diatur lewat
 |              data-sleep-after) atau saat tab
 |              ditinggalkan.
 |              Mata menutup, "z z z" naik, suara
 |              dengkuran halus.
 |
 | Semua panggilan ke AI lewat endpoint server:
 |     POST /api/chat  { messages: [...] }
 |
 | API key TIDAK ADA di file ini.
 |
 */

(function () {
    'use strict';

    const toggle = document.getElementById('trigriskaToggle');
    const panel = document.getElementById('trigriskaPanel');
    const list = document.getElementById('trigriskaMessages');
    const chips = document.getElementById('trigriskaChips');
    const form = document.getElementById('trigriskaForm');
    const input = document.getElementById('trigriskaInput');
    const sendBtn = document.querySelector('[data-trigriska-send]');
    const tip = document.getElementById('trigriskaTip');
    const robotTemplate = document.getElementById('trigriskaRobotTemplate');

    if (!toggle || !panel || !list || !form || !input) {
        return;
    }

    /* ---------- KONFIGURASI ---------- */

    const ENDPOINT = '/api/chat';
    const STORAGE_KEY = 'trigriska-chat';
    const MAKS_PESAN = 500;

    /*
     | Berapa detik tanpa aktivitas sebelum robot
     | tidur. Bisa diatur dari Blade lewat
     | atribut data-sleep-after (dalam detik).
     */
    const IDLE_SLEEP_MS = 30000;

    const idleSleepMs = (function () {
        const detik = parseInt(
            toggle.getAttribute('data-sleep-after') || '',
            10
        );

        return (Number.isFinite(detik) && detik > 0)
            ? detik * 1000
            : IDLE_SLEEP_MS;
    })();

    const PESAN_SAMBUTAN =
        'Hai, aku Trigriska AI, asisten AI SMK PGRI 3 Denpasar. '
        + 'Aku bisa bantu info syarat pendaftaran, biaya, jurusan, '
        + 'alamat, ekstrakurikuler, fasilitas, dan jam sekolah. '
        + 'Mau tanya apa?';

    const CHIP_AWAL = [
        'Syarat pendaftaran',
        'Biaya pendaftaran',
        'Jurusan yang tersedia',
        'Alamat sekolah',
        'Ekstrakurikuler',
        'Fasilitas',
        'Jam sekolah',
        'Hubungi sekolah'
    ];

    const PESAN_ERROR =
        'Maaf, Trigriska AI sedang sibuk. '
        + 'Silakan coba lagi atau hubungi kami lewat WhatsApp.';

    /* ---------- STATE ---------- */

    let riwayat = [];
    let sedangMengetik = false;
    let idleTimer = null;

    /* =====================================================
       SUARA ROBOT (Web Audio API - tanpa file audio)
       ===================================================== */

    const suara = {
        ctx: null,

        /* Audio context hanya boleh hidup setelah
           ada interaksi pengguna (kebijakan browser). */
        siap: function () {
            try {
                if (!this.ctx) {
                    const AudioCtx =
                        window.AudioContext ||
                        window.webkitAudioContext;

                    if (!AudioCtx) {
                        return false;
                    }

                    this.ctx = new AudioCtx();
                }

                if (this.ctx.state === 'suspended') {
                    this.ctx.resume();
                }

                return true;
            } catch (e) {
                return false;
            }
        },

        nada: function (frekuensi, durasi, jenis, jeda, volume) {
            if (!this.ctx) {
                return;
            }

            const mulai = this.ctx.currentTime + (jeda || 0);

            const osc = this.ctx.createOscillator();
            const gain = this.ctx.createGain();

            osc.type = jenis || 'sine';
            osc.frequency.setValueAtTime(
                frekuensi,
                mulai
            );

            gain.gain.setValueAtTime(0.0001, mulai);
            gain.gain.exponentialRampToValueAtTime(
                volume || 0.08,
                mulai + 0.02
            );
            gain.gain.exponentialRampToValueAtTime(
                0.0001,
                mulai + durasi
            );

            osc.connect(gain);
            gain.connect(this.ctx.destination);

            osc.start(mulai);
            osc.stop(mulai + durasi + 0.05);
        },

        /* Robot tidur: dengkuran "z z z" menurun. */
        tidur: function () {
            if (!this.siap()) {
                return;
            }

            this.nada(520, 0.26, 'sine', 0, 0.05);
            this.nada(430, 0.26, 'sine', 0.22, 0.045);
            this.nada(330, 0.34, 'sine', 0.44, 0.04);
        },

        /* Robot bangun: dua nada naik ceria. */
        bangun: function () {
            if (!this.siap()) {
                return;
            }

            this.nada(520, 0.12, 'triangle', 0, 0.07);
            this.nada(700, 0.12, 'triangle', 0.1, 0.07);
            this.nada(880, 0.2, 'triangle', 0.2, 0.06);
        },

        /* Pesan dikirim: bunyi "blip". */
        kirim: function () {
            if (!this.siap()) {
                return;
            }

            this.nada(660, 0.1, 'square', 0, 0.035);
        },

        /* Menjawab: bunyidigital ascending. */
        jawab: function () {
            if (!this.siap()) {
                return;
            }

            this.nada(740, 0.08, 'sine', 0, 0.04);
            this.nada(980, 0.12, 'sine', 0.08, 0.04);
        }
    };

    /* =====================================================
       STATE ROBOT (TIDUR / TERBANGUN)
       =====================================================

       | Robot TERBANGUN saat web berjalan dan
       | pengunjung masih aktif (mouse, scroll, klik,
       | ketik, sentuh).
       |
       | Robot TIDUR saat tidak ada aktivitas selama
       | idleSleepMs detik, atau saat tab ditinggalkan.
       |
       | Panel chat yang terbuka selalu membuat robot
       | tetap bangun.
    */

    let robotState = 'awake';

    const setRobotState = function (state) {
        const list = document.querySelectorAll(
            '.float-ai, .ai-panel-avatar, .ai-row__avatar'
        );

        list.forEach(function (el) {
            el.classList.remove('is-awake', 'is-sleeping');

            el.classList.add(
                state === 'awake' ? 'is-awake' : 'is-sleeping'
            );
        });

        robotState = state;

        document.body.classList.toggle(
            'ai-robot-tidur',
            state === 'sleeping'
        );
    };

    /* Hitung mundur tidur ulang setiap ada aktivitas. */
    const mulaiIdle = function () {
        if (idleTimer) {
            clearTimeout(idleTimer);
        }

        idleTimer = setTimeout(function () {
            tidurRobot();
        }, idleSleepMs);
    };

    /* Robot bangun. */
    const bangunRobot = function (denganSuara) {
        if (robotState === 'awake') {
            mulaiIdle();

            return;
        }

        setRobotState('awake');

        if (denganSuara !== false) {
            suara.bangun();
        }

        mulaiIdle();
    };

    /* Robot tidur. */
    const tidurRobot = function (denganSuara, paksa) {
        /* Jangan tidur selama chat masih dibuka. */
        if (! paksa && ! panel.hidden) {
            mulaiIdle();

            return;
        }

        if (robotState === 'sleeping') {
            return;
        }

        setRobotState('sleeping');

        if (denganSuara !== false) {
            suara.tidur();
        }
    };

    /* =====================================================
       UTILITAS
       ===================================================== */

    const escapeHtml = function (teks) {
        const div = document.createElement('div');

        div.textContent = String(teks == null ? '' : teks);

        return div.innerHTML;
    };

    /*
     | Teks jawaban boleh berisi tautan dan daftar
     | bernomor. Semua HTML dibersihkan lebih dulu
     | (XSS), baru link ditambahkan.
     */
    const formatJawaban = function (teks) {
        let html = escapeHtml(teks);

        html = html.replace(
            /(https?:\/\/[^\s<]+)/g,
            function (url) {
                return '<a href="' + url + '" target="_blank" '
                    + 'rel="noopener noreferrer">' + url + '</a>';
            }
        );

        const baris = html.split('\n');
        let dalamList = false;
        let out = '';

        baris.forEach(function (baris) {
            const cocok = baris.match(/^\s*(\d+)[.)]\s+(.*)$/);

            if (cocok) {
                if (!dalamList) {
                    out += '<ol>';
                    dalamList = true;
                }

                out += '<li>' + cocok[2] + '</li>';

                return;
            }

            if (dalamList) {
                out += '</ol>';
                dalamList = false;
            }

            if (baris.trim() === '') {
                out += '<br>';

                return;
            }

            out += baris + '<br>';
        });

        if (dalamList) {
            out += '</ol>';
        }

        return out;
    };

    const scrollKeBawah = function () {
        list.scrollTop = list.scrollHeight;
    };

    const waktuSekarang = function () {
        const d = new Date();

        const jam = ('0' + d.getHours()).slice(-2);
        const menit = ('0' + d.getMinutes()).slice(-2);

        return jam + '.' + menit;
    };

    const simpanRiwayat = function () {
        try {
            sessionStorage.setItem(
                STORAGE_KEY,
                JSON.stringify(riwayat)
            );
        } catch (e) {
            /* Storage penuh / diblokir -> abaikan. */
        }
    };

    const muatRiwayat = function () {
        try {
            const data = sessionStorage.getItem(STORAGE_KEY);

            if (!data) {
                return [];
            }

            const parsed = JSON.parse(data);

            if (!Array.isArray(parsed)) {
                return [];
            }

            return parsed
                .filter(function (p) {
                    return p && typeof p.content === 'string';
                })
                .map(function (p) {
                    return {
                        role: p.role === 'user' ? 'user' : 'assistant',
                        content: p.content
                    };
                });
        } catch (e) {
            return [];
        }
    };

    /* =====================================================
       TOMBOL WHATSAPP DI DALAM PESAN
       ===================================================== */

    const buatTombolWa = function (label) {
        const link = document.createElement('a');

        link.className = 'ai-msg-wa';

        /* Tautan WhatsApp diambil dari atribut data
           pada panel (dari nomor WhatsApp sekolah). */
        link.href = panel.getAttribute('data-trigriska-wa') || '#';

        link.target = '_blank';
        link.rel = 'noopener noreferrer';
        link.innerHTML =
            '<svg viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg" '
            + 'aria-hidden="true" focusable="false">'
            + '<path fill="currentColor" d="M16.04 3C8.9 3 3.2 8.7 3.2 '
            + '15.8c0 2.4.7 4.7 1.9 6.7L3 29l6.7-2.1c1.9 1.1 4.1 1.6 6.3 '
            + '1.6 7.1 0 12.8-5.7 12.8-12.8S23.1 3 16.04 3Zm0 23.2c-2 '
            + '0-3.9-.5-5.5-1.5l-.4-.2-3.9 1 1.1-3.8-.3-.4a10.1 10.1 0 '
            + '0 1-1.6-5.4c0-5.6 4.6-10.2 10.3-10.2 2.7 0 5.3 1.1 7.2 '
            + '3 1.9 1.9 3 4.5 3 7.2 0 5.6-4.5 10.3-10.2 10.3Zm5.6-7.7c'
            + '-.3-.2-1.9-.9-2.2-1s-.5-.2-.7.2-.8 1-.9 1.2-.3.2-.6.1a8.4 '
            + '8.4 0 0 1-2.5-1.5 9.3 9.3 0 0 1-1.7-2.1c-.2-.3 0-.5.1-.6l'
            + '.5-.6.3-.6c.1-.2 0-.4 0-.5l-.7-1.6c-.2-.4-.4-.4-.6-.4h-.5c'
            + '-.2 0-.5.1-.7.3s-.9.9-.9 2.2.9 2.5 1 2.7 1.8 3 4.5 4.1c.6'
            + '.3 1.1.4 1.5.5.6.2 1.2.2 1.6.1.5-.1 1.5-.6 1.7-1.2s.2-1.1'
            + '.1-1.2-.2-.2-.4-.3Z"/></svg> '
            + (label || 'Lanjut ke WhatsApp');

        return link;
    };

    /* =====================================================
       RENDER
       ===================================================== */

    /* Robot kecil untuk avatar di gelembung pesan. */
    const buatAvatarRobot = function () {
        const span = document.createElement('span');

        span.className = 'ai-row__avatar is-awake';

        span.setAttribute('aria-hidden', 'true');

        if (robotTemplate && robotTemplate.content) {
            const clone = robotTemplate.content.cloneNode(true);

            const svg = clone.querySelector('svg');

            if (svg) {
                svg.removeAttribute('id');
            }

            span.appendChild(clone);
        }

        return span;
    };

    const tambahPesan = function (role, teks, tanpaSimpan) {
        const row = document.createElement('div');

        row.className =
            role === 'user'
                ? 'ai-row ai-row--user'
                : 'ai-row';

        const bubble = document.createElement('div');

        bubble.className =
            role === 'user'
                ? 'ai-msg ai-msg--user'
                : 'ai-msg ai-msg--bot';

        bubble.innerHTML = formatJawaban(teks);

        if (
            role !== 'user'
            && /whatsapp|wa\.me/i.test(String(teks))
        ) {
            bubble.appendChild(buatTombolWa());
        }

        const time = document.createElement('span');

        time.className = 'ai-time';
        time.textContent = waktuSekarang();

        if (role === 'user') {
            row.appendChild(bubble);
            row.appendChild(time);
        } else {
            row.appendChild(buatAvatarRobot());
            row.appendChild(bubble);
            row.appendChild(time);
        }

        list.appendChild(row);

        scrollKeBawah();

        if (!tanpaSimpan) {
            riwayat.push({
                role: role === 'user' ? 'user' : 'assistant',
                content: teks
            });

            simpanRiwayat();
        }
    };

    const tambahPesanError = function (teks) {
        const row = document.createElement('div');

        row.className = 'ai-row';

        const bubble = document.createElement('div');

        bubble.className = 'ai-msg ai-msg--error';

        bubble.innerHTML = escapeHtml(teks);

        bubble.appendChild(buatTombolWa(' Hubungi WhatsApp'));

        const time = document.createElement('span');

        time.className = 'ai-time';
        time.textContent = waktuSekarang();

        row.appendChild(buatAvatarRobot());
        row.appendChild(bubble);
        row.appendChild(time);

        list.appendChild(row);

        scrollKeBawah();
    };

    const setRobotTalking = function (talking) {
        document.querySelectorAll(
            '.float-ai, .ai-panel-avatar, .ai-row__avatar'
        ).forEach(function (el) {
            el.classList.toggle('is-talking', !!talking);
        });
    };

    const tampilkanMengetik = function () {
        const row = document.createElement('div');

        row.className = 'ai-row';

        const el = document.createElement('div');

        el.className = 'ai-typing';
        el.id = 'trigriskaTyping';
        el.setAttribute(
            'aria-label',
            'Trigriska AI sedang mengetik'
        );

        el.innerHTML = '<span></span><span></span><span></span>';

        row.appendChild(buatAvatarRobot());
        row.appendChild(el);

        list.appendChild(row);

        setRobotTalking(true);

        scrollKeBawah();
    };

    const hapusMengetik = function () {
        const el = document.getElementById('trigriskaTyping');

        if (el && el.parentElement) {
            el.parentElement.remove();
        }

        setRobotTalking(false);
    };

    const renderChips = function (daftar) {
        chips.innerHTML = '';

        (daftar || []).forEach(function (teks) {
            const btn = document.createElement('button');

            btn.type = 'button';
            btn.className = 'ai-chip';
            btn.textContent = teks;

            btn.addEventListener('click', function () {
                kirim(teks);
            });

            chips.appendChild(btn);
        });
    };

    /* =====================================================
       JALAN PERCAKAPAN
       ===================================================== */

    const kirim = function (teks) {
        const pesan = String(teks || '').trim().slice(0, MAKS_PESAN);

        if (! pesan || sedangMengetik) {
            return;
        }

        tambahPesan('user', pesan);

        input.value = '';
        perbaruiTombol();

        chips.innerHTML = '';

        sedangMengetik = true;

        bangunRobot(false);

        suara.kirim();

        mulaiIdle();

        tampilkanMengetik();

        fetch(ENDPOINT, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                messages: riwayat.slice(-10)
            })
        })
            .then(function (respons) {
                return respons.json().catch(function () {
                    return { error: true, reply: PESAN_ERROR };
                });
            })
            .then(function (data) {
                hapusMengetik();

                sedangMengetik = false;

                var reply = data && data.reply ? data.reply : '';

                if (!reply || data.error) {
                    tambahPesanError(reply || PESAN_ERROR);

                    renderChips(CHIP_AWAL.slice(0, 3));

                    return;
                }

                suara.jawab();

                tambahPesan('bot', reply);

                renderChips(
                    (data && data.suggestions) && data.suggestions.length
                        ? data.suggestions
                        : []
                );
            })
            .catch(function () {
                hapusMengetik();

                sedangMengetik = false;

                tambahPesanError(PESAN_ERROR);

                renderChips(CHIP_AWAL.slice(0, 3));
            });
    };

    /* =====================================================
       BUKA / TUTUP
       ===================================================== */

    const bukaPanel = function () {
        panel.hidden = false;

        /* Tanda class supaya CSS bisa menyesuaikan
           (mis. menyembunyikan tombol robot saat
           panel memenuhi layar). */
        document.body.classList.add('ai-panel-open');

        toggle.classList.add('is-open');
        toggle.setAttribute('aria-expanded', 'true');
        toggle.setAttribute(
            'aria-label',
            'Tutup percakapan Trigriska AI'
        );

        bangunRobot();

        if (riwayat.length === 0) {
            /* Pesan sambutan ditampilkan saja, TIDAK
               ikut disimpan sebagai riwayat (bukan
               bagian dari percakapan dengan AI). */
            tambahPesan('assistant', PESAN_SAMBUTAN, true);
        } else {
            riwayat.forEach(function (pesan) {
                tambahPesan(pesan.role, pesan.content, true);
            });
        }

        /* Chip pertanyaan cepat selalu ada. */
        renderChips(CHIP_AWAL);

        scrollKeBawah();

        input.focus();

        mulaiIdle();
    };

    const tutupPanel = function () {
        panel.hidden = true;

        document.body.classList.remove('ai-panel-open');

        toggle.classList.remove('is-open');
        toggle.setAttribute('aria-expanded', 'false');
        toggle.setAttribute('aria-label', 'Tanya Trigriska AI');

        /*
         | Panel ditutup, tapi pengunjung masih di
         | website. Robot tetap bangun dan baru tidur
         | kalau tidak ada aktivitas.
         */
        bangunRobot(false);

        /* Fokus kembali ke tombol pemicu. */
        toggle.focus();
    };

    /* =====================================================
       EVENT
       ===================================================== */

    toggle.addEventListener('click', function () {
        suara.siap();

        if (panel.hidden) {
            bukaPanel();
        } else {
            tutupPanel();
        }
    });

    const tombolTutup = document.querySelector('[data-trigriska-close]');

    if (tombolTutup) {
        tombolTutup.addEventListener('click', tutupPanel);
    }

    const tombolReset = document.querySelector('[data-trigriska-reset]');

    if (tombolReset) {
        tombolReset.addEventListener('click', function () {
            riwayat = [];

            simpanRiwayat();

            list.innerHTML = '';

            tambahPesan('assistant', PESAN_SAMBUTAN, true);

            renderChips(CHIP_AWAL);

            bangunRobot();

            input.focus();

            mulaiIdle();
        });
    }

    /* Esc menutup panel */
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && !panel.hidden) {
            tutupPanel();
        }
    });

    /* Kirim */
    form.addEventListener('submit', function (event) {
        event.preventDefault();

        kirim(input.value);
    });

    /* Enter kirim, Shift+Enter baris baru */
    input.addEventListener('keydown', function (event) {
        if (event.key === 'Enter' && !event.shiftKey) {
            event.preventDefault();

            kirim(input.value);
        }
    });

    /* Tombol kirim nonaktif saat kosong */
    const perbaruiTombol = function () {
        if (sendBtn) {
            sendBtn.disabled = input.value.trim() === '';
        }
    };

    input.addEventListener('input', function () {
        perbaruiTombol();

        /* Auto grow maksimal 120px */
        input.style.height = 'auto';

        input.style.height =
            Math.min(input.scrollHeight, 120) + 'px';
    });

    /* Aktivitas di dalam kolom chat = robot tetap bangun */
    ['keydown', 'click', 'focus'].forEach(function (evt) {
        input.addEventListener(evt, function () {
            bangunRobot();

            mulaiIdle();
        });
    });

    /* =====================================================
       AKTIVITAS PENGUNJUNG (SELURUH HALAMAN)
       =====================================================

       | Robot bangun saat web berjalan & pengunjung
       | masih memakai halaman: mouse bergerak, scroll,
       | klik, ketik, atau sentuh.
       |
       | Semua kejadian dicatat 1x per detik supaya
       | timer tidur tidak di-reset terlalu sering.
    */

    let lastAktivitas = 0;

    const catatAktivitas = function () {
        const sekarang = Date.now();

        if (sekarang - lastAktivitas < 1000) {
            return;
        }

        lastAktivitas = sekarang;

        bangunRobot();
    };

    ['pointerdown', 'pointermove', 'keydown', 'scroll', 'wheel', 'touchstart'].forEach(function (evt) {
        document.addEventListener(evt, catatAktivitas, {
            passive: true
        });
    });

    /* Tab ditinggalkan -> robot langsung tidur.
       Balik ke tab -> robot bangun lagi. */
    document.addEventListener('visibilitychange', function () {
        if (document.hidden) {
            tidurRobot(false, true);
        } else {
            bangunRobot();
        }
    });

    /* =====================================================
       KEYBOARD VIRTUAL (MOBILE)
       =====================================================

       | Saat keyboard HP terbuka, tinggi area yang
       | terlihat mengecil, tapi "100dvh" tetap
       | memakai tinggi layar penuh. Akibatnya panel
       | chat terpotong dan input tertutup keyboard.
       |
       | Visual Viewport API memberi tinggi area yang
       | benar-benar terlihat, sehingga panel bisa
       | menyesuaikan: dinaikkan setinggi keyboard
       | dan tinggi panel dikurangi.
       */

    const updateViewport = function () {
        const vv = window.visualViewport;

        const tinggi = vv
            ? vv.height
            : window.innerHeight;

        const keyboard = vv
            ? Math.max(0, window.innerHeight - vv.height - vv.offsetTop)
            : 0;

        const root = document.documentElement;

        root.style.setProperty(
            '--ai-vh',
            Math.round(tinggi) + 'px'
        );

        root.style.setProperty(
            '--ai-kb',
            Math.round(keyboard) + 'px'
        );

        /* Geser ke pesan terbaru. */
        if (!panel.hidden) {
            scrollKeBawah();
        }
    };

    if (window.visualViewport) {
        window.visualViewport.addEventListener(
            'resize',
            updateViewport
        );

        window.visualViewport.addEventListener(
            'scroll',
            updateViewport
        );
    }

    window.addEventListener(
        'resize',
        updateViewport,
        { passive: true }
    );

    /* =====================================================
       AWAL
       ===================================================== */

    riwayat = muatRiwayat();

    perbaruiTombol();

    renderChips([]);

    /*
     | Web sedang berjalan -> robot dalam keadaan
     | TERBANGUN. Kalau pengunjung menganggur,
     | robot akan tidur sendiri.
     */
    setRobotState('awake');

    mulaiIdle();

    /*
     | Tooltip "Tanya Trigriska AI" muncul 4 detik
     | setelah halaman dimuat (khusus mobile).
     */
    if (tip && window.matchMedia('(max-width: 575.98px)').matches) {
        window.setTimeout(function () {
            tip.classList.add('is-visible');

            window.setTimeout(function () {
                tip.classList.remove('is-visible');
            }, 4000);
        }, 1200);
    }

    /* Audio baru boleh bunyi setelah pengguna
       berinteraksi dengan halaman. */
    ['pointerdown', 'keydown'].forEach(function (evt) {
        document.addEventListener(
            evt,
            function () {
                suara.siap();
            },
            { once: true, passive: true }
        );
    });

})();
