<?php

namespace App\Console\Commands;

use App\Services\TrigriskaJawabLokal;
use App\Services\TrigriskaKnowledge;
use App\Services\TrigriskaLlm;
use Illuminate\Console\Command;

/**
 * Uji koneksi Trigriska AI dari server.
 *
 * Contoh:
 *   php artisan trigriska:tes "apa saja jurusan di sekolah ini?"
 *
 * Kalau API key belum diisi, perintah ini memakai
 * penjawab lokal (dari data sekolah).
 */
class TrigriskaTesCommand extends Command
{
    protected $signature = 'trigriska:tes
                            {pertanyaan? : Pertanyaan yang mau diuji}';

    protected $description = 'Uji Trigriska AI dari command line (cek API key + data sekolah)';

    public function handle(
        TrigriskaKnowledge $knowledge,
        TrigriskaJawabLokal $jawabLokal,
        TrigriskaLlm $llm
    ): int {
        $pertanyaan = (string) ($this->argument('pertanyaan')
            ?: 'Apa saja jurusan yang tersedia?');

        $apiKey = config('trigriska.api_key');

        $this->line('');
        $this->line('== Konfigurasi ==');
        $this->line('Model        : ' . config('trigriska.model'));
        $this->line('Base URL     : ' . config('trigriska.base_url'));
        $this->line('API key      : '
            . ($apiKey
                ? 'TERISI (akhir: ...' . substr((string) $apiKey, -6) . ')'
                : 'KOSONG -> akan pakai penjawab lokal dari data sekolah'));
        $this->line('');

        if (! $apiKey) {
            $this->warn('TRIGRISKA_API_KEY belum diisi di .env.');
            $this->line('Isi dulu di .env lalu jalankan: php artisan config:clear');
            $this->line('');
            $this->line('== Jawaban dari data sekolah (penjawab lokal) ==');
        }

        $data = $knowledge->semua();

        $riwayat = [[
            'role' => 'user',
            'content' => $pertanyaan,
        ]];

        if ($apiKey) {
            $this->line('== Menguji koneksi ke LLM ... ==');

            try {
                $hasil = $llm->tanya(
                    $riwayat,
                    $this->systemPrompt($knowledge)
                );
            } catch (\Throwable $e) {
                $this->error('Gagal: ' . $e->getMessage());
                $this->line('');
                $this->line('== Jawaban dari data sekolah (penjawab lokal) ==');

                $hasil = $jawabLokal->jawab($pertanyaan, $data);
            }
        } else {
            $hasil = $jawabLokal->jawab($pertanyaan, $data);
        }

        $this->line('');
        $this->line('Pertanyaan: ' . $pertanyaan);
        $this->line('');
        $this->line($hasil['reply']);
        $this->line('');

        if (! empty($hasil['suggestions'])) {
            $this->line('Saran pertanyaan lanjutan:');
            $this->line('  - ' . implode("\n  - ", $hasil['suggestions']));
            $this->line('');
        }

        $this->line('Data sekolah yang terkirim: '
            . strlen(json_encode($data)) . ' karakter');
        $this->line('Bagian yang datanya belum ada: '
            . implode(', ', $data['_bagian_belum_terisi'] ?? []));

        return Command::SUCCESS;
    }

    protected function systemPrompt(TrigriskaKnowledge $knowledge): string
    {
        $prompt = '';

        if (is_file((string) config('trigriska.system_prompt_path'))) {
            $prompt = (string) file_get_contents(
                (string) config('trigriska.system_prompt_path')
            );
        }

        $prompt .= "\n\n---\n";
        $prompt .= "DATA SEKOLAH (sumber kebenaran, JSON):\n";
        $prompt .= $knowledge->sebagaiTeks();

        return $prompt;
    }
}
