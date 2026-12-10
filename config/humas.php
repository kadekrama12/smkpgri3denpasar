<?php

return [

    /*
    |--------------------------------------------------------------------------
    | BATASAN FILE
    |--------------------------------------------------------------------------
    |
    | Ukuran maksimal file (dalam KB).
    | 5120 KB = 5 MB.
    |
    */

    'max_kb' => 5120,

    /*
    |--------------------------------------------------------------------------
    | BATASAN LOGO MITRA
    |--------------------------------------------------------------------------
    |
    | 2048 KB = 2 MB.
    |
    */

    'logo_max_kb' => 2048,

    /*
    |--------------------------------------------------------------------------
    | FOLDER PENYIMPANAN
    |--------------------------------------------------------------------------
    */

    'folder' => 'humas',

    'folder_mitra' => 'partnership',

    'folder_prakerin' => 'prakerin',

    'folder_bkk' => 'bkk',

    /*
    |--------------------------------------------------------------------------
    | KATEGORI MITRA (SARAN)
    |--------------------------------------------------------------------------
    |
    | Dipakai sebagai saran (datalist) di form
    | admin. Admin tetap boleh mengetik kategori
    | lain.
    |
    */

    'kategori_mitra' => [
        'Hotel',
        'Restoran',
        'Dunia Usaha',
        'Industri',
        'Perguruan Tinggi',
        'Instansi Pemerintah',
    ],

    /*
    |--------------------------------------------------------------------------
    | BKK - TIPE KERJA & JURUSAN
    |--------------------------------------------------------------------------
    */

    'tipe_kerja' => [
        'Full Time',
        'Part Time',
        'Magang',
        'Kontrak',
        'Freelance',
    ],

    'jurusan' => [
        'Perhotelan',
        'Kuliner',
        'Umum',
    ],

    /*
    |--------------------------------------------------------------------------
    | BKK - PILIHAN IKON FUNGSI
    |--------------------------------------------------------------------------
    */

    'ikon_fungsi' => [
        'bi-people-fill' => 'Penyaluran',
        'bi-mortarboard-fill' => 'Pelatihan',
        'bi-database-fill' => 'Database',
        'bi-briefcase-fill' => 'Lowongan',
        'bi-graph-up-arrow' => 'Karier',
        'bi-award-fill' => 'Prestasi',
        'bi-building' => 'Perusahaan',
        'bi-lightbulb-fill' => 'Wirausaha',
    ],

    /*
    |--------------------------------------------------------------------------
    | TIPE DOKUMEN PRAKERIN
    |--------------------------------------------------------------------------
    |
    | File yang boleh diunggah: PDF, DOC, DOCX.
    |
    */

    'dokumen_mimes' => 'pdf,doc,docx',

    'dokumen_mimetypes' => [
        'application/pdf',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/octet-stream',
    ],

    /*
    |--------------------------------------------------------------------------
    | TENTANGAN URL LAMA (REDIRECT 301)
    |--------------------------------------------------------------------------
    */

    'redirect_alumni' => [
        'dari' => '/alumni',
        'ke' => '/humas/alumni',
    ],

];
