<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[Fillable(['query', 'results_count', 'user_id'])]
class SearchLog extends Model
{
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Record a search. Never throws — logging must not break the page.
     */
    public static function record(string $query, int $resultsCount, ?int $userId = null): void
    {
        try {
            self::create([
                'query' => Str::limit($query, 250, ''),
                'results_count' => $resultsCount,
                'user_id' => $userId,
            ]);
        } catch (\Throwable) {
            // ignore
        }
    }
}
