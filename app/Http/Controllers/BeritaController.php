<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\BeritaComment;
use App\Models\BeritaLike;
use App\Models\BeritaView;
use App\Traits\IdentifiesVisitor;
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    use IdentifiesVisitor;

    /**
     * Daftar berita.
     */
    public function index()
    {
        $items = Berita::aktif()
            ->terbaru()
            ->paginate(12);

        return view('berita.index', [
            'items' => $items,
        ]);
    }


    /**
     * Detail berita.
     *
     * Setiap kunjungan dicatat supaya bisa
     * menampilkan jumlah yang membaca.
     * Pencatatan dilakukan satu kali
     * per pembaca per hari.
     */
    public function show(Berita $berita)
    {
        abort_if(
            !$berita->is_active,
            404
        );

        $sidik = $this->visitorFingerprint();

        $sudahDilihat = BeritaView::query()
            ->where('berita_id', $berita->id)
            ->where('fingerprint', $sidik)
            ->whereDate('created_at', now()->toDateString())
            ->exists();

        if (! $sudahDilihat) {
            /*
             | Catat pakai updateOrCreate supaya aman
             | kalau row-nya sebenarnya sudah ada.
             |
             | Sebelumnya memakai create(). Kalau
             | ada dua request berdekatan (mis. saat
             | user reload cepat atau ada prefetch),
             | keduanya lolos pemeriksaan exists()
             | lalu create() kedua gagal dengan
             | "Duplicate entry" dan halaman jadi 500.
             |
             | Unique index berita_views_unik_harian
             | (berita_id + fingerprint + updated_at)
             | yang jadi jaring pengaman.
             */
            BeritaView::updateOrCreate(
                [
                    'berita_id' => $berita->id,
                    'fingerprint' => $sidik,
                ],
                []
            );
        }

        $sudahLike = BeritaLike::query()
            ->where('berita_id', $berita->id)
            ->where('fingerprint', $sidik)
            ->exists();

        /*
         | Berita terbaru untuk blok "Berita
         | Terbaru" ala halaman media.
         */
        $beritaTerbaru = Berita::aktif()
            ->terbaru()
            ->where('id', '!=', $berita->id)
            ->limit(4)
            ->get();

        return view('berita.show', [
            'berita' => $berita,
            'sudahLike' => $sudahLike,
            'jumlahLike' => $berita->likes()->count(),
            'jumlahDilihat' => $berita->views()->count(),
            'beritaTerbaru' => $beritaTerbaru,
            'komentar' => $berita->comments()
                ->aktif()
                ->terbaru()
                ->get(),
        ]);
    }


    /**
     * Suka atau batal suka.
     */
    public function toggleLike(
        Request $request,
        Berita $berita
    ) {
        $sidik = $this->visitorFingerprint();

        $ada = BeritaLike::query()
            ->where('berita_id', $berita->id)
            ->where('fingerprint', $sidik)
            ->first();

        if ($ada) {
            $ada->delete();

            $status = 'dibatalkan';
        } else {
            BeritaLike::create([
                'berita_id' => $berita->id,
                'fingerprint' => $sidik,
            ]);

            $status = 'ditambahkan';
        }

        /*
         | Dipakai oleh JavaScript (fetch),
         | jadi balasannya JSON.
        */
        if ($request->expectsJson()) {
            return response()->json([
                'sukses' => true,
                'status' => $status,
                'sudah_like' => $ada === null,
                'jumlah' => $berita->likes()->count(),
            ]);
        }

        return back();
    }


    /**
     * Simpan komentar pembaca.
     */
    public function komentar(
        Request $request,
        Berita $berita
    ) {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'nullable|email|max:150',
            'pesan' => 'required|string|min:3|max:1000',
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'pesan.required' => 'Komentar wajib diisi.',
            'pesan.min' => 'Komentar minimal 3 karakter.',
            'email.email' => 'Format email tidak valid.',
        ]);

        BeritaComment::create([
            'berita_id' => $berita->id,
            'nama' => $data['nama'],
            'email' => $data['email'] ?? null,
            'pesan' => $data['pesan'],
            'fingerprint' => $this->visitorFingerprint(),
            'is_active' => true,
        ]);

        return back()->with(
            'sukses',
            'Komentar Anda berhasil dikirim.'
        );
    }
}