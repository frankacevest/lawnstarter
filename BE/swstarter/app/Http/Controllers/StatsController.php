<?php

namespace App\Http\Controllers;

use App\Models\SearchStat;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class StatsController extends Controller
{
    public function getStats(): JsonResponse
    {
        $avgTime = SearchStat::avg('response_time_ms') ?? 0;
        
        $popularTerms = SearchStat::select('search_term', DB::raw('count(*) as count'))
            ->groupBy('search_term')
            ->orderBy('count', 'desc')
            ->limit(5)
            ->get()
            ->pluck('search_term')
            ->toArray();
        
        $commonTimes = SearchStat::select(DB::raw('HOUR(created_at) as hour'), DB::raw('count(*) as count'))
            ->groupBy('hour')
            ->orderBy('count', 'desc')
            ->limit(5)
            ->get()
            ->pluck('hour')
            ->toArray();
        
        return response()->json([
            'avg_response_time_ms' => round($avgTime, 2),
            'popular_terms' => $popularTerms,
            'common_hours' => $commonTimes
        ]);
    }
}