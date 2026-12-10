<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alumni;
use App\Models\Berita;
use App\Models\Galeri;
use App\Models\HeroSlide;
use App\Models\ProgramKeahlian;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'stats' => $this->stats(),
            'modules' => $this->modules(),
            'activities' => $this->activities(),
            'progress' => $this->progress(),
            'totalContent' => $this->totalContent(),
        ]);
    }

    /**
     * Saring daftar modul sesuai peran pengguna.
     *
     * OSIS hanya boleh melihat modul Berita.
     *
     * @param  array<int, array<string, mixed>>  $items
     * @return array<int, array<string, mixed>>
     */
    protected function saringPeran(array $items): array
    {
        $user = auth()->user();

        if (! $user?->isOsis()) {
            return $items;
        }

        return array_values(
            array_filter(
                $items,
                fn ($item) => ($item['route'] ?? '')
                    === 'admin.berita.index'
            )
        );
    }

    /**
     * Angka utama untuk kartu statistik.
     */
    protected function stats(): array
    {
        return $this->saringPeran([
            [
                'label' => 'Hero Slider',
                'value' => $this->count('hero_slides'),
                'icon' => 'bi-images',
                'color' => 'primary',
                'route' => 'admin.beranda.hero.index',
            ],

            [
                'label' => 'Program Keahlian',
                'value' => $this->count('program_keahlian'),
                'icon' => 'bi-mortarboard',
                'color' => 'success',
                'route' => 'admin.program.index',
            ],

            [
                'label' => 'Berita',
                'value' => $this->count('berita'),
                'icon' => 'bi-newspaper',
                'color' => 'warning',
                'route' => 'admin.berita.index',
            ],

            [
                'label' => 'Galeri',
                'value' => $this->count('galeri'),
                'icon' => 'bi-image',
                'color' => 'info',
                'route' => 'admin.galeri.index',
            ],

            [
                'label' => 'Alumni',
                'value' => $this->count('alumni'),
                'icon' => 'bi-people',
                'color' => 'danger',
                'route' => 'admin.alumni.index',
            ],

            [
                'label' => 'Mitra',
                'value' => $this->count('partnership'),
                'icon' => 'bi-handshake',
                'color' => 'dark',
                'route' => 'admin.partnership.index',
            ],

            [
                'label' => 'Riwayat',
                'value' => $this->count('sejarah'),
                'icon' => 'bi-clock-history',
                'color' => 'secondary',
                'route' => 'admin.sejarah.index',
            ],

            [
                'label' => 'Seragam',
                'value' => $this->count('seragam'),
                'icon' => 'bi-person-bounding-box',
                'color' => 'indigo',
                'route' => 'admin.seragam.index',
            ],
        ]);
    }

    /**
     * Daftar modul yang bisa dikelola,
     * lengkap dengan jumlah datanya.
     */
    protected function modules(): array
    {
        return $this->saringPeran([
            [
                'title' => 'Hero Slider',
                'desc' => 'Slide utama halaman depan',
                'icon' => 'bi-images',
                'color' => 'primary',
                'route' => 'admin.beranda.hero.index',
                'count' => $this->count('hero_slides'),
            ],

            [
                'title' => 'Profil Singkat',
                'desc' => 'Ringkasan profil di Beranda',
                'icon' => 'bi-card-text',
                'color' => 'info',
                'route' => 'admin.beranda.profil.index',
                'count' => $this->count('school_profiles'),
            ],


            [
                'title' => 'Sejarah',
                'desc' => 'Timeline perjalanan sekolah',
                'icon' => 'bi-clock-history',
                'color' => 'secondary',
                'route' => 'admin.sejarah.index',
                'count' => $this->count('sejarah'),
            ],

            [
                'title' => 'Visi & Misi',
                'desc' => 'Arah dan tujuan sekolah',
                'icon' => 'bi-bullseye',
                'color' => 'primary',
                'route' => 'admin.visi.index',
                'count' => $this->count('visi_misi'),
            ],

            [
                'title' => 'Program Keahlian',
                'desc' => 'Jurusan yang tersedia',
                'icon' => 'bi-mortarboard',
                'color' => 'success',
                'route' => 'admin.program.index',
                'count' => $this->count('program_keahlian'),
            ],

            [
                'title' => 'Berita',
                'desc' => 'Kabar terbaru sekolah',
                'icon' => 'bi-newspaper',
                'color' => 'warning',
                'route' => 'admin.berita.index',
                'count' => $this->count('berita'),
            ],

            [
                'title' => 'Galeri',
                'desc' => 'Foto kegiatan sekolah',
                'icon' => 'bi-images',
                'color' => 'info',
                'route' => 'admin.galeri.index',
                'count' => $this->count('galeri'),
            ],

            [
                'title' => 'Alumni',
                'desc' => 'Data alumni sekolah',
                'icon' => 'bi-people',
                'color' => 'danger',
                'route' => 'admin.alumni.index',
                'count' => $this->count('alumni'),
            ],

            [
                'title' => 'Partnership',
                'desc' => 'Mitra dunia industri',
                'icon' => 'bi-handshake',
                'color' => 'dark',
                'route' => 'admin.partnership.index',
                'count' => $this->count('partnership'),
            ],

            [
                'title' => 'Seragam',
                'desc' => 'Ketentuan seragam harian',
                'icon' => 'bi-person-bounding-box',
                'color' => 'indigo',
                'route' => 'admin.seragam.index',
                'count' => $this->count('seragam'),
            ],

            [
                'title' => 'Pengaturan',
                'desc' => 'Konfigurasi situs',
                'icon' => 'bi-gear',
                'color' => 'secondary',
                'route' => 'admin.pengaturan.index',
                'count' => $this->count('pengaturan'),
            ],
        ]);
    }

    /**
     * Aktivitas terbaru dari beberapa modul.
     */
    protected function activities(): array
    {
        $rows = [];


        $sources = [
            [
                'model' => Berita::class,
                'table' => 'berita',
                'label' => 'Berita',
                'title' => 'title',
                'icon' => 'bi-newspaper',
                'color' => 'warning',
            ],

            [
                'model' => Galeri::class,
                'table' => 'galeri',
                'label' => 'Galeri',
                'title' => 'title',
                'icon' => 'bi-image',
                'color' => 'info',
            ],

            [
                'model' => Alumni::class,
                'table' => 'alumni',
                'label' => 'Alumni',
                'title' => 'nama',
                'icon' => 'bi-person-check',
                'color' => 'danger',
            ],

            [
                'model' => HeroSlide::class,
                'table' => 'hero_slides',
                'label' => 'Hero Slider',
                'title' => 'title',
                'icon' => 'bi-images',
                'color' => 'primary',
            ],

            [
                'model' => ProgramKeahlian::class,
                'table' => 'program_keahlian',
                'label' => 'Program',
                'title' => 'title',
                'icon' => 'bi-mortarboard',
                'color' => 'success',
            ],
        ];


        /* OSIS hanya melihat aktivitas Berita. */
        if (auth()->user()?->isOsis()) {
            $sources = array_values(
                array_filter(
                    $sources,
                    fn ($source) => ($source['label'] ?? '')
                        === 'Berita'
                )
            );
        }


        foreach ($sources as $source) {
            if (
                !$this->tableExists(
                    $source['table']
                )
            ) {
                continue;
            }

            $items = DB::table($source['table'])
                ->select('id', 'created_at')
                ->orderByDesc('id')
                ->limit(3)
                ->get();

            foreach ($items as $item) {
                $rows[] = [
                    'label' => $source['label'],
                    'title' => DB::table($source['table'])
                        ->where('id', $item->id)
                        ->value($source['title']),
                    'icon' => $source['icon'],
                    'color' => $source['color'],
                    'time' => $item->created_at,
                ];
            }
        }


        usort($rows, function ($a, $b) {
            return strtotime(
                $b['time']
            ) <=> strtotime($a['time']);
        });


        return array_slice($rows, 0, 7);
    }

    /**
     * Persentase kelengkapan tiap modul konten.
     */
    protected function progress(): array
    {
        $items = $this->saringPeran([

            [
                'label' => 'Profil Singkat',
                'table' => 'school_profiles',
                'route' => 'admin.beranda.profil.index',
            ],

            [
                'label' => 'Visi & Misi',
                'table' => 'visi_misi',
                'route' => 'admin.visi.index',
            ],

            [
                'label' => 'Hero Slider',
                'table' => 'hero_slides',
                'route' => 'admin.beranda.hero.index',
            ],

            [
                'label' => 'Program Keahlian',
                'table' => 'program_keahlian',
                'route' => 'admin.program.index',
            ],

            [
                'label' => 'Berita',
                'table' => 'berita',
                'route' => 'admin.berita.index',
            ],

            [
                'label' => 'Galeri',
                'table' => 'galeri',
                'route' => 'admin.galeri.index',
            ],

            [
                'label' => 'Alumni',
                'table' => 'alumni',
                'route' => 'admin.alumni.index',
            ],
        ]);


        $result = [];
        $done = 0;

        foreach ($items as $item) {
            $total = $this->count(
                $item['table']
            );

            if ($total > 0) {
                $percent = 100;
                $done++;
            } else {
                $percent = 0;
            }

            $result[] = [
                'label' => $item['label'],
                'route' => $item['route'],
                'total' => $total,
                'percent' => $percent,
            ];
        }


        $overall = count($items) > 0
            ? (int) round(
                ($done / count($items)) * 100
            )
            : 0;

        return [
            'items' => $result,
            'overall' => $overall,
        ];
    }

    /**
     * Total seluruh konten yang dapat dikelola.
     */
    protected function totalContent(): int
    {
        $tables = [
            'hero_slides',
            'school_profiles',
            'sejarah',
            'visi_misi',
            'program_keahlian',
            'berita',
            'galeri',
            'alumni',
            'partnership',
            'seragam',
        ];

        /* OSIS hanya mengelola Berita. */
        if (auth()->user()?->isOsis()) {
            $tables = ['berita'];
        }

        return array_sum(
            array_map(
                fn ($table) => $this->count($table),
                $tables
            )
        );
    }

    /**
     * Hitung baris pada sebuah tabel.
     *
     * Migration belum tentu sudah dijalankan,
     * jadi tabel yang belum ada dianggap 0
     * supaya dashboard tidak ikut error.
     */
    protected function count(string $table): int
    {
        if (!$this->tableExists($table)) {
            return 0;
        }

        return DB::table($table)->count();
    }

    /**
     * Cek apakah tabel sudah tersedia,
     * dengan cache per request.
     */
    protected function tableExists(
        string $table
    ): bool {
        static $cache = [];

        if (!array_key_exists($table, $cache)) {
            try {
                $cache[$table] =
                    Schema::hasTable($table);
            } catch (\Throwable $e) {
                $cache[$table] = false;
            }
        }

        return $cache[$table];
    }
}
