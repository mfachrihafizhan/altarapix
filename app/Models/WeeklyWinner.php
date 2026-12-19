<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['week_start', 'photo_id', 'position', 'likes_count', 'comments_count'])]
class WeeklyWinner extends Model
{
    protected function casts(): array
    {
        return [
            'week_start' => 'date',
        ];
    }

    public function photo(): BelongsTo
    {
        return $this->belongsTo(Photo::class);
    }
}
