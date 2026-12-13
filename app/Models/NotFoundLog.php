<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['path', 'method', 'hits', 'last_seen_at'])]
class NotFoundLog extends Model
{
    protected function casts(): array
    {
        return [
            'last_seen_at' => 'datetime',
        ];
    }

    /**
     * Record a 404, aggregated per (path, method). Never throws.
     */
    public static function record(string $path, string $method): void
    {
        if (! self::shouldLog($path, $method)) {
            return;
        }

        try {
            $normalized = '/'.ltrim($path, '/');

            $log = self::firstOrNew([
                'path' => mb_substr($normalized, 0, 255),
                'method' => strtoupper($method),
            ]);

            $log->hits = ($log->hits ?? 0) + 1;
            $log->last_seen_at = now();
            $log->save();
        } catch (\Throwable) {
            // ignore
        }
    }

    /**
     * Skip asset requests and common bot/scanner probes so real 404s stand out.
     */
    private static function shouldLog(string $path, string $method): bool
    {
        if (strtoupper($method) !== 'GET') {
            return false;
        }

        if (preg_match('/\.(css|js|mjs|map|png|jpe?g|gif|svg|ico|webp|avif|woff2?|ttf|otf|eot|txt|xml|json|webmanifest)$/i', $path)) {
            return false;
        }

        if (preg_match('#(^|/)(\.env|\.git|wp-admin|wp-login|wp-content|wp-includes|xmlrpc\.php|phpmyadmin|myadmin|\.ds_store)#i', $path)) {
            return false;
        }

        return true;
    }
}
