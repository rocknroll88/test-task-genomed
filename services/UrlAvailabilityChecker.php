<?php

namespace app\services;

class UrlAvailabilityChecker
{
    public function isAvailable(string $url): bool
    {
        if (!function_exists('curl_init')) {
            return false;
        }

        $statusCode = $this->request($url, true);
        if ($statusCode === 405 || $statusCode === 0) {
            $statusCode = $this->request($url, false);
        }

        return $statusCode >= 200 && $statusCode < 400;
    }

    private function request(string $url, bool $headOnly): int
    {
        $ch = curl_init($url);
        if ($ch === false) {
            return 0;
        }

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS => 5,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_USERAGENT => 'Yii2ShortenerBot/1.0',
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_NOBODY => $headOnly,
        ]);

        if (!$headOnly) {
            curl_setopt($ch, CURLOPT_RANGE, '0-0');
        }

        curl_exec($ch);
        if (curl_errno($ch) !== 0) {
            curl_close($ch);
            return 0;
        }

        $statusCode = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        curl_close($ch);

        return $statusCode;
    }
}
