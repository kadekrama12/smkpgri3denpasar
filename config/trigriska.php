<?php

/*
|--------------------------------------------------------------------------
| KONFIGURASI TRIGRISKA AI (ASISTEN AI SEKOLAH)
|--------------------------------------------------------------------------
|
| Semua yang bersifat rahasia HANYA boleh ada di environment
| variable (.env) - JANGAN pernah menaruh API key di JavaScript
| browser, di file ini, atau di dalam repository.
|
| Environment variable yang dipakai:
|
|   TRIGRISKA_API_KEY      = API key LLM (WAJIB diisi server)
|   TRIGRISKA_MODEL        = nama model, default model hemat biaya
|   TRIGRISKA_BASE_URL     = endpoint LLM
|   TRIGRISKA_API_VERSION  = versi API LLM
|   TRIGRISKA_MAX_TOKENS   = batas panjang jawaban
|   TRIGRISKA_TIMEOUT      = batas waktu tunggu (detik)
|   TRIGRISKA_RATE_PER_MINUTE / TRIGRISKA_RATE_PER_DAY = rate limit
|   TRIGRISKA_WA_NUMBER    = nomor WhatsApp tanpa "+" (format internasional)
|
*/

return [

    /*
    | Kunci API. Hanya dibaca di server.
    |
    | Kalau dikosongkan, Trigriska AI tetap
    | menjawab langsung dari data sekolah
    | (penjawab lokal), hanya saja tidak
    | bisa menerima pertanyaan bebas.
    */
    'api_key' => env('TRIGRISKA_API_KEY'),

    /*
    | Model LLM. Default memakai model kecil
    | (hemat biaya) karena jawabannya singkat.
    |
    | Contoh:
    |   Anthropic : claude-3-5-haiku-latest
    |   Gemini    : gemini-3.8-flash
    */
    'model' => env(
        'TRIGRISKA_MODEL',
        'claude-3-5-haiku-latest'
    ),

    /*
    | Endpoint LLM. Format Automatically
    | menyesuaikan:
    |
    |   Anthropic :
    |     https://api.anthropic.com/v1/messages
    |
    |   Google Gemini (OpenAI-compatible):
    |     https://generativelanguage.googleapis.com/v1beta/openai/chat/completions
    |
    |   OpenRouter:
    |     https://openrouter.ai/api/v1/chat/completions
    */
    'base_url' => env(
        'TRIGRISKA_BASE_URL',
        'https://api.anthropic.com/v1/messages'
    ),

    'api_version' => env(
        'TRIGRISKA_API_VERSION',
        '2023-06-01'
    ),

    /*
    | Batas panjang jawaban (token).
    */
    'max_tokens' => (int) env('TRIGRISKA_MAX_TOKENS', 700),

    /*
    | Batas waktu tunggu jawaban (detik).
    */
    'timeout' => (int) env('TRIGRISKA_TIMEOUT', 20),

    /*
    | Berapa menit LLM dinonaktifkan setelah
    | gagal (key salah / kuota habis / server
    | LLM down). Selama itu pertanyaan dijawab
    | langsung dari data sekolah.
    */
    'llm_cooldown' => (int) env('TRIGRISKA_LLM_COOLDOWN', 10),

    /*
    | Batas panjang satu pesan pengguna.
    */
    'max_message_length' => 500,

    /*
    | Berapa pesan terakhir yang dikirim sebagai konteks.
    */
    'context_messages' => 10,

    /*
    | Rate limit per IP.
    */
    'rate_limit_per_minute' => (int) env(
        'TRIGRISKA_RATE_PER_MINUTE',
        20
    ),

    'rate_limit_per_day' => (int) env(
        'TRIGRISKA_RATE_PER_DAY',
        200
    ),

    /*
    | Nomor WhatsApp sekolah (tanpa "+", format
    | internasional, contoh: 6281234567890).
    |
    | Dipakai untuk tombol WhatsApp dan pesan error.
    */
    'whatsapp_number' => env(
        'TRIGRISKA_WA_NUMBER',
        '628xxxxxxxxxx'
    ),

    /*
    | Berkas basis pengetahuan + system prompt.
    */
    'knowledge_path' => base_path('knowledge/sekolah.json'),

    'system_prompt_path' => base_path('knowledge/system-prompt.txt'),

    /*
    | Berkas log pertanyaan (JSONL).
    */
    'log_path' => storage_path('logs/trigriska-questions.log'),

];
