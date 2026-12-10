<?php

namespace App\Services;

/**
 * Penjawab lokal Trigriska AI.
 *
 * Dipakai saat:
 *  1. API key LLM belum diisi di .env
 *  2. panggilan ke LLM gagal (server down / timeout)
 *
 * Cara kerja: pertanyaan dicocokkan dengan kata kunci ke
 * bagian DATA SEKOLAH, lalu jawabannya diambil langsung
 * dari data. Tidak ada angka yang dikarang - bagian yang
 * datanya belum ada dijawab jujur dan diarahkan ke WhatsApp.
 */
class TrigriskaJawabLokal
{
    /**
     * @param  array  $data  basis pengetahuan (dari TrigriskaKnowledge)
     */
    public function jawab(string $pertanyaan, array $data): array
    {
        $teks = mb_strtolower($pertanyaan);

        /*
         | Urutan penting: topik yang lebih spesifik
         | dicek lebih dulu supaya tidak salah
         | (-> "Biaya pendaftaran" tidak boleh
         |  dianggap pertanyaan syarat, dan
         |  "Jadwal PPDB" tidak boleh dianggap
         |  pertanyaan kontak / jam sekolah).
         */

        /* ---------- JADWAL PPDB ---------- */
        if ($this->cocok($teks, [
            'ppdb', 'gelombang', 'pengumuman', 'seleksi',
            'ujian', 'tanggal pendaftaran', 'kapan daftar',
        ])) {
            return $this->jadwalPpdb($data);
        }

        /* ---------- BIAYA ---------- */
        if ($this->cocok($teks, [
            'biaya', 'bayar', 'harga', 'uang',
            'pembayaran', 'spp', 'ktsp', 'daftar ulang',
            'uang pangkal',
        ])) {
            return $this->biaya($data);
        }

        /* ---------- SYARAT PENDAFTARAN ---------- */
        if ($this->cocok($teks, [
            'syarat', 'berkas', 'dokumen', 'ijazah', 'skl',
            'rapor', 'akta', 'kartu keluarga', 'pas foto',
            'syarat-syarat',
        ])) {
            return $this->syarat($data);
        }

        /* ---------- JURUSAN ---------- */
        if ($this->cocok($teks, [
            'jurusan', 'pilihan', 'kompetensi', 'karier', 'karir',
            'perhotelan', 'kuliner', 'hotel', 'resto', 'restaurant',
            'pelayanan', 'memasak', 'bartender', 'prodi',
        ])) {
            return $this->jurusan($data);
        }

        /* ---------- ALAMAT ---------- */
        if ($this->cocok($teks, [
            'alamat', 'lokasi', 'dimana', 'di mana', 'peta',
            'maps', 'tempat', 'lokasi sekolah',
        ])) {
            return $this->alamat($data);
        }

        /* ---------- EKSTRAKURIKULER ---------- */
        if ($this->cocok($teks, [
            'ekstrakurikuler', 'ekskul', 'kegiatan', 'klub',
            'voli', 'esport', 'silat', 'fruit carving',
            'housekeeping',
        ])) {
            return $this->ekstrakurikuler($data);
        }

        /* ---------- FASILITAS ---------- */
        if ($this->cocok($teks, [
            'fasilitas', 'lab', 'laboratorium', 'ruang', 'kelas',
            'parkir', 'praktik', 'perpustakaan', 'toilet',
            'uks',
        ])) {
            return $this->fasilitas($data);
        }

        /* ---------- JAM SEKOLAH ---------- */
        if ($this->cocok($teks, [
            'jam', 'waktu', 'shift', 'masuk', 'pulang',
            'istirahat', 'hari',
        ])) {
            return $this->jam($data);
        }

        /* ---------- KONTAK ---------- */
        if ($this->cocok($teks, [
            'kontak', 'hubungi', 'telepon', 'telp', 'whatsapp',
            'email', 'instagram', 'facebook', 'sosmed',
        ])) {
            return $this->kontak($data);
        }

        /* ---------- VISI & MISI ---------- */
        if ($this->cocok($teks, [
            'visi', 'misi', 'tujuan', 'profil sekolah',
        ])) {
            return $this->profil($data);
        }

        /* ---------- BERITA ---------- */
        if ($this->cocok($teks, [
            'berita', 'informasi terbaru', 'kegiatan terbaru',
            'pengumuman sekolah',
        ])) {
            return $this->berita($data);
        }

        /* ---------- BELUM TAHU ---------- */
        return $this->ringkasan($data);
    }

