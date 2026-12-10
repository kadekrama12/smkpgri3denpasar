<?php

namespace App\Providers;

use App\Models\Pengaturan;
use App\Models\ProgramKeahlian;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        /*
         | Pagination memakai view kustom.
         |
         | Tampilan bawaan Laravel memakai
         | Tailwind dan Bahasa Inggris, serta
         | menuliskan aria-label pada <span>
         | generik. Atribut itu hanya sah pada
         | elemen yang punya peran (role),
         | sehingga memicu pelanggaran
         | aria-prohibited-attr di Lighthouse.
         |
         | View kustom memakai Bahasa Indonesia,
         | ARIA yang valid, dan selaras dengan
         | design-system.css.
         */
        Paginator::defaultView('pagination::custom');
        Paginator::defaultSimpleView('pagination::custom');

        /*
         | @richtext($html)
         |
         | Menampilkan isi dari editor Quill (atau teks
         | biasa) apa adanya, tapi perataan teksnya
         | (justify, center, right) tetap berlaku dan
         | tag berbahaya dibuang.
         |
         | Contoh:
         |   @richtext($berita->content)
         */
        Blade::directive(
            'richtext',
            function (string $expression): string {
                return '<?php echo \App\Support\RichText::render('
                    . $expression . '); ?>';
            }
        );

        /*
         | Pengaturan situs dibagikan ke
         | semua view supaya footer dan
         | bagian lain memakai data yang
         | sama dari Dashboard Admin.
        */
        View::composer('*', function ($view) {
            $view->with(
                'pengaturanSitus',
                $this->ambilPengaturan()
            );
        });

        /*
         | Program keahlian aktif dibagikan ke
         | navbar supaya menu "Program Keahlian"
         | bisa menjadi dropdown berisi daftar
         | program yang aktif.
         |
         | Datanya sama dengan yang dipakai
         | section Program Keahlian di beranda.
         */
        View::composer('partials.navbar', function ($view) {
            $view->with(
                'programsNavbar',
                $this->ambilPrograms()
            );
        });
    }

    /**
     * Ambil data pengaturan situs.
     *
     * Aman dipanggil sebelum tabel
     * tersedia, misalnya saat migrate.
     */
    protected function ambilPengaturan(): ?Pengaturan
    {
        try {
            if (! Schema::hasTable('pengaturan')) {
                return null;
            }

            return Pengaturan::query()
                ->where('is_active', true)
                ->first();
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Ambil daftar program keahlian aktif.
     *
     * Dipakai untuk isi dropdown "Program
     * Keahlian" di navbar.
     */
    protected function ambilPrograms()
    {
        try {
            if (! Schema::hasTable('program_keahlian')) {
                return collect();
            }

            return ProgramKeahlian::aktif();
        } catch (\Throwable $e) {
            return collect();
        }
    }
}
