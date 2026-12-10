<?php

return [

    /*
    |--------------------------------------------------------------------------
    | BATASAN FILE
    |--------------------------------------------------------------------------
    |
    | Ukuran maksimal satu file PDF (dalam KB).
    | 5120 KB = 5 MB.
    |
    */

    'max_kb' => 5120,

    /*
    |--------------------------------------------------------------------------
    | FOLDER PENYIMPANAN
    |--------------------------------------------------------------------------
    |
    | File disimpan di storage/app/public/{folder}
    | lalu di-link ke public/storage/{folder}.
    |
    */

    'folder' => 'jadwal',

    /*
    |--------------------------------------------------------------------------
    | KATEGORI JADWAL
    |--------------------------------------------------------------------------
    |
    | Kunci dipakai di database (enum) dan
    | di query string halaman publik.
    |
    */

    'kategori' => [

        'kelas_x' => [
            'label' => 'Jadwal Kelas X',
            'ringkas' => 'Kelas X',
            'icon' => 'bi-mortarboard-fill',
            'badge' => 'primary',
        ],

        'kelas_xi' => [
            'label' => 'Jadwal Kelas XI',
            'ringkas' => 'Kelas XI',
            'icon' => 'bi-mortarboard-fill',
            'badge' => 'info',
        ],

        'kelas_xii' => [
            'label' => 'Jadwal Kelas XII',
            'ringkas' => 'Kelas XII',
            'icon' => 'bi-mortarboard-fill',
            'badge' => 'success',
        ],

        'praktik_perhotelan' => [
            'label' => 'Jadwal Praktik Jurusan Perhotelan',
            'ringkas' => 'Praktik Perhotelan',
            'icon' => 'bi-building-check',
            'badge' => 'warning',
        ],

        'praktik_kuliner' => [
            'label' => 'Jadwal Praktik Jurusan Kuliner',
            'ringkas' => 'Praktik Kuliner',
            'icon' => 'bi-cup-hot-fill',
            'badge' => 'danger',
        ],

    ],

];