    /* =====================================================
       PEMERINTAH TOPIK
       ===================================================== */

    protected function syarat(array $data): array
    {
        $reply = "Syarat pendaftaran "
            . ($data['nama_sekolah'] ?? 'SMK PGRI 3 Denpasar')
            . ":\n";

        $no = 1;

        foreach ((array) ($data['syarat_pendaftaran'] ?? []) as $item) {
            $reply .= $no . '. ' . $item . "\n";
            $no++;
        }

        if ($no === 1) {
            return $this->belumAda(
                'syarat pendaftaran',
                $data
            );
        }

        $reply .= "\nInfo: mungkin masih ada syarat tambahan yang belum "
            . "tercantum. Data resmi bisa berubah, jadi konfirmasi "
            . "ke panitia pendaftaran lewat WhatsApp sekolah.";

        return [
            'reply' => $reply,
            'suggestions' => [
                'Biaya pendaftaran',
                'Jurusan yang tersedia',
                'Jadwal PPDB',
            ],
        ];
    }

    protected function biaya(array $data): array
    {
        $biaya = (array) ($data['biaya_pendaftaran'] ?? []);

        if ($biaya === []) {
            return $this->belumAda('biaya pendaftaran', $data);
        }

        $reply = "Biaya pendaftaran "
            . ($data['nama_sekolah'] ?? 'SMK PGRI 3 Denpasar')
            . ":\n";

        foreach ($biaya as $nama => $nilai) {
            if ($nama === 'catatan') {
                continue;
            }

            $reply .= '- ' . $this->judul($nama) . ': ' . $nilai . "\n";
        }

        if (! empty($biaya['catatan'])) {
            $reply .= "\n" . $biaya['catatan'];
        }

        $reply .= "\n\nNominal resmi bisa berubah - konfirmasi ke "
            . "panitia sebelum membayar. Data biaya daftar ulang "
            . "sudah tercantum di atas.";

        if ($this->belumTerisi($data, 'biaya_pendaftaran')) {
            $reply .= "\n\nUntuk rincian komponen biaya dan biaya "
                . "pendaftaran awal, data resminya belum saya punya - "
                . "silakan hubungi sekolah lewat WhatsApp.";
        }

        return [
            'reply' => $reply,
            'suggestions' => [
                'Syarat pendaftaran',
                'Jurusan yang tersedia',
                'Hubungi sekolah',
            ],
        ];
    }

    protected function jurusan(array $data): array
    {
        $daftar = (array) ($data['jurusan'] ?? []);

        if ($daftar === []) {
            return $this->belumAda('jurusan', $data);
        }

        $reply = "Jurusan yang tersedia di "
            . ($data['nama_sekolah'] ?? 'SMK PGRI 3 Denpasar')
            . ":\n\n";

        $no = 1;

        foreach ($daftar as $item) {
            $reply .= $no . '. ' . ($item['nama'] ?? '-');

            if (! empty($item['deskripsi'])) {
                $reply .= ' - ' . $this->ringkas(
                    (string) $item['deskripsi'],
                    160
                );
            }

            $reply .= "\n";

            if (! empty($item['prospek_karier'])
                && is_array($item['prospek_karier'])) {
                $reply .= '   Prospek karier: '
                    . implode('; ', array_slice(
                        $this->judulKarier($item['prospek_karier']),
                        0,
                        3
                    ))
                    . "\n";
            }

            $no++;
        }

        $reply .= "\nDetail kompetensi dan fasilitas tiap jurusan "
            . "bisa ditanyakan lagi.";

        return [
            'reply' => $reply,
            'suggestions' => [
                'Fasilitas',
                'Ekstrakurikuler',
                'Biaya pendaftaran',
            ],
        ];
    }

