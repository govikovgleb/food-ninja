<?php

namespace App\Services;

use InvalidArgumentException;

class UrlNormalizer
{
    private const BLOCKED_SCHEMES = ['javascript:', 'data:', 'file:'];

    public function normalize(string $url): string
    {
        $url = trim($url);

        foreach (self::BLOCKED_SCHEMES as $scheme) {
            if (stripos($url, $scheme) === 0) {
                throw new InvalidArgumentException("URL scheme '{$scheme}' is not allowed.");
            }
        }

        if (!preg_match('~^https?://~i', $url)) {
            $url = 'https://' . $url;
        }

        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            throw new InvalidArgumentException('Invalid URL provided.');
        }

        return $url;
    }
}
