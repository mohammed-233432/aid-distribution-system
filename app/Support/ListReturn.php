<?php

namespace App\Support;

use Illuminate\Http\Request;

final class ListReturn
{
    /**
     * Return to the exact index URL that submitted the action, while preventing
     * open redirects and redirects to unrelated application pages.
     */
    public static function url(Request $request, string $indexRoute, array $fallbackQuery = []): string
    {
        $fallback = route($indexRoute, $fallbackQuery);
        $candidate = $request->input('return_to');

        if (! is_string($candidate) || $candidate === '' || ! str_starts_with($candidate, '/') || str_starts_with($candidate, '//')) {
            return $fallback;
        }

        $parts = parse_url($candidate);
        $expectedPath = parse_url(route($indexRoute), PHP_URL_PATH);

        if ($parts === false || isset($parts['scheme']) || isset($parts['host']) || ($parts['path'] ?? null) !== $expectedPath) {
            return $fallback;
        }

        return url($candidate);
    }
}
