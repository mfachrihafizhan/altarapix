<?php

namespace App\Console\Commands;

use App\Models\Photo;
use App\Models\WeeklyWinner;
use Carbon\Carbon;
use Illuminate\Console\Command;

class LockWeeklyWinners extends Command
{
    protected $signature = 'weekly:lock {--week= : Monday date (Y-m-d) of the week to lock; defaults to the most recent completed week}';

    protected $description = 'Lock the top 3 photos of a completed week (Mon–Sun) as that week\'s Photo of the Week.';

    public function handle(): int
    {
        $weekStart = $this->option('week')
            ? Carbon::parse($this->option('week'), config('app.timezone'))->startOfWeek(Carbon::MONDAY)
            : now()->startOfWeek(Carbon::MONDAY)->subWeek();

        $weekStartStr = $weekStart->toDateString();
        $weekEnd = $weekStart->copy()->addWeek();
        $weekEndStr = $weekStart->copy()->addDays(6)->toDateString();

        if (WeeklyWinner::where('week_start', $weekStartStr)->exists()) {
            $this->info("Week {$weekStartStr} already locked. Skipping.");

            return self::SUCCESS;
        }

        $photos = Photo::query()
            ->visible()
            ->withCount(['likes', 'comments'])
            ->where('created_at', '>=', $weekStart)
            ->where('created_at', '<', $weekEnd)
            ->orderByRaw('(likes_count + comments_count) DESC')
            ->orderByDesc('views_count')
            ->limit(3)
            ->get();

        if ($photos->isEmpty()) {
            $this->info("No visible photos in {$weekStartStr}–{$weekEndStr}. Nothing locked.");

            return self::SUCCESS;
        }

        foreach ($photos->values() as $i => $photo) {
            WeeklyWinner::create([
                'week_start' => $weekStartStr,
                'photo_id' => $photo->id,
                'position' => $i + 1,
                'likes_count' => $photo->likes_count,
                'comments_count' => $photo->comments_count,
            ]);
        }

        $this->info("Locked top {$photos->count()} for week {$weekStartStr}–{$weekEndStr}.");

        return self::SUCCESS;
    }
}
