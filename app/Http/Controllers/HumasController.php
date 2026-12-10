<?php

namespace App\Http\Controllers;

use App\Models\BkkFungsi;
use App\Models\BkkInfo;
use App\Models\BkkLowongan;
use App\Models\Partnership;
use App\Models\PrakerinAlur;
use App\Models\PrakerinDokumen;
use App\Models\PrakerinInfo;
use Illuminate\Http\Request;

class HumasController extends Controller
{
    /**
     * PARTNERSHIP / KERJA SAMA
     *
     * Data mitra diambil dari tabel partnership
     * yang sama dipakai section Partnership di
     * beranda, jadi tidak ada data ganda.
     */
    public function partnership(Request $request)
    {
        $kategori = trim(
            (string) $request->query('kategori', '')
        );

        /*
         | Daftar kategori yang tersedia (chip
         | filter). Hanya kategori yang punya
         | mitra aktif.
         */
        $semuaKategori = Partnership::aktif()
            ->whereNotNull('kategori')
            ->where('kategori', '!=', '')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori')
            ->all();

        $query = Partnership::aktif()
            ->urutanPublik();

        if ($kategori !== ''
            && in_array($kategori, $semuaKategori, true)
        ) {
            $query->where('kategori', $kategori);
        }

        $mitra = $query
            ->paginate(12)
            ->withQueryString();

        return view(
            'humas.partnership',
            [
                'mitra' => $mitra,
                'semuaKategori' => $semuaKategori,
                'kategori' => $kategori,
            ]
        );
    }

    /**
     * PRAKRIN (PRAKERIN)
     *
     * Tiga bagian: tentang, alur kegiatan,
     * dan dokumen.
     */
    public function prakrin()
    {
        $info = PrakerinInfo::tunggal();

        $alur = PrakerinAlur::aktif()
            ->ordered()
            ->get();

        $dokumen = PrakerinDokumen::aktif()
            ->ordered()
            ->get();

        return view(
            'humas.prakrin',
            [
                'info' => $info,
                'alur' => $alur,
                'dokumen' => $dokumen,
            ]
        );
    }

    /**
     * BKK (BURSA KERJA KHUSUS)
     *
     * Tiga bagian: tentang, tujuan & fungsi,
     * dan info lowongan kerja.
     */
    public function bkk(Request $request)
    {
        $info = BkkInfo::tunggal();

        $fungsi = BkkFungsi::aktif()
            ->ordered()
            ->get();

        $keyword = trim(
            (string) $request->query('q', '')
        );

        $tipe = trim(
            (string) $request->query('tipe', '')
        );

        $jurusan = trim(
            (string) $request->query('jurusan', '')
        );

        $query = BkkLowongan::aktif()
            ->belumKedaluwarsa();

        if ($keyword !== '') {
            $query->where(function ($q) use ($keyword) {
                $q->where('posisi', 'like', '%' . $keyword . '%')
                    ->orWhere('perusahaan', 'like', '%' . $keyword . '%')
                    ->orWhere('deskripsi', 'like', '%' . $keyword . '%');
            });
        }

        if ($tipe !== ''
            && in_array(
                $tipe,
                config('humas.tipe_kerja', []),
                true
            )
        ) {
            $query->where('tipe_kerja', $tipe);
        }

        if ($jurusan !== ''
            && in_array(
                $jurusan,
                config('humas.jurusan', []),
                true
            )
        ) {
            $query->where('jurusan', $jurusan);
        }

        $lowongan = $query
            ->terbaru()
            ->paginate(6)
            ->withQueryString();

        return view(
            'humas.bkk',
            [
                'info' => $info,
                'fungsi' => $fungsi,
                'lowongan' => $lowongan,
                'keyword' => $keyword,
                'tipe' => $tipe,
                'jurusan' => $jurusan,
            ]
        );
    }

    /**
     * Detail lowongan kerja (dipakai ketika
     * lowongan tidak punya tautan eksternal).
     */
    public function lowongan(BkkLowongan $lowongan)
    {
        if (! $lowongan->is_active) {
            abort(404);
        }

        return view(
            'humas.lowongan',
            [
                'lowongan' => $lowongan,
            ]
        );
    }
}
