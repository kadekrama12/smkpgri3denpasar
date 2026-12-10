<?php

use App\Support\RichText;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tulis perataan teks (justify, center, right)
     * sebagai style inline.
     *
     * Editor Quill menandai perataan teks dengan
     * class (ql-align-justify). Class itu hanya
     * berarti kalau CSS-nya ikut dimuat, sedangkan
     * halaman publik tidak memuat CSS Quill.
     *
     * Karena itu isi yang sudah tersimpan ditulis
     * ulang: class tetap ada (supaya editor tidak
     * berubah), ditambah style inline (supaya
     * perataannya berlaku di website).
     */
    public function up(): void
    {
        $this->normalisasiKolom('berita', 'content');

        $this->normalisasiKolom(
            'school_profiles',
            'description'
        );
    }

    public function down(): void
    {
        /*
         | Tidak ada perubahan struktur tabel, jadi
         | tidak ada yang perlu dikembalikan.
         */
    }

    /**
     * Normalisasi satu kolom yang berisi HTML.
     */
    protected function normalisasiKolom(
        string $tabel,
        string $kolom
    ): void {
        if (! Schema::hasTable($tabel)
            || ! Schema::hasColumn($tabel, $kolom)
        ) {
            return;
        }

        DB::table($tabel)
            ->orderBy('id')
            ->chunk(50, function ($baris) use ($tabel, $kolom) {

                foreach ($baris as $row) {

                    $lama = (string) $row->{$kolom};

                    if ($lama === ''
                        || stripos($lama, 'ql-align-') === false
                    ) {
                        continue;
                    }

                    $baru = RichText::normalisasi($lama);

                    if ($baru !== $lama) {
                        DB::table($tabel)
                            ->where('id', $row->id)
                            ->update([
                                $kolom => $baru,
                            ]);
                    }
                }
            });
    }
};
