<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\TrigriskaJawabLokal;
use App\Services\TrigriskaKnowledge;
use App\Services\TrigriskaLlm;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * Endpoint chat Trigriska AI.
 *
 * Frontend memanggil POST /api/chat dengan:
 *   { "messages": [ { "role": "user", "content": "..." } ] }
 *
 * Server yang memanggil API LLM. API key hanya ada
 * di environment variable server (TRIGRISKA_API_KEY)
 * dan TIDAK PERNAH dikirim ke browser.
 */
class ChatController extends Controller
{
    /**
     * Pesan error yang ramah untuk pengguna.
     */
    protected const PESAN_ERROR =
        'Maaf, Trigriska AI sedang sibuk. '
        . 'Silakan coba lagi atau hubungi kami lewat WhatsApp.';

    public function __construct(
        protected TrigriskaKnowledge $knowledge,
        protected TrigriskaJawabLokal $jawabLokal,
        protected TrigriskaLlm $llm
    ) {
    }

    /**
     * Jawab pertanyaan pengguna.
     */
    public function chat(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'messages' => ['required', 'array', 'min:1', 'max:40'],
            'messages.*.role' => [
                'required',
                'string',
                'in:user,assistant,bot',
            ],
            'messages.*.content' => [
                'required',
                'string',
                'max:' . config('trigriska.max_message_length'),
            ],
        ]);

        $riwayat = $this->siapkanRiwayat($validated['messages']);

        if ($riwayat === []) {
            return response()->json([
                'reply' => self::PESAN_ERROR,
                'suggestions' => [],
                'error' => true,
            ]);
        }

        $pertanyaanTerakhir = '';

        foreach (array_reverse($riwayat) as $pesan) {
            if ($pesan['role'] === 'user') {
                $pertanyaanTerakhir = $pesan['content'];
                break;
            }
        }

        $apiKey = trim((string) config('trigriska.api_key'));

        /* ---------- Tanpa API key: jawab dari data ---------- */
        if (! $apiKey) {
            Log::warning(
                'Trigriska: TRIGRISKA_API_KEY belum diisi, '
                . 'pertanyaan dijawab dari data sekolah.'
            );

            $this->catatPertanyaan($pertanyaanTerakhir, 'data-lokal');

            return $this->jawabDariData($pertanyaanTerakhir);
        }

        /*
         | LLM terakhir bermasalah (key salah, kuota
         | habis, server LLM down). Untuk 10 menit
         | berikutnya langsung dijawab dari data
         | sekolah supaya pengguna tetap dapat
         | jawaban dan tidak menunggu gagal.
         */
        if (Cache::get('trigriska.llm_gagal')) {
            $this->catatPertanyaan($pertanyaanTerakhir, 'llm-dinonaktifkan');

            return $this->jawabDariData($pertanyaanTerakhir);
        }

        /* ---------- Panggil LLM ---------- */
        try {
            $hasil = $this->llm->tanya(
                $riwayat,
                $this->systemPrompt()
            );
        } catch (\Throwable $e) {
            Log::error('Trigriska: gagal memanggil LLM. ' . $e->getMessage());

            $this->catatPertanyaan($pertanyaanTerakhir, 'gagal');

            /* Nonaktifkan LLM sementara supaya
               pertanyaan berikutnya tidak mengulang
               kegagalan yang sama. */
            Cache::put(
                'trigriska.llm_gagal',
                true,
                now()->addMinutes((int) config('trigriska.llm_cooldown', 10))
            );

            /* Fallback: jawab dari data sekolah supaya
               pengguna tetap mendapat informasi. */
            return $this->jawabDariData($pertanyaanTerakhir);
        }

        $this->catatPertanyaan($pertanyaanTerakhir, 'ok');

        return response()->json([
            'reply' => $hasil['reply'],
            'suggestions' => $hasil['suggestions'],
            'error' => false,
        ]);
    }

    /**
     * Jawab pertanyaan langsung dari data sekolah
     * (dipakai saat LLM tidak tersedia).
     */
    protected function jawabDariData(string $pertanyaan): JsonResponse
    {
        $hasil = $this->jawabLokal->jawab(
            $pertanyaan,
            $this->knowledge->semua()
        );

        return response()->json([
            'reply' => $hasil['reply'],
            'suggestions' => $hasil['suggestions'],
            'error' => false,
        ]);
    }

    /**
     * Siapkan riwayat: hanya pesan terakhir, tanpa
     * data pribadi, dan dibersihkan dari spasi excess.
     */
    protected function siapkanRiwayat(array $messages): array
    {
        $jumlah = (int) config('trigriska.context_messages');

        $messages = array_slice($messages, -$jumlah);

        $bersih = [];

        foreach ($messages as $pesan) {
            $isi = trim(strip_tags((string) $pesan['content']));

            if ($isi === '') {
                continue;
            }

            /* Buang data pribadi yang tidak perlu. */
            $isi = $this->sensor($isi);

            $bersih[] = [
                'role' => $pesan['role'] === 'user'
                    ? 'user'
                    : 'assistant',
                'content' => mb_substr($isi, 0, config('trigriska.max_message_length')),
            ];
        }

        return $bersih;
    }

    /**
     * Sensor data pribadi sederhana (NIK, email, nomor
     * panjang) supaya tidak ikut tersimpan di log
     * maupun dikirim ke LLM.
     */
    protected function sensor(string $teks): string
    {
        $teks = preg_replace(
            '/\b\d{16}\b/',
            '[nomor pribadi dihapus]',
            $teks
        );

        $teks = preg_replace(
            '/\b[\w.+-]+@[\w-]+\.[\w.]+\b/',
            '[email dihapus]',
            $teks
        );

        return $teks;
    }

    /**
     * System prompt + data sekolah.
     */
    protected function systemPrompt(): string
    {
        $prompt = '';

        if (is_file((string) config('trigriska.system_prompt_path'))) {
            $prompt = (string) file_get_contents(
                (string) config('trigriska.system_prompt_path')
            );
        }

        $prompt .= "\n\n---\n";
        $prompt .= "DATA SEKOLAH (sumber kebenaran, JSON):\n";
        $prompt .= $this->knowledge->sebagaiTeks();

        return $prompt;
    }

    /**
     * Catat pertanyaan ke berkas log (JSONL) supaya
     * admin bisa melihat pertanyaan yang sering muncul
     * dan data yang masih kurang.
     */
    protected function catatPertanyaan(string $pertanyaan, string $status): void
    {
        if (trim($pertanyaan) === '') {
            return;
        }

        $baris = [
            'waktu' => now()->toIso8601String(),
            'pertanyaan' => mb_substr($pertanyaan, 0, 300),
            'status' => $status,
        ];

        $path = (string) config('trigriska.log_path');

        try {
            $folder = dirname($path);

            if (! is_dir($folder)) {
                @mkdir($folder, 0755, true);
            }

            @file_put_contents(
                $path,
                json_encode($baris, JSON_UNESCAPED_UNICODE) . PHP_EOL,
                FILE_APPEND | LOCK_EX
            );
        } catch (\Throwable $e) {
            Log::warning('Trigriska: gagal menulis log. ' . $e->getMessage());
        }
    }
}
