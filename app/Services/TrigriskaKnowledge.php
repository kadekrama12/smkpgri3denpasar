<?php

namespace App\Services;

use App\Models\Berita;
use App\Models\Fasilitas;
use App\Models\Kesiswaan;
use App\Models\Pengaturan;
use App\Models\ProgramKeahlian;
use App\Models\VisionMission;
use Illuminate\Support\Facades\Log;

/**
 * Menyusun basis pengetahuan Trigriska AI.
 *
 * Sumber data:
 *  1. knowledge/sekolah.json  - bagian yang diisi admin
 *  2. Database website        - mengisi bagian yang
 *     masih placeholder: deskripsi & prospek karier
 *     jurusan, tautan peta, kontak, visi-misi, berita
 *
 * Nilai yang masih berupa placeholder TIDAK pernah
 * ikut dikirim ke AI. Daftar bagian yang belum
 * terisi dicatat di "_bagian_belum_terisi" supaya AI
 * tahu bagian mana yang belum ada datanya dan
 * mengarahkan pengguna ke WhatsApp sekolah.
 */
class TrigriskaKnowledge
{
    /**
     * Penanda nilai yang belum diisi admin.
     */
    protected const PLACEHOLDER = '[ISI DATA SEKOLAH';

    /**
     * Ambil seluruh basis pengetahuan sebagai array.
     */
    public function semua(): array
    {
        $data = $this->dariBerkas();

        $data = $this->isiDariDatabase($data);

        return $this->rapikan($data);
    }

    /**
     * Ubah basis pengetahuan menjadi teks untuk prompt.
     */
    public function sebagaiTeks(): string
    {
        $data = $this->semua();

        unset($data['_catatan_admin']);

        return json_encode(
            $data,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        );
    }

    /**
     * Bagian dari knowledge/sekolah.json.
     */
    protected function dariBerkas(): array
    {
        $path = config('trigriska.knowledge_path');

        if (! is_file($path)) {
            return [];
        }

        $json = @file_get_contents($path);

        if ($json === false) {
            return [];
        }

        $data = json_decode($json, true);

        if (! is_array($data)) {
            Log::warning('Trigriska: knowledge/sekolah.json bukan JSON valid.');

            return [];
        }

        return $data;
    }

    /**
     * Isi bagian yang masih placeholder dengan data
     * resmi dari database, lalu kumpulkan sisa
     * placeholder ke daftar "_bagian_belum_terisi".
     */
    protected function isiDariDatabase(array $data): array
    {
        $belumTerisi = [];

        /* ---------- JURUSAN ---------- */

        $data['jurusan'] = $this->isiJurusan(
            $data['jurusan'] ?? [],
            $belumTerisi
        );

        /* ---------- ALAMAT ---------- */

        $pengaturan = Pengaturan::active();

        $data['alamat'] = is_array($data['alamat'] ?? null)
            ? $data['alamat']
            : [];

        if (
            $pengaturan
            && $this->placeholder($data['alamat']['google_maps'] ?? null)
        ) {
            $data['alamat']['google_maps'] = $pengaturan->maps_url;
        }

        if (
            $pengaturan
            && $this->placeholder($data['alamat']['alamat_lengkap'] ?? null)
        ) {
            $data['alamat']['alamat_lengkap'] = $pengaturan->alamat;
        }

        /* ---------- KONTAK ---------- */

        $data['kontak'] = is_array($data['kontak'] ?? null)
            ? $data['kontak']
            : [];

        if ($pengaturan) {
            $data['kontak'] = array_merge(
                $data['kontak'],
                array_filter([
                    'telepon' => $pengaturan->telepon,
                    'whatsapp' => $pengaturan->whatsapp,
                    'email' => $pengaturan->email,
                    'media_sosial' => trim(implode(', ', array_filter([
                        $pengaturan->facebook ? 'Facebook: ' . $pengaturan->facebook : null,
                        $pengaturan->instagram ? 'Instagram: ' . $pengaturan->instagram : null,
                        $pengaturan->youtube ? 'YouTube: ' . $pengaturan->youtube : null,
                        $pengaturan->tiktok ? 'TikTok: ' . $pengaturan->tiktok : null,
                    ]))),
                ])
            );
        }

        /* ---------- VISI & MISI ---------- */

        $visiMisi = VisionMission::active();

        if ($visiMisi) {
            $data['profil_sekolah'] = [
                'nama' => $data['nama_sekolah']
                    ?? 'SMK PGRI 3 Denpasar',
                'jenis' => 'Sekolah Menengah Kejuruan (SMK)',
                'visi' => trim(strip_tags((string) $visiMisi->visi)),
                'misi' => trim(strip_tags((string) $visiMisi->misi)),
            ];
        }

        /* ---------- FASILITAS (detail dari database) ---------- */

        $fasilitas = Fasilitas::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->map(fn ($f) => [
                'nama' => $f->nama,
                'deskripsi' => trim(strip_tags((string) $f->deskripsi)),
            ])
            ->all();

        if ($fasilitas !== []) {
            $data['fasilitas_detail_dari_database'] = $fasilitas;
        }

        /* ---------- EKSTRAKURIKULER (detail dari database) ---------- */

        $ekstra = Kesiswaan::query()
            ->where('is_active', true)
            ->where('kategori', 'ekstrakurikuler')
            ->orderBy('sort_order')
            ->get()
            ->map(fn ($k) => [
                'nama' => $k->nama,
                'deskripsi' => trim(strip_tags((string) $k->deskripsi)),
            ])
            ->all();

        if ($ekstra !== []) {
            $data['ekstrakurikuler_detail_dari_database'] = $ekstra;
        }

        /* ---------- BERITA TERBARU ---------- */

        $berita = Berita::query()
            ->where('is_active', true)
            ->orderByDesc('published_at')
            ->limit(5)
            ->get()
            ->map(fn ($b) => [
                'judul' => $b->title,
                'kategori' => $b->kategori,
                'tanggal' => $b->published_at
                    ? $b->published_at->format('d M Y')
                    : null,
                'ringkasan' => $b->excerpt
                    ? trim(strip_tags((string) $b->excerpt))
                    : null,
                'halaman' => route('berita.show', $b->slug),
            ])
            ->all();

        if ($berita !== []) {
            $data['informasi_terbaru'] = [
                'berita' => $berita,
            ];
        }

        /* ---------- SISA PLACEHOLDER ---------- */

        $data['_bagian_belum_terisi'] = $this->kumpulkanPlaceholder(
            $data,
            $belumTerisi
        );

        return $data;
    }

    /**
     * Gabungkan daftar jurusan dari berkas dengan data
     * lengkap dari database.
     *
     * @param  array  $belumTerisi
     */
    protected function isiJurusan(array $daftar, array &$belumTerisi): array
    {
        $program = ProgramKeahlian::aktif();

        $hasil = [];

        $terpakai = [];

        foreach ($daftar as $item) {
            if (! is_array($item) || empty($item['nama'])) {
                continue;
            }

            $nama = (string) $item['nama'];

            $cocok = $program->first(function ($p) use ($nama) {
                return $this->samaNama($p->title, $nama);
            });

            if (! $cocok) {
                $hasil[] = $item;
                continue;
            }

            $terpakai[] = $cocok->slug;

            $deskripsi = $this->placeholder($item['deskripsi'] ?? null)
                ? trim(strip_tags((string) $cocok->description))
                : $item['deskripsi'];

            $karier = $this->placeholder($item['prospek_karier'] ?? null)
                ? array_values((array) $cocok->karier)
                : $item['prospek_karier'];

            $hasil[] = [
                'nama' => $cocok->title,
                'deskripsi' => $deskripsi,
                'prospek_karier' => $karier,
                'kompetensi' => array_values((array) $cocok->kompetensi),
                'fasilitas_jurusan' => array_values((array) $cocok->fasilitas),
                'halaman' => route('program.show', $cocok->slug),
            ];
        }

        /* Program di database yang belum ada di berkas. */
        foreach ($program as $p) {
            if (in_array($p->slug, $terpakai, true)) {
                continue;
            }

            $hasil[] = [
                'nama' => $p->title,
                'deskripsi' => trim(strip_tags((string) $p->description)),
                'prospek_karier' => array_values((array) $p->karier),
                'kompetensi' => array_values((array) $p->kompetensi),
                'fasilitas_jurusan' => array_values((array) $p->fasilitas),
                'halaman' => route('program.show', $p->slug),
            ];
        }

        return $hasil;
    }

    /**
     * Kumpulkan nama bagian yang masih placeholder.
     */
    protected function kumpulkanPlaceholder(array $data, array &$tambahan): array
    {
        $daftar = [];

        foreach ($data as $key => $value) {
            if (str_starts_with((string) $key, '_')) {
                continue;
            }

            if (is_array($value)) {
                $nested = $this->kumpulkanPlaceholder($value, $tambahan);

                foreach ($nested as $item) {
                    /* Untuk daftar (mis. syarat
                       pendaftaran), cukup sebut nama
                    key-nya, bukan indeksnya. */
                    $daftar[] = is_numeric($item)
                        ? $key
                        : $key . ' -> ' . $item;
                }

                continue;
            }

            if ($this->placeholder($value)) {
                $daftar[] = $key;
            }
        }

        return array_values(array_unique(array_merge($daftar, $tambahan)));
    }

    /**
     * Apakah nilai ini masih placeholder?
     */
    protected function placeholder($nilai): bool
    {
        if (! is_string($nilai)) {
            return false;
        }

        return str_contains($nilai, self::PLACEHOLDER);
    }

    /**
     * Samakan nama ({{ "Perhotelan" }} vs {{ "PERHOTELAN" }}).
     */
    protected function samaNama(string $a, string $b): bool
    {
        $normal = function ($teks) {
            return mb_strtolower(preg_replace('/\s+/', ' ', trim($teks)));
        };

        return $normal($a) === $normal($b);
    }

    /**
     * Buang nilai kosong dan placeholder supaya
     * prompt tetap ringkas dan AI tidak pernah
     * membaca teks "[ISI DATA SEKOLAH]".
     */
    protected function rapikan(array $data): array
    {
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $data[$key] = $this->rapikan($value);

                /* Array yang isinya semua placeholder
                   dibuang altogether. */
                if ($data[$key] === []) {
                    unset($data[$key]);
                }

                continue;
            }

            if ($value === null || $value === '') {
                unset($data[$key]);

                continue;
            }

            if ($this->placeholder($value)) {
                unset($data[$key]);
            }
        }

        return $data;
    }
}
