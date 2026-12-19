<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use App\Models\SearchLog;
use App\Models\WeeklyWinner;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function index(Request $request): Response
    {
        // Cache the public home page for guests only. Logged-in users (including
        // admin) always get fresh data, so their nav/user state is never stale.
        $user = $request->user();

        $params = $request->query() ?: [];
        ksort($params);
        $cacheKey = 'home:'.md5(json_encode($params));

        $html = $user
            ? $this->renderHome($request)
            : Cache::remember($cacheKey, now()->addSeconds(60), fn () => $this->renderHome($request));

        return response($html);
    }

    private function renderHome(Request $request): string
    {
        $query = Photo::query()
            ->visible()
            ->with('user', 'airline', 'aircraft', 'airport')
            ->withCount(['likes', 'comments']);

        // Unified search: registration, airline, aircraft type, or airport.
        if ($q = trim((string) $request->query('q'))) {
            $query->where(function ($q2) use ($q) {
                $q2->where('registration', 'like', "%{$q}%")
                    ->orWhereHas('airline', fn ($a) => $a
                        ->where('name', 'like', "%{$q}%")
                        ->orWhere('icao', 'like', "%{$q}%"))
                    ->orWhereHas('aircraft', fn ($a) => $a
                        ->where('name', 'like', "%{$q}%"))
                    ->orWhereHas('airport', fn ($a) => $a
                        ->where('name', 'like', "%{$q}%")
                        ->orWhere('iata', 'like', "%{$q}%")
                        ->orWhere('icao', 'like', "%{$q}%"));
            });
        }

        $photos = $query->orderByDesc('created_at')->paginate(12)->withQueryString();

        if ($q !== '') {
            SearchLog::record($q, $photos->total(), $request->user()?->id);
        }

        // Photo of the Week is locked every Monday (see LockWeeklyWinners).
        // Show the most recently completed week's locked winner; before the
        // first lock ever runs, fall back to the live rolling 7-day top 3.
        $weekStart = now()->startOfWeek(\Carbon\Carbon::MONDAY)->subWeek();

        $lockedTopPhotos = WeeklyWinner::query()
            ->where('week_start', $weekStart->toDateString())
            ->whereHas('photo', fn ($q) => $q->where('status', 'visible'))
            ->with(['photo' => function ($q) {
                $q->with('user', 'airline', 'aircraft', 'airport')->withCount(['likes', 'comments']);
            }])
            ->orderBy('position')
            ->get()
            ->pluck('photo')
            ->filter()
            ->values();

        $topWeekRange = $weekStart->format('d M').' – '.$weekStart->copy()->addDays(6)->format('d M Y');

        if ($lockedTopPhotos->isNotEmpty()) {
            $topPhotos = $lockedTopPhotos;
        } else {
            $topPhotos = Photo::query()
                ->visible()
                ->with('user', 'airline', 'aircraft', 'airport')
                ->withCount(['likes', 'comments'])
                ->where('created_at', '>=', now()->subDays(7))
                ->orderByRaw('(likes_count + comments_count) DESC')
                ->orderByDesc('views_count')
                ->limit(3)
                ->get();
            $topWeekRange = null;
        }

        return view('home', compact('photos', 'topPhotos', 'topWeekRange'))->render();
    }
}
