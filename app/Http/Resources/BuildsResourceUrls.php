<?php

namespace App\Http\Resources;

trait BuildsResourceUrls
{
    protected static function buildCoverUrl(?string $cover): ?string
    {
        if ($cover === null || $cover === '') {
            return null;
        }

        if (str_starts_with($cover, 'http://') || str_starts_with($cover, 'https://')) {
            return $cover;
        }

        $baseUrl = rtrim(config('app.be_url'), '/');

        return $baseUrl . $cover;
    }

    protected static function buildProfileLink(?string $path): ?string
    {
        if ($path === null || $path === '') {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        $baseUrl = rtrim(config('app.be_url'), '/');
        $cleanPath = ltrim($path, '/');

        if (str_starts_with($cleanPath, 'api/assets/')) {
            return $baseUrl . '/' . $cleanPath;
        }

        return $baseUrl . '/api/assets/' . $cleanPath;
    }
}