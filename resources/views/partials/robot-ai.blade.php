{{--
    | =====================================================
    | ROBOT TRIGRISKA AI (SVG INLINE)
    | =====================================================
    |
    | Kepala robot 3D bergaya Glossy Robot:
    |  - cangkang putih perak dengan gradasi + kilau
    |  - visor gelap seperti layar wajah
    |  - mata biru berhalo (glow)
    |  - bantalan gelap di sisi kepala
    |
    | Dibuat bercorak siswa SMK:
    |  -Bahu kemeja sekolah putih + kerah
    |  - Dasi merah
    |  - Leher & collar gelap ala robot
    |
    | HANYA KEPALA (bukan badan penuh) supaya
    | tetap terbaca di ukuran kecil.
    |
    | Bentuknya TIDAK memakai lingkaran latar.
    |
    | State:
    |  - .is-awake    : mata menyala terang
    |  - .is-sleeping : mata redup + "z z z" naik
    |
    | SVG murni (tanpa file gambar & tanpa library).
    |
    |====================================================----}}

@php
    $aiRobotId = $aiRobotId ?? 'aiRobotGrad';
@endphp

<svg class="ai-robot-svg"
     viewBox="0 0 128 128"
     xmlns="http://www.w3.org/2000/svg"
     aria-hidden="true"
     focusable="false">

    <defs>
        {{-- Cangkang kepala: putih perak glossy --}}
        <linearGradient id="{{ $aiRobotId }}Shell"
                        x1="0.15" y1="0" x2="0.85" y2="1">
            <stop offset="0%" stop-color="#e2faf0"></stop>
            <stop offset="42%" stop-color="#bdeee0"></stop>
            <stop offset="78%" stop-color="#7fd4c0"></stop>
            <stop offset="100%" stop-color="#43a892"></stop>
        </linearGradient>

        {{-- Visor / layar wajah --}}
        <linearGradient id="{{ $aiRobotId }}Visor"
                        x1="0" y1="0" x2="0.55" y2="1">
            <stop offset="0%" stop-color="#154a53"></stop>
            <stop offset="45%" stop-color="#0b2f38"></stop>
            <stop offset="100%" stop-color="#062026"></stop>
        </linearGradient>

        {{-- Mata biru menyala --}}
        <radialGradient id="{{ $aiRobotId }}Eye"
                        cx="42%" cy="36%" r="70%">
            <stop offset="0%" stop-color="#e6fdff"></stop>
            <stop offset="38%" stop-color="#3fdcee"></stop>
            <stop offset="78%" stop-color="#0fa7c4"></stop>
            <stop offset="100%" stop-color="#06718c"></stop>
        </radialGradient>

        {{-- Bantalan samping kepala --}}
        <linearGradient id="{{ $aiRobotId }}Pad"
                        x1="0" y1="0" x2="0" y2="1">
            <stop offset="0%" stop-color="#3d9c8c"></stop>
            <stop offset="100%" stop-color="#1c5e54"></stop>
        </linearGradient>

        {{-- Leher --}}
        <linearGradient id="{{ $aiRobotId }}Neck"
                        x1="0" y1="0" x2="0" y2="1">
            <stop offset="0%" stop-color="#3d9c8c"></stop>
            <stop offset="100%" stop-color="#1c5e54"></stop>
        </linearGradient>

        {{-- Kemeja sekolah --}}
        <linearGradient id="{{ $aiRobotId }}Shirt"
                        x1="0" y1="0" x2="0" y2="1">
            <stop offset="0%" stop-color="#e2faf0"></stop>
            <stop offset="100%" stop-color="#d9f1e9"></stop>
        </linearGradient>

        {{-- Dasi merah --}}
        <linearGradient id="{{ $aiRobotId }}Tie"
                        x1="0" y1="0" x2="1" y2="1">
            <stop offset="0%" stop-color="#f2707d"></stop>
            <stop offset="100%" stop-color="#c9384a"></stop>
        </linearGradient>

        {{-- Halo mata --}}
        <filter id="{{ $aiRobotId }}Glow"
                x="-70%" y="-70%" width="240%" height="240%">
            <feGaussianBlur stdDeviation="3.4" result="blur"></feGaussianBlur>
            <feMerge>
                <feMergeNode in="blur"></feMergeNode>
                <feMergeNode in="SourceGraphic"></feMergeNode>
            </feMerge>
        </filter>
    </defs>

    {{-- Bayangan di bawah --}}
    <ellipse class="ai-robot__shadow"
             cx="64" cy="123" rx="28" ry="4.5"
             fill="#0b1026" opacity=".14"></ellipse>

    {{-- Tangan kiri (sarung tangan robot) --}}
    <g class="ai-robot__hand ai-robot__hand--left">
        <circle cx="21" cy="104" r="8"
                fill="url(#{{ $aiRobotId }}Shell)"
                stroke="#43a892" stroke-width="1.4"></circle>
        <circle cx="18.5" cy="101" r="2.2"
                fill="#e2faf0" opacity=".9"></circle>
    </g>

    {{-- Tangan kanan --}}
    <g class="ai-robot__hand ai-robot__hand--right">
        <circle cx="107" cy="104" r="8"
                fill="url(#{{ $aiRobotId }}Shell)"
                stroke="#43a892" stroke-width="1.4"></circle>
        <circle cx="109.5" cy="101" r="2.2"
                fill="#e2faf0" opacity=".9"></circle>
    </g>

    {{-- Seragam siswa: bahu kemeja + dasi --}}
    <g class="ai-robot__body">

        {{-- Bahu + kemeja --}}
        <path d="M16 128c0-16 21-28 48-28s48 12 48 28z"
              fill="url(#{{ $aiRobotId }}Shirt)"></path>

        {{-- Kerah --}}
        <path d="M52 100l12 9-9 6-7-12zM76 100l-12 9 9 6 7-12z"
              fill="#fbfdff"></path>

        {{-- Simpul dasi --}}
        <path d="M60 109h8l-4 6z"
              fill="#e0525f"></path>

        {{-- Dasi --}}
        <path d="M64 114l-4 3 4 11 4-11z"
              fill="url(#{{ $aiRobotId }}Tie)"></path>

        {{-- Lipatan kemeja --}}
        <path d="M64 115v13"
              stroke="#c2e2d8" stroke-width="1.2"
              opacity=".9"></path>
    </g>

    {{-- Leher robot --}}
    <rect x="55" y="84" width="18" height="16" rx="8"
          fill="url(#{{ $aiRobotId }}Neck)"></rect>

    {{-- Kepala --}}
    <g class="ai-robot__head">

        {{-- Bantalan samping --}}
        <rect x="11" y="34" width="15" height="30" rx="7.5"
              fill="url(#{{ $aiRobotId }}Pad)"></rect>
        <rect x="102" y="34" width="15" height="30" rx="7.5"
              fill="url(#{{ $aiRobotId }}Pad)"></rect>

        {{-- Cangkang kepala --}}
        <rect x="19" y="8" width="90" height="82" rx="36"
              fill="url(#{{ $aiRobotId }}Shell)"></rect>

        {{-- Kilau cangkang --}}
        <ellipse cx="44" cy="24" rx="17" ry="9"
                 fill="#e2faf0" opacity=".85"
                 transform="rotate(-20 44 24)"></ellipse>

        {{-- Visor gelap --}}
        <rect x="29" y="25" width="70" height="50" rx="23"
              fill="url(#{{ $aiRobotId }}Visor)"></rect>

        {{-- Kilau visor --}}
        <path d="M36 32c10-6 34-7 50-2-16 2-38 3-50 2z"
              fill="#e2faf0" opacity=".10"></path>

        {{-- Mata menyala --}}
        <g class="ai-robot__eyes ai-robot__eyes--open"
           filter="url(#{{ $aiRobotId }}Glow)">
            <circle cx="52" cy="50" r="11"
                    fill="url(#{{ $aiRobotId }}Eye)"></circle>
            <circle cx="76" cy="50" r="11"
                    fill="url(#{{ $aiRobotId }}Eye)"></circle>
            <circle cx="55" cy="46" r="3.4"
                    fill="#e2faf0" opacity=".95"></circle>
            <circle cx="79" cy="46" r="3.4"
                    fill="#e2faf0" opacity=".95"></circle>
        </g>

        {{-- Mata redup (tidur) --}}
        <g class="ai-robot__eyes ai-robot__eyes--closed">
            <circle cx="52" cy="50" r="10"
                    fill="#0f7a8c" opacity=".45"></circle>
            <circle cx="76" cy="50" r="10"
                    fill="#0f7a8c" opacity=".45"></circle>
            <path d="M44 52c4 5 12 5 16 0"
                  fill="none"
                  stroke="#07505e" stroke-width="3"
                  stroke-linecap="round"></path>
            <path d="M68 52c4 5 12 5 16 0"
                  fill="none"
                  stroke="#07505e" stroke-width="3"
                  stroke-linecap="round"></path>
        </g>

        {{-- Mulut kecil --}}
        <path class="ai-robot__smile"
              d="M58 64c3 4 9 4 12 0"
              fill="none"
              stroke="#5fc8ff" stroke-width="2.6"
              stroke-linecap="round"></path>

        {{-- Bola bicara --}}
        <circle class="ai-robot__talk" cx="56" cy="73" r="2.1"
                fill="#5fc8ff" opacity=".85"></circle>
        <circle class="ai-robot__talk" cx="72" cy="73" r="2.1"
                fill="#5fc8ff" opacity=".85"></circle>
    </g>

    {{-- "z z z" saat tidur --}}
    <g class="ai-robot__zzz" fill="#5fb8ab">
        <text class="ai-robot__z ai-robot__z--1"
              x="98" y="26" font-size="15"
              font-weight="700">z</text>
        <text class="ai-robot__z ai-robot__z--2"
              x="108" y="16" font-size="19"
              font-weight="700">z</text>
        <text class="ai-robot__z ai-robot__z--3"
              x="118" y="5" font-size="23"
              font-weight="700">z</text>
    </g>

</svg>
