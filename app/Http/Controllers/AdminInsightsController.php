<?php

namespace App\Http\Controllers;

use App\Models\NotFoundLog;
use App\Models\SearchLog;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminInsightsController extends Controller
{
    public function index(): View
    {
        $searches = SearchLog::query()
            ->select(
                'query',
                DB::raw('COUNT(*) as searches'),
                DB::raw('SUM(CASE WHEN results_count = 0 THEN 1 ELSE 0 END) as empty_searches'),
                DB::raw('MAX(created_at) as last_searched_at'),
            )
            ->groupBy('query')
            ->orderByDesc('searches')
            ->limit(100)
            ->get();

        $notFounds = NotFoundLog::query()
            ->orderByDesc('hits')
            ->orderByDesc('last_seen_at')
            ->limit(100)
            ->get();

        $searchTotal = SearchLog::count();
        $notFoundTotal = (int) NotFoundLog::sum('hits');

        return view('admin.insights', compact('searches', 'notFounds', 'searchTotal', 'notFoundTotal'));
    }
}
