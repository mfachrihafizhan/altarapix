<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use App\Models\SearchLog;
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

        $topPhotos = Photo::query()
            ->visible()
            ->with('user', 'airline', 'aircraft', 'airport')
            ->withCount(['likes', 'comments'])
            ->where('created_at', '>=', now()->subDays(7))
            ->orderByRaw('(likes_count + comments_count) DESC')
            ->orderByDesc('views_count')
            ->limit(3)
            ->get();

        return view('home', compact('photos', 'topPhotos'))->render();
    }
}
