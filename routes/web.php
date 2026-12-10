<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\FasilitasController;
use App\Http\Controllers\KesiswaanController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BerandaController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\SchoolProfileController;
use App\Http\Controllers\Admin\HistoryController;
use App\Http\Controllers\Admin\VisionMissionController;
use App\Http\Controllers\Admin\ProgramKeahlianController;
use App\Http\Controllers\Admin\BeritaController as BeritaAdminController;
use App\Http\Controllers\Admin\KomentarController;
use App\Http\Controllers\Admin\FasilitasController as FasilitasAdminController;
use App\Http\Controllers\Admin\KesiswaanController as KesiswaanAdminController;
use App\Http\Controllers\Admin\GaleriController;
use App\Http\Controllers\Admin\AlumniController;
use App\Http\Controllers\Admin\PartnershipController;
use App\Http\Controllers\Admin\SeragamController;
use App\Http\Controllers\Admin\JadwalPelajaranController;
use App\Http\Controllers\Admin\PrakerinController;
use App\Http\Controllers\Admin\BkkController;
use App\Http\Controllers\Admin\AkunController;
use App\Http\Controllers\Admin\FiturAksesController;
use App\Http\Controllers\Admin\PengaturanController;
use App\Http\Controllers\KurikulumController;
use App\Http\Controllers\HumasController;


