<?php

namespace App\Services;

use App\Exceptions\TrigriskaLlmException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Pemanggil LLM untuk Trigriska AI.
 *
 * Mendukung 2 format API:
 *
 * 1. Anthropic (default)
 *    - URL    : https://api.anthropic.com/v1/messages
 *    - Header : x-api-key + anthropic-version
 *    - Body   : { model, max_tokens, system, messages[] }
 *
 * 2. OpenAI-compatible (Google Gemini, OpenRouter, dll)
 *    - URL    : .../openai/chat/completions
 *    - Header : Authorization: Bearer
 *    - Body   : { model, max_tokens, messages[] }
 *    - Catatan: system prompt jadi pesan pertama.
 *
 * Format dipilih otomatis dari TRIGRISKA_BASE_URL.
 */
class TrigriskaLlm
{
    /**
     * Panggil LLM dan kembalikan jawaban.
     *
     * @return array{reply: string, suggestions: array}
     */
    public function tanya(array $riwayat, string $systemPrompt): array
    {
        $baseUrl = (string) config('trigriska.base_url');

        $anthropic = $this->anthropic($baseUrl);

        /*
         | Galat sementara (server LLM overload /
         | rate limit / timeout) sering hilang dalam
         | hitungan detik. Satu kali percobaan ulang
         | jauh lebih baik daripada langsung gagal.
         */
        $percobaan = 0;

        while (true) {
            try {
                $respons = $anthropic
                    ? $this->tanyaAnthropic($riwayat, $systemPrompt)
                    : $this->tanyaOpenAi($riwayat, $systemPrompt);

                break;
            } catch (TrigriskaLlmException $e) {
                /*
                 | Galat sementara (503 / 429) biasanya
                 | hilang dalam hitungan detik, jadi
                 | layak dicoba ulang.
                 |
                 | Timeout (status 0) TIDAK dicoba
                 | ulang supaya pengguna tidak menunggu
                 | dua kali lipat.
                 */
                $sementara = in_array(
                    $e->status,
                    [429, 500, 502, 503, 504],
                    true
                );

                if ($percobaan < 1 && $sementara) {
                    $percobaan++;

                    Log::warning(
                        'Trigriska: LLM gagal sementara ('
                        . $e->status . '), mencoba lagi...'
                    );

                    sleep(2);

                    continue;
                }

                throw $e;
            }
        }

        return $this->urai($respons);
    }

    /**
     * Apakah endpoint ini format Anthropic?
     */
    protected function anthropic(string $baseUrl): bool
    {
        return str_contains($baseUrl, 'anthropic.com');
    }

    /**
     * Panggil API Anthropic.
     */
    protected function tanyaAnthropic(array $riwayat, string $systemPrompt): array
    {
        $respons = $this->kirim(function () use ($riwayat, $systemPrompt) {
            return Http::withHeaders([
                'x-api-key' => (string) config('trigriska.api_key'),
                'anthropic-version' => (string) config('trigriska.api_version'),
                'content-type' => 'application/json',
            ])
                ->timeout((int) config('trigriska.timeout'))
                ->connectTimeout(10)
                ->post((string) config('trigriska.base_url'), [
                    'model' => config('trigriska.model'),
                    'max_tokens' => (int) config('trigriska.max_tokens'),
                    'system' => $systemPrompt,
                    'messages' => $riwayat,
                ]);
        });

        if ($respons->failed()) {
            throw new TrigriskaLlmException(
                $respons->status(),
                'LLM HTTP ' . $respons->status() . ': '
                . substr((string) $respons->body(), 0, 300)
            );
        }

        return $respons->json() ?? [];
    }

    /**
     * Panggil API yang kompatibel dengan OpenAI.
     */
    protected function tanyaOpenAi(array $riwayat, string $systemPrompt): array
    {
        $pesan = array_merge(
            [['role' => 'system', 'content' => $systemPrompt]],
            $riwayat
        );

        $respons = $this->kirim(function () use ($pesan) {
            return Http::withToken((string) config('trigriska.api_key'))
                ->withHeaders([
                    'content-type' => 'application/json',
                ])
                ->timeout((int) config('trigriska.timeout'))
                ->connectTimeout(10)
                ->post((string) config('trigriska.base_url'), [
                    'model' => config('trigriska.model'),
                    'max_tokens' => (int) config('trigriska.max_tokens'),
                    'messages' => $pesan,
                ]);
        });

        if ($respons->failed()) {
            throw new TrigriskaLlmException(
                $respons->status(),
                'LLM HTTP ' . $respons->status() . ': '
                . substr((string) $respons->body(), 0, 300)
            );
        }

        return $respons->json() ?? [];
    }

    /**
     * Kirim permintaan HTTP dan ubah galat koneksi
     * (timeout, DNS, dll) jadi TrigriskaLlmException
     * supaya bisa dicoba ulang.
     */
    protected function kirim(callable $kirim): Response
    {
        try {
            return $kirim();
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            throw new TrigriskaLlmException(
                0,
                'LLM tidak bisa dihubungi: ' . $e->getMessage()
            );
        }
    }

    /**
     * Urai jawaban model (JSON) menjadi reply +
     * suggestions. Kalau model tidak mengembalikan JSON
     * yang valid, teksnya dipakai langsung.
     *
     * @return array{reply: string, suggestions: array}
     */
    public function urai(array $data): array
    {
        $teks = $this->teksJawaban($data);

        $json = json_decode(trim($teks), true);

        if (is_array($json) && isset($json['reply'])) {
            $suggestions = [];

            foreach ((array) ($json['suggestions'] ?? []) as $s) {
                $s = trim((string) $s);

                if ($s !== '') {
                    $suggestions[] = $s;
                }
            }

            return [
                'reply' => trim((string) $json['reply']),
                'suggestions' => array_slice($suggestions, 0, 3),
            ];
        }

        return [
            'reply' => $teks !== ''
                ? $teks
                : 'Maaf, Trigriska AI belum bisa menjawab.',
            'suggestions' => [],
        ];
    }

    /**
     * Ambil teks jawaban dari berbagai format respons.
     */
    protected function teksJawaban(array $data): string
    {
        /* Format Anthropic: content[] dengan type=text */
        foreach ((array) ($data['content'] ?? []) as $blok) {
            if (is_array($blok) && ($blok['type'] ?? '') === 'text') {
                return (string) ($blok['text'] ?? '');
            }
        }

        /* Format OpenAI: choices[0].message.content */
        $choices = $data['choices'] ?? [];

        if (is_array($choices) && isset($choices[0])) {
            $isi = $choices[0]['message']['content'] ?? '';

            if (is_string($isi)) {
                return $isi;
            }

            /* Beberapa model mengembalikan array bagian. */
            if (is_array($isi)) {
                $teks = '';

                foreach ($isi as $bagian) {
                    $teks .= $bagian['text'] ?? '';
                }

                return $teks;
            }
        }

        /* Format Gemini native: candidates[0].content.parts[] */
        $parts = $data['candidates'][0]['content']['parts'] ?? [];

        if (is_array($parts)) {
            $teks = '';

            foreach ($parts as $bagian) {
                $teks .= $bagian['text'] ?? '';
            }

            if ($teks !== '') {
                return $teks;
            }
        }

        /* Format teks polos. */
        if (isset($data['output_text']) && is_string($data['output_text'])) {
            return $data['output_text'];
        }

        Log::warning(
            'Trigriska: format respons LLM tidak dikenali: '
            . array_slice(array_keys($data), 0, 8)
        );

        return '';
    }
}
