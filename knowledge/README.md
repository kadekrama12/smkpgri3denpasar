# Basis Pengetahuan Trigriska AI

Berkas ini dipakai **server** (bukan browser) untuk menyusun konteks
yang dikirim ke model AI setiap kali ada pertanyaan.

## Cara kerja jawaban

| Kondisi | Yang terjadi |
|---|---|
| `TRIGRISKA_API_KEY` terisi di `.env` | AI menjawab dengan bantuan model LLM ( understands pertanyaan bebas & typos) |
| `TRIGRISKA_API_KEY` kosong / LLM gagal | Pertanyaan dicocokkan dengan kata kunci ke DATA SEKOLAH lalu dijawab langsung dari data (`TrigriskaJawabLokal`) |

Jadi **chat tetap berfungsi walau API key belum diisi** - jawabannya
berasal dari data sekolah di bawah. Begitu API key diisi, jawabannya
menjadi lebih luwes (bisa menerima pertanyaan bebas, typo, dan
bahasa santai).


## Isi folder

| Berkas | Isi |
|---|---|
| `sekolah.json` | Data sekolah yang diisi admin (dengan placeholder) |
| `system-prompt.txt` | Aturan/perilaku Trigriska AI |

## Cara admin mengisi data

1. Buka `knowledge/sekolah.json`.
2. Ganti setiap nilai `[ISI DATA SEKOLAH: ...]` dengan data sebenarnya.
3. Simpan. Perubahan langsung dipakai pada pertanyaan berikutnya
   (tidak perlu deploy ulang, tidak perlu restart server).

## Bagian di berkas

| Key | Isi | Sumber |
|---|---|---|
| `nama_sekolah` | nama sekolah | isi manual |
| `syarat_pendaftaran` | daftar berkas syarat | isi manual |
| `biaya_pendaftaran` | biaya daftar ulang & pendaftaran awal | isi manual |
| `jurusan` | nama jurusan | isi manual (detailnya dari database) |
| `alamat` | alamat + tautan peta | alamat manual, peta dari database |
| `ekstrakurikuler` | daftar kegiatan | isi manual |
| `fasilitas` | daftar fasilitas | isi manual |
| `jam_sekolah` | shift, jam masuk-pulang | isi manual |
| `kontak` | telepon, WhatsApp, email | dari database (Dashboard &gt; Pengaturan) |
| `jadwal_ppdb` | tanggal pendaftaran, tes, pengumuman | isi manual |
| `faq` | tanya-jawab singkat | isi manual |

## Yang otomatis dari database

Nilai yang masih bertanda placeholder otomatis diisi dari
database website, jadi tidak perlu diketik manual:

- `jurusan[].deskripsi`, `jurusan[].prospek_karier` (plus kompetensi &
  fasilitas jurusan) dari tabel `program_keahlian`
- `alamat.google_maps` dari tabel `pengaturan`
- `kontak.*` dari tabel `pengaturan`
- `profil_sekolah.visi` & `misi` dari tabel `visi_misi`
- `fasilitas_detail_dari_database` dari tabel `fasilitas`
- `ekstrakurikuler_detail_dari_database` dari tabel `kesiswaan`
- `informasi_terbaru.berita` - 5 berita terbaru dari tabel `berita`

## Placeholder yang masih kosong

Nilai placeholder TIDAK PERNAH dikirim ke AI. Daftar bagian yang
belum terisi dikirim terpisah sebagai `_bagian_belum_terisi`, supaya
Trigriska AI tahu bagian mana yang belum ada datanya dan mengarahkan
pengguna ke WhatsApp sekolah - bukan menebak.

Saat ini bagian yang masih perlu diisi:

- `syarat_pendaftaran` - syarat tambahan (ijazah/SKL, surat sehat, dll)
- `biaya_pendaftaran.biaya_pendaftaran_awal`
- `biaya_pendaftaran.rincian`
- `jam_sekolah.catatan`
- `jadwal_ppdb`

## Log pertanyaan

Setiap pertanyaan pengguna dicatat di:

```
storage/logs/trigriska-questions.log
```

Format JSON per baris (tanpa data pribadi - NIK/email/nomor
panjang otomatis disensor). Dipakai admin untuk melihat
pertanyaan yang sering muncul dan data yang masih kurang.

```bash
# 10 pertanyaan terakhir
tail -n 10 storage/logs/trigriska-questions.log
```