/*
|--------------------------------------------------------------------------
| AUTENTIKASI
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');


/*
|--------------------------------------------------------------------------
| ADMIN - WAJIB LOGIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'cek.akses:superadmin,admin,osis'])
    ->prefix('admin')
    ->group(function () {

        /*
        | UTAMA
        */
        Route::get('/dashboard', [
            DashboardController::class, 'index',
        ])->name('admin.dashboard');

        Route::get('/beranda', [
            BerandaController::class, 'index',
        ])->name('admin.beranda');


        /*
        | BERANDA - HERO SLIDER
        */
        Route::resource('/beranda/hero', HeroSlideController::class)
            ->names('admin.beranda.hero')
            ->except(['show']);

        Route::patch('/beranda/hero/{hero}/toggle', [
            HeroSlideController::class, 'toggle',
        ])->name('admin.beranda.hero.toggle');


        /*
        | BERANDA - PROFIL SINGKAT
        */
        Route::get('/beranda/profil', [
            SchoolProfileController::class, 'index',
        ])->name('admin.beranda.profil.index');

        Route::get('/beranda/profil/create', [
            SchoolProfileController::class, 'create',
        ])->name('admin.beranda.profil.create');

        Route::post('/beranda/profil', [
            SchoolProfileController::class, 'store',
        ])->name('admin.beranda.profil.store');

        Route::get('/beranda/profil/{profile}/edit', [
            SchoolProfileController::class, 'edit',
        ])->name('admin.beranda.profil.edit');

        Route::put('/beranda/profil/{profile}', [
            SchoolProfileController::class, 'update',
        ])->name('admin.beranda.profil.update');

        Route::delete('/beranda/profil/{profile}', [
            SchoolProfileController::class, 'destroy',
        ])->name('admin.beranda.profil.destroy');

        Route::patch('/beranda/profil/{profile}/toggle', [
            SchoolProfileController::class, 'toggle',
        ])->name('admin.beranda.profil.toggle');



        /*
        | KONTEN - SEJARAH SEKOLAH
        */
        Route::resource('/sejarah', HistoryController::class)
            ->parameters([
                'sejarah' => 'sejarah',
            ])
            ->names('admin.sejarah')
            ->except(['show']);

        Route::patch('/sejarah/{sejarah}/toggle', [
            HistoryController::class, 'toggle',
        ])->name('admin.sejarah.toggle');


        /*
        | KONTEN - VISI & MISI
        */
        Route::get('/visi-misi', [
            VisionMissionController::class, 'index',
        ])->name('admin.visi.index');

        Route::get('/visi-misi/edit', [
            VisionMissionController::class, 'edit',
        ])->name('admin.visi.edit');

        Route::put('/visi-misi', [
            VisionMissionController::class, 'update',
        ])->name('admin.visi.update');


        /*
        | PROGRAM KEAHLIAN
        */
        Route::resource('/program', ProgramKeahlianController::class)
            ->parameters([
                'program' => 'program',
            ])
            ->names('admin.program')
            ->except(['show']);

        Route::patch('/program/{program}/toggle', [
            ProgramKeahlianController::class, 'toggle',
        ])->name('admin.program.toggle');


        /*
        | INFORMASI - BERITA
        */
        Route::resource('/berita', BeritaAdminController::class)
            ->parameters([
                'berita' => 'berita',
            ])
            ->names('admin.berita')
            ->except(['show']);

        Route::patch('/berita/{berita}/toggle', [
            BeritaAdminController::class, 'toggle',
        ])->name('admin.berita.toggle');


        /*
        | INFORMASI - KOMENTAR BERITA
        |
        | Moderasi komentar: ubah isi,
        | sembunyikan, dan hapus.
        */
        Route::get('/komentar', [
            KomentarController::class, 'index',
        ])->name('admin.komentar.index');

        Route::get('/komentar/{komentar}/edit', [
            KomentarController::class, 'edit',
        ])->name('admin.komentar.edit');

        Route::put('/komentar/{komentar}', [
            KomentarController::class, 'update',
        ])->name('admin.komentar.update');

        Route::delete('/komentar/{komentar}', [
            KomentarController::class, 'destroy',
        ])->name('admin.komentar.destroy');

        Route::patch('/komentar/{komentar}/toggle', [
            KomentarController::class, 'toggle',
        ])->name('admin.komentar.toggle');


        /*
        | KONTEN - FASILITAS
        */
        Route::resource('/fasilitas', FasilitasAdminController::class)
            ->parameters([
                'fasilitas' => 'fasilitas',
            ])
            ->names('admin.fasilitas');

        Route::patch('/fasilitas/{fasilitas}/toggle', [
            FasilitasAdminController::class, 'toggle',
        ])->name('admin.fasilitas.toggle');


        /*
        | KESISWAAN
        */
        Route::resource('/kesiswaan', KesiswaanAdminController::class)
            ->parameters([
                'kesiswaan' => 'kesiswaan',
            ])
            ->names('admin.kesiswaan')
            ->except(['show']);

        Route::patch('/kesiswaan/{kesiswaan}/toggle', [
            KesiswaanAdminController::class, 'toggle',
        ])->name('admin.kesiswaan.toggle');


        /*
        | INFORMASI - GALERI
        */
        Route::resource('/galeri', GaleriController::class)
            ->parameters([
                'galeri' => 'galeri',
            ])
            ->names('admin.galeri')
            ->except(['show']);

        Route::patch('/galeri/{galeri}/toggle', [
            GaleriController::class, 'toggle',
        ])->name('admin.galeri.toggle');


        /*
        | INFORMASI - ALUMNI
        */
        Route::resource('/alumni', AlumniController::class)
            ->parameters([
                'alumni' => 'alumni',
            ])
            ->names('admin.alumni')
            ->except(['show']);

        Route::patch('/alumni/{alumni}/toggle', [
            AlumniController::class, 'toggle',
        ])->name('admin.alumni.toggle');


        /*
        | INFORMASI - PARTNERSHIP
        */
        Route::resource('/partnership', PartnershipController::class)
            ->parameters([
                'partnership' => 'partnership',
            ])
            ->names('admin.partnership')
            ->except(['show']);

        Route::patch('/partnership/{partnership}/toggle', [
            PartnershipController::class, 'toggle',
        ])->name('admin.partnership.toggle');


        /*
        | INFORMASI - SERAGAM
        */
        Route::resource('/seragam', SeragamController::class)
            ->parameters([
                'seragam' => 'seragam',
            ])
            ->names('admin.seragam')
            ->except(['show']);

        Route::patch('/seragam/{seragam}/toggle', [
            SeragamController::class, 'toggle',
        ])->name('admin.seragam.toggle');


        /*
        | KURIKULUM - JADWAL PELAJARAN
        */
        Route::resource('/jadwal', JadwalPelajaranController::class)
            ->parameters([
                'jadwal' => 'jadwal',
            ])
            ->names('admin.jadwal')
            ->except(['show']);

        Route::patch('/jadwal/{jadwal}/toggle', [
            JadwalPelajaranController::class, 'toggle',
        ])->name('admin.jadwal.toggle');


        /*
        | HUMAS - PRAKRIN (PRAKERIN)
        |
        | Tiga bagian: Tentang (data tunggal),
        | Alur Kegiatan (CRUD), dan Dokumen
        | (CRUD).
        */
        Route::prefix('humas/prakrin')
            ->name('admin.prakerin.')
            ->group(function () {

                Route::get('/', [
                    PrakerinController::class, 'index',
                ])->name('index');

                Route::put('/info', [
                    PrakerinController::class, 'updateInfo',
                ])->name('info.update');

                /* ---------- ALUR KEGIATAN ---------- */

                Route::get('/alur', [
                    PrakerinController::class, 'alur',
                ])->name('alur.index');

                Route::post('/alur', [
                    PrakerinController::class, 'alurStore',
                ])->name('alur.store');

                Route::get('/alur/create', [
                    PrakerinController::class, 'alurCreate',
                ])->name('alur.create');

                Route::get('/alur/{alur}/edit', [
                    PrakerinController::class, 'alurEdit',
                ])->name('alur.edit');

                Route::put('/alur/{alur}', [
                    PrakerinController::class, 'alurUpdate',
                ])->name('alur.update');

                Route::delete('/alur/{alur}', [
                    PrakerinController::class, 'alurDestroy',
                ])->name('alur.destroy');

                Route::patch('/alur/{alur}/toggle', [
                    PrakerinController::class, 'alurToggle',
                ])->name('alur.toggle');

                /* ---------- DOKUMEN ---------- */

                Route::get('/dokumen', [
                    PrakerinController::class, 'dokumen',
                ])->name('dokumen.index');

                Route::post('/dokumen', [
                    PrakerinController::class, 'dokumenStore',
                ])->name('dokumen.store');

                Route::get('/dokumen/create', [
                    PrakerinController::class, 'dokumenCreate',
                ])->name('dokumen.create');

                Route::get('/dokumen/{dokumen}/edit', [
                    PrakerinController::class, 'dokumenEdit',
                ])->name('dokumen.edit');

                Route::put('/dokumen/{dokumen}', [
                    PrakerinController::class, 'dokumenUpdate',
                ])->name('dokumen.update');

                Route::delete('/dokumen/{dokumen}', [
                    PrakerinController::class, 'dokumenDestroy',
                ])->name('dokumen.destroy');

                Route::patch('/dokumen/{dokumen}/toggle', [
                    PrakerinController::class, 'dokumenToggle',
                ])->name('dokumen.toggle');

            });


        /*
        | HUMAS - BKK (BURSA KERJA KHUSUS)
        |
        | Tiga bagian: Tentang (data tunggal),
        | Tujuan & Fungsi (CRUD), dan Lowongan
        | Kerja (CRUD).
        */
        Route::prefix('humas/bkk')
            ->name('admin.bkk.')
            ->group(function () {

                Route::get('/', [
                    BkkController::class, 'index',
                ])->name('index');

                Route::put('/info', [
                    BkkController::class, 'updateInfo',
                ])->name('info.update');

                /* ---------- TUJUAN & FUNGSI ---------- */

                Route::get('/fungsi', [
                    BkkController::class, 'fungsi',
                ])->name('fungsi.index');

                Route::post('/fungsi', [
                    BkkController::class, 'fungsiStore',
                ])->name('fungsi.store');

                Route::get('/fungsi/create', [
                    BkkController::class, 'fungsiCreate',
                ])->name('fungsi.create');

                Route::get('/fungsi/{fungsi}/edit', [
                    BkkController::class, 'fungsiEdit',
                ])->name('fungsi.edit');

                Route::put('/fungsi/{fungsi}', [
                    BkkController::class, 'fungsiUpdate',
                ])->name('fungsi.update');

                Route::delete('/fungsi/{fungsi}', [
                    BkkController::class, 'fungsiDestroy',
                ])->name('fungsi.destroy');

                Route::patch('/fungsi/{fungsi}/toggle', [
                    BkkController::class, 'fungsiToggle',
                ])->name('fungsi.toggle');

                /* ---------- LOWONGAN ---------- */

                Route::get('/lowongan', [
                    BkkController::class, 'lowongan',
                ])->name('lowongan.index');

                Route::post('/lowongan', [
                    BkkController::class, 'lowonganStore',
                ])->name('lowongan.store');

                Route::get('/lowongan/create', [
                    BkkController::class, 'lowonganCreate',
                ])->name('lowongan.create');

                Route::get('/lowongan/{lowongan}/edit', [
                    BkkController::class, 'lowonganEdit',
                ])->name('lowongan.edit');

                Route::put('/lowongan/{lowongan}', [
                    BkkController::class, 'lowonganUpdate',
                ])->name('lowongan.update');

                Route::delete('/lowongan/{lowongan}', [
                    BkkController::class, 'lowonganDestroy',
                ])->name('lowongan.destroy');

                Route::patch('/lowongan/{lowongan}/toggle', [
                    BkkController::class, 'lowonganToggle',
                ])->name('lowongan.toggle');

            });

        /*
        |=========================================================
        | SUPER ADMIN - KELOLA AKUN & AKSES CRUD
        |=========================================================
        | Menu ini hanya boleh dibuka Super Admin.
        |=========================================================
        */
        Route::middleware('cek.akses:superadmin')
            ->group(function () {

                /*
                | CRUD akun admin & osis.
                */
                Route::resource('/akun', AkunController::class)
                    ->parameters([
                        'akun' => 'akun',
                    ])
                    ->names('admin.akun')
                    ->except(['show']);

                /*
                | Nonaktifkan fitur CRUD per peran.
                */
                Route::get('/fitur', [
                    FiturAksesController::class, 'index',
                ])->name('admin.fitur.index');

                Route::post('/fitur', [
                    FiturAksesController::class, 'update',
                ])->name('admin.fitur.update');

            });

        /*
        | SISTEM - PENGATURAN
        */
        Route::get('/pengaturan', [
            PengaturanController::class, 'index',
        ])->name('admin.pengaturan.index');

        Route::get('/pengaturan/edit', [
            PengaturanController::class, 'edit',
        ])->name('admin.pengaturan.edit');

        Route::put('/pengaturan', [
            PengaturanController::class, 'update',
        ])->name('admin.pengaturan.update');

    });


