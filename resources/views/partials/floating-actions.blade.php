{{--
    | =====================================================
    | TOMBOL FLOATING + CHAT TRIGRISKA AI
    | =====================================================
    |
    | Satu tombol mengambang saja:
    |
    |  - Trigriska AI (kanan bawah)
    |    membuka panel chat dengan asisten AI
    |    sekolah. Robotnya tidur saat tidak
    |    dipakai dan bangun saat dipakai.
    |
    | Tombol WhatsApp Float DIHAPUS. Tautan
    | WhatsApp hanya tersedia di dalam pesan
    | (tombol "Hubungi WhatsApp").
    |
    | API key TIDAK pernah ada di halaman ini.
    | Semua panggilan ke AI lewat server
    | (POST /api/chat).
    |
    |====================================================----}}

@php
    /*
     | Nomor WhatsApp untuk tombol "Hubungi
     | WhatsApp" di dalam pesan.
     |
     |  1. Diambil dari Dashboard Admin (Pengaturan)
     |  2. Fallback ke config/trigriska.php
     |     (env TRIGRISKA_WA_NUMBER)
     */
    $waNomor = (string) config('trigriska.whatsapp_number');

    if (! empty($pengaturanSitus->whatsapp)) {
        $waNomor = preg_replace(
            '/\D/',
            '',
            (string) $pengaturanSitus->whatsapp
        );

        /* 08xx -> 628xx */
        if (str_starts_with($waNomor, '0')) {
            $waNomor = '62' . substr($waNomor, 1);
        }
    }

    $waUrl = 'https://wa.me/' . $waNomor . '?text=' . rawurlencode(
        'Halo SMK PGRI 3 Denpasar, saya ingin bertanya'
    );
@endphp

{{-- ========================= TRIGRISKA AI ========================= --}}

<button type="button"
        class="float-ai is-awake"
        id="trigriskaToggle"
        aria-label="Tanya Trigriska AI"
        aria-expanded="false"
        aria-controls="trigriskaPanel"
        data-sleep-after="30">

    {{-- Robot AI (SVG inline, tanpa shape latar) --}}
    <span class="float-ai-icon" aria-hidden="true">

        @include('partials.robot-ai', ['aiRobotId' => 'aiRobotBtn'])

    </span>

    {{-- Label (desktop) --}}
    <span class="float-ai-label" aria-hidden="true">
        Trigriska AI
    </span>

    {{-- Ikon tutup (saat panel terbuka) --}}
    <span class="float-ai-close" aria-hidden="true">
        <svg viewBox="0 0 24 24"
             xmlns="http://www.w3.org/2000/svg"
             focusable="false">
            <path fill="currentColor"
                  d="M6.4 5A1 1 0 0 0 5 6.4L10.6 12 5 17.6A1 1 0 1 0 6.4 19L12 13.4 17.6 19a1 1 0 0 0 1.4-1.4L13.4 12 19 6.4A1 1 0 0 0 17.6 5L12 10.6 6.4 5Z"/>
        </svg>
    </span>

</button>

{{-- Tooltip mobile (muncul 4 detik setelah halaman dimuat) --}}
<span class="float-ai-tip"
      id="trigriskaTip"
      role="tooltip"
      aria-hidden="true">
    Tanya Trigriska AI
</span>


{{-- ========================== PANEL CHAT ========================== --}}

<section class="ai-panel"
         id="trigriskaPanel"
         role="dialog"
         aria-modal="false"
         aria-labelledby="trigriskaTitle"
         data-trigriska-wa="{{ $waUrl }}"
         hidden>

    {{-- Header --}}
    <header class="ai-panel-head">

        <span class="ai-panel-avatar" aria-hidden="true">
            @include('partials.robot-ai', ['aiRobotId' => 'aiRobotHead'])
        </span>

        <div class="ai-panel-head-text">

            <h2 id="trigriskaTitle">
                Trigriska AI
            </h2>

            <p>
                Asisten AI SMK PGRI 3 Denpasar
            </p>

            <span class="ai-panel-status">
                <span class="ai-panel-status-dot"
                      aria-hidden="true"></span>
                Online
            </span>

        </div>

        <button type="button"
                class="ai-panel-new"
                data-trigriska-reset
                aria-label="Percakapan baru"
                title="Percakapan baru">
            <svg viewBox="0 0 24 24"
                 xmlns="http://www.w3.org/2000/svg"
                 aria-hidden="true"
                 focusable="false">
                <path fill="currentColor"
                      d="M12 5a7 7 0 1 1-6.3 4H3l3.6-3.6L10.2 9H7.9A5 5 0 1 0 12 7V5Z"/>
            </svg>
        </button>

        <button type="button"
                class="ai-panel-close"
                data-trigriska-close
                aria-label="Tutup percakapan">
            <svg viewBox="0 0 24 24"
                 xmlns="http://www.w3.org/2000/svg"
                 aria-hidden="true"
                 focusable="false">
                <path fill="currentColor"
                      d="M6.4 5A1 1 0 0 0 5 6.4L10.6 12 5 17.6A1 1 0 1 0 6.4 19L12 13.4 17.6 19a1 1 0 0 0 1.4-1.4L13.4 12 19 6.4A1 1 0 0 0 17.6 5L12 10.6 6.4 5Z"/>
            </svg>
        </button>

    </header>

    {{-- Daftar pesan --}}
    <div class="ai-panel-body"
         id="trigriskaMessages"
         role="log"
         aria-live="polite"
         aria-atomic="false"></div>

    {{-- Chip pertanyaan cepat --}}
    <div class="ai-panel-chips"
         id="trigriskaChips"></div>

    {{-- Input --}}
    <form class="ai-panel-form"
          id="trigriskaForm">

        <label class="visually-hidden"
               for="trigriskaInput">
            Tulis pertanyaan
        </label>

        <textarea id="trigriskaInput"
                  class="ai-panel-input"
                  rows="1"
                  maxlength="500"
                  placeholder="Tanya apa saja..."
                  autocomplete="off"></textarea>

        <button type="submit"
                class="ai-panel-send"
                data-trigriska-send
                aria-label="Kirim pesan"
                disabled>

            <svg viewBox="0 0 24 24"
                 xmlns="http://www.w3.org/2000/svg"
                 aria-hidden="true"
                 focusable="false">
                <path fill="currentColor"
                      d="M3.4 20.4 21 12 3.4 3.6 3.4 10l12.6 2-12.6 2v6.4Z"/>
            </svg>

        </button>

    </form>

    {{-- Disclaimer --}}
    <p class="ai-panel-note">
        Trigriska AI adalah asisten otomatis. Untuk data resmi,
        hubungi sekolah. Jangan kirim NIK atau password.
    </p>

</section>

{{--
    | Template robot untuk avatar di dalam gelembung
    | pesan (dibuat ulang oleh JavaScript).
    --}}
<template id="trigriskaRobotTemplate">
    @include('partials.robot-ai', ['aiRobotId' => 'aiRobotMsg'])
</template>
