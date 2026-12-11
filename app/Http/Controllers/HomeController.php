<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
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

        $topPhotos = Photo::query()
            ->visible()
            ->with('user', 'airline', 'aircraft', 'airport')
            ->withCount(['likes', 'comments'])
            ->where('created_at', '>=', now()->subDays(7))
            ->orderByRaw('(likes_count + comments_count) DESC')
            ->orderByDesc('views_count')
            ->limit(3)
            ->get();

        return view('home', compact('photos', 'topPhotos'));
    }
}
