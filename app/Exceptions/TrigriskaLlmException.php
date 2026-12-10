<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Galat saat memanggil API LLM.
 *
 * Status HTTP disimpan supaya controller bisa
 * membedakan galat sementara (503, 429) dari
 * galat tetap (401: API key salah).
 */
class TrigriskaLlmException extends RuntimeException
{
    public function __construct(
        public int $status,
        string $message = ''
    ) {
        parent::__construct(
            $message !== ''
                ? $message
                : 'LLM HTTP ' . $status
        );
    }
}