    protected function alamat(array $data): array
    {
        $alamat = (array) ($data['alamat'] ?? []);

        if (empty($alamat['alamat_lengkap'])) {
            return $this->belumAda('alamat sekolah', $data);
        }

        $reply = 'Alamat sekolah: '
            . $alamat['alamat_lengkap'];

        if (! empty($alamat['google_maps'])) {
            $reply .= "\nPeta: " . $alamat['google_maps'];
        }

        return [
            'reply' => $reply,
            'suggestions' => [
                'Jam sekolah',
                'Fasilitas',
                'Hubungi sekolah',
            ],
        ];
    }

    protected function ekstrakurikuler(array $data): array
    {
        $daftar = (array) ($data['ekstrakurikuler'] ?? []);

        if ($daftar === []) {
            return $this->belumAda('ekstrakurikuler', $data);
        }

        $reply = 'Ekstrakurikuler yang tersedia: '
            . implode(', ', $daftar)
            . ".\n\nPendaftaran kegiatan dilakukan di sekolah - "
            . 'tanyakan langsung ke sekolah lewat WhatsApp.';

        return [
            'reply' => $reply,
            'suggestions' => [
                'Fasilitas',
                'Jam sekolah',
                'Jurusan yang tersedia',
            ],
        ];
    }

    protected function fasilitas(array $data): array
    {
        $daftar = (array) ($data['fasilitas'] ?? []);

        if ($daftar === []) {
            return $this->belumAda('fasilitas', $data);
        }

        $reply = 'Fasilitas sekolah: ' . implode(', ', $daftar) . ".";

        $detail = (array) ($data['fasilitas_detail_dari_database'] ?? []);

        if ($detail !== []) {
            $nama = [];

            foreach ($detail as $item) {
                $nama[] = $item['nama'] ?? '';
            }

            $reply .= "\n\nDetail fasilitas yang tercatat: "
                . implode(', ', array_filter($nama)) . ".";
        }

        return [
            'reply' => $reply,
            'suggestions' => [
                'Ekstrakurikuler',
                'Jam sekolah',
                'Jurusan yang tersedia',
            ],
        ];
    }

    protected function jam(array $data): array
    {
        $jam = (array) ($data['jam_sekolah'] ?? []);

        if (empty($jam['jam'])) {
            return $this->belumAda('jam sekolah', $data);
        }

        $reply = 'Jam sekolah: ' . $jam['jam'];

        if (! empty($jam['shift'])) {
            $reply .= ' (' . $jam['shift'] . ')';
        }

        $reply .= ".\n\nUntuk jam istirahat atau jadwal hari tertentu, "
            . "data resminya belum saya punya - silakan konfirmasi "
            . "ke sekolah lewat WhatsApp.";

        return [
            'reply' => $reply,
            'suggestions' => [
                'Alamat sekolah',
                'Ekstrakurikuler',
                'Hubungi sekolah',
            ],
        ];
    }

    protected function kontak(array $data): array
    {
        $kontak = (array) ($data['kontak'] ?? []);

        if ($kontak === []) {
            return $this->belumAda('kontak sekolah', $data);
        }

        $reply = 'Kontak sekolah:';

        foreach ($kontak as $nama => $nilai) {
            if (! is_string($nilai) || $nilai === '') {
                continue;
            }

            $reply .= "\n- " . $this->judul($nama) . ': ' . $nilai;
        }

        $reply .= "\n\nPakai tombol WhatsApp di pojok kanan bawah "
            . "untuk chat langsung.";

        return [
            'reply' => $reply,
            'suggestions' => [
                'Alamat sekolah',
                'Biaya pendaftaran',
                'Syarat pendaftaran',
            ],
        ];
    }

    protected function jadwalPpdb(array $data): array
    {
        $jadwal = $data['jadwal_ppdb'] ?? null;

        if (! is_string($jadwal) || trim($jadwal) === '') {
            return $this->belumAda('jadwal PPDB', $data);
        }

        return [
            'reply' => 'Jadwal PPDB: ' . $jadwal,
            'suggestions' => [
                'Syarat pendaftaran',
                'Biaya pendaftaran',
                'Hubungi sekolah',
            ],
        ];
    }