/*
|--------------------------------------------------------------------------
| HALAMAN PUBLIK
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])
    ->name('home');


/*
| PROGRAM KEAHLIAN
|
| Semua program sekarang berasal dari
| Dashboard Admin.
|
| Route perhotelan & kuliner TIDAK lagi
| memakai view statis, tapi diteruskan
| ke route generik supaya slug yang
| sama dari database tetap bisa diakses
| tanpa bentrok.
*/
Route::get('/program/perhotelan', function () {
    return app(ProgramKeahlianController::class)
        ->showBySlug('perhotelan');
})->name('program.perhotelan');

Route::get('/program/kuliner', function () {
    return app(ProgramKeahlianController::class)
        ->showBySlug('kuliner');
})->name('program.kuliner');

Route::get('/program/{program}', [
    ProgramKeahlianController::class, 'show',
])->name('program.show');


/*
| BERITA
|
| Nama parameter route harus sama dengan
| nama parameter method (Berita $berita).
| Bila berbeda, Laravel tidak melakukan
| implicit binding dan controller
| menerima model kosong.
| Nilai di URL tetap memakai slug
| karena getRouteKeyName() = 'slug'.
*/
Route::get('/berita', [
    BeritaController::class, 'index',
])->name('berita.index');

Route::get('/berita/{berita}', [
    BeritaController::class, 'show',
])->name('berita.show');


