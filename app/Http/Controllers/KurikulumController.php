<?php

namespace App\Http\Controllers;

use App\Models\JadwalPelajaran;
use Illuminate\Http\Request;

class KurikulumController extends Controller
{
    /**
     * Halaman publik Jadwal Pelajaran.
     *
     * Halaman ini hanya berisi file PDF:
     *  - tab per kategori (state disimpan di
     *    query string supaya bisa dibagikan)
     *  - daftar file terbaru (pagination)
     *  - viewer PDF + tombol unduh / buka tab
     */
    public function jadwalPelajaran(
        Request $request
    ) {
        $daftarKategori = config(
            'jadwal.kategori',
            []
        );

        /*
         | Kategori yang dipilih hanya boleh
         | nilai yang ada di whitelist.
         */
        $kategori = (string) $request->query(
            'kategori',
            ''
        );

        if (! isset($daftarKategori[$kategori])) {
            $kategori = (string) array_key_first(
                $daftarKategori
            );
        }

        /*
         | File pada kategori terpilih.
         */
        $files = JadwalPelajaran::aktif()
            ->kategori($kategori)
            ->terbaru()
            ->paginate(6)
            ->withQueryString();

        /*
         | File terbaru = file yang ditampilkan
         | di viewer PDF.
         */
        $terbaru = JadwalPelajaran::aktif()
            ->kategori($kategori)
            ->terbaru()
            ->first();

        /*
         | Jumlah file aktif per kategori, dipakai
         | untuk angka pada tab.
         */
        $jumlah = [];

        foreach (array_keys($daftarKategori) as $key) {

            $jumlah[$key] = JadwalPelajaran::aktif()
                ->kategori($key)
                ->count();

        }

        return view(
            'kurikulum.jadwal-pelajaran',
            [
                'kategori' => $kategori,
                'daftarKategori' => $daftarKategori,
                'files' => $files,
                'terbaru' => $terbaru,
                'jumlahKategori' => $jumlah,
            ]
        );
    }
}