    protected function profil(array $data): array
    {
        $profil = (array) ($data['profil_sekolah'] ?? []);

        if (empty($profil['visi'])) {
            return $this->belumAda('visi dan misi sekolah', $data);
        }

        $reply = 'Visi: ' . $profil['visi'];

        if (! empty($profil['misi'])) {
            $reply .= "\n\nMisi:\n" . $profil['misi'];
        }

        return [
            'reply' => $reply,
            'suggestions' => [
                'Jurusan yang tersedia',
                'Fasilitas',
                'Hubungi sekolah',
            ],
        ];
    }

    protected function berita(array $data): array
    {
        $berita = (array) (
            ($data['informasi_terbaru']['berita'] ?? [])
        );

        if ($berita === []) {
            return $this->belumAda('berita terbaru', $data);
        }

        $reply = 'Informasi terbaru:';

        $no = 1;

        foreach (array_slice($berita, 0, 5) as $item) {
            $reply .= "\n" . $no . '. ' . ($item['judul'] ?? '-');

            if (! empty($item['tanggal'])) {
                $reply .= ' (' . $item['tanggal'] . ')';
            }

            if (! empty($item['halaman'])) {
                $reply .= "\n   " . $item['halaman'];
            }

            $no++;
        }

        return [
            'reply' => $reply,
            'suggestions' => [
                'Jurusan yang tersedia',
                'Fasilitas',
                'Hubungi sekolah',
            ],
        ];
    }

    /**
     * Jawaban umum saat topik tidak dikenali.
     */
    protected function ringkasan(array $data): array
    {
        $reply = "Hai, aku Trigriska AI, asisten AI "
            . ($data['nama_sekolah'] ?? 'SMK PGRI 3 Denpasar')
            . ".\n\nAku bisa bantu info: syarat pendaftaran, biaya, "
            . "jurusan, alamat, ekstrakurikuler, fasilitas, jam sekolah, "
            . "dan kontak sekolah.\n\nMau tanya yang mana?";

        return [
            'reply' => $reply,
            'suggestions' => [
                'Syarat pendaftaran',
                'Biaya pendaftaran',
                'Jurusan yang tersedia',
            ],
        ];
    }

    /**
     * Jawaban jujur untuk bagian yang datanya belum ada.
     */
    protected function belumAda(string $topik, array $data): array
    {
        return [
            'reply' => 'Data resmi untuk ' . $topik . ' belum saya punya. '
                . 'Silakan hubungi sekolah lewat WhatsApp untuk '
                . 'informasi paling akurat.',
            'suggestions' => [
                'Hubungi sekolah',
                'Syarat pendaftaran',
                'Jurusan yang tersedia',
            ],
        ];
    }

    /* =====================================================
       BANTUAN
       ===================================================== */

    protected function cocok(string $teks, array $kataKunci): bool
    {
        foreach ($kataKunci as $kata) {
            if ($kata !== '' && str_contains($teks, $kata)) {
                return true;
            }
        }

        return false;
    }

    protected function judul(string $kunci): string
    {
        return ucwords(str_replace('_', ' ', $kunci));
    }

    protected function judulKarier(array $daftar): array
    {
        $hasil = [];

        foreach ($daftar as $item) {
            /* Format database: "Front Office Agent Melayani ..." */
            if (preg_match('/^([A-Za-z0-9 .()\/&-]{3,40}?)\s{2,}(.+)$/u', (string) $item, $m)) {
                $hasil[] = $m[1] . ' - ' . $m[2];

                continue;
            }

            $hasil[] = (string) $item;
        }

        return $hasil;
    }

    protected function ringkas(string $teks, int $maks): string
    {
        $teks = trim(preg_replace('/\s+/', ' ', $teks));

        if (mb_strlen($teks) <= $maks) {
            return $teks;
        }

        $potong = mb_substr($teks, 0, $maks);

        $spasi = mb_strrpos($potong, ' ');

        if ($spasi !== false) {
            $potong = mb_substr($potong, 0, $spasi);
        }

        return rtrim($potong, ' ,.;:') . '...';
    }

    protected function belumTerisi(array $data, string $cari): bool
    {
        foreach ((array) ($data['_bagian_belum_terisi'] ?? []) as $item) {
            if (str_contains((string) $item, $cari)) {
                return true;
            }
        }

        return false;
    }
}