/*
| INTERAKSI BERITA
|
| Like, komentar, dan jumlah dibaca
| ditangani controller publik.
*/
Route::post('/berita/{berita}/like', [
    BeritaController::class, 'toggleLike',
])->name('berita.like');

Route::post('/berita/{berita}/komentar', [
    BeritaController::class, 'komentar',
])->name('berita.komentar');


/*
| FASILITAS (HALAMAN PUBLIK)
*/
Route::get('/fasilitas', [
    FasilitasController::class, 'index',
])->name('fasilitas.index');


/*
| KURIKULUM - JADWAL PELAJARAN (PUBLIK)
|
| Halaman ini hanya berisi file PDF jadwal.
| Kategori yang dipilih disimpan di query
| string (?kategori=...) supaya bisa
| dibagikan.
*/
Route::get('/kurikulum/jadwal-pelajaran', [
    KurikulumController::class, 'jadwalPelajaran',
])->name('kurikulum.jadwal-pelajaran');


/*
| KESISWAAN (HALAMAN PUBLIK)
|
| Tiga kategori memakai satu route
| dengan parameter slug.
*/
Route::get('/kesiswaan/{kategori}', [
    KesiswaanController::class, 'index',
])->name('kesiswaan.index');


/*
| ALUMNI
|
| Halaman alumni sekarang berada di grup
| Humas (/humas/alumni). URL lama /alumni
| diarahkan permanen (301) supaya tautan
| lama tidak rusak.
*/
Route::get('/humas/alumni', [
    AlumniController::class, 'publicIndex',
])->name('alumni');

Route::permanentRedirect(
    '/alumni',
    '/humas/alumni'
);


/*
| HUMAS (HALAMAN PUBLIK)
|
| - Partnership : data mitra (tabel partnership)
| - Prakrin     : tentang, alur kegiatan, dokumen
| - BKK         : tentang, fungsi, lowongan kerja
*/
Route::get('/humas/partnership', [
    HumasController::class, 'partnership',
])->name('humas.partnership');

Route::get('/humas/prakrin', [
    HumasController::class, 'prakrin',
])->name('humas.prakrin');

Route::get('/humas/bkk', [
    HumasController::class, 'bkk',
])->name('humas.bkk');

/*
| Detail lowongan kerja dipakai ketika lowongan
| tidak punya tautan eksternal.
*/
Route::get('/humas/bkk/lowongan/{lowongan}', [
    HumasController::class, 'lowongan',
])->name('humas.bkk.lowongan');

/*
|--------------------------------------------------------------------------
| TENTANG SEKOLAH
|--------------------------------------------------------------------------
*/

Route::get('/tentang/profil', [AboutController::class, 'profil'])
    ->name('tentang.profil');

Route::get('/tentang/sejarah', [AboutController::class, 'sejarah'])
    ->name('tentang.sejarah');

Route::get('/tentang/visi-misi', [AboutController::class, 'visiMisi'])
    ->name('tentang.visi-misi');
