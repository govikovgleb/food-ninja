<?php

namespace App\Generators;

use App\Models\Link;
use RuntimeException;

class ShortCodeGenerator
{
    private const CHARACTERS = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    private const CODE_LENGTH = 7;
    private const MAX_RETRIES = 10;

    public function generate(): string
    {
        for ($i = 0; $i < self::MAX_RETRIES; $i++) {
            $code = $this->generateRandomCode();

            if (!Link::where('short_code', $code)->exists()) {
                return $code;
            }
        }

        throw new RuntimeException('Failed to generate unique short code after ' . self::MAX_RETRIES . ' attempts.');
    }

    private function generateRandomCode(): string
    {
        $code = '';
        $maxIndex = strlen(self::CHARACTERS) - 1;

        for ($i = 0; $i < self::CODE_LENGTH; $i++) {
            $code .= self::CHARACTERS[random_int(0, $maxIndex)];
        }

        return $code;
    }
}
