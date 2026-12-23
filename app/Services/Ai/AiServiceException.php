<?php

namespace App\Services\Ai;

use RuntimeException;

/**
 * Kesalahan layanan AI dengan pesan yang aman ditampilkan ke pengguna
 * (tidak pernah memuat API key atau isi balasan mentah).
 */
class AiServiceException extends RuntimeException
{
}