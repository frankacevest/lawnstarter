<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Services\SwapiService;

class SwapiController extends Controller
{
    private SwapiService $swapiService;
    private array $validResources = ['people', 'planets', 'starships', 'vehicles', 'species', 'films'];

    public function __construct(SwapiService $swapiService)
    {
        $this->swapiService = $swapiService;
    }

    /**
     * Get resource by ID
     */
    public function getResource(Request $request, string $resource, int $id): JsonResponse
    {
        if (!in_array($resource, $this->validResources)) {
            return response()->json(['error' => 'Invalid resource type'], 400);
        }
        
        try {
            $data = $this->swapiService->getById($resource, $id);
            return response()->json($data, 200, [], JSON_UNESCAPED_SLASHES);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500, [], JSON_UNESCAPED_SLASHES);
        }
    }

    /**
     * Search method
     */
    public function searchResource(Request $request, string $resource): JsonResponse
    {
        $query = $request->query('name', '');
        $startTime = microtime(true);
        
        try {
            $data = $this->swapiService->search($resource, $query);
            $responseTime = (microtime(true) - $startTime) * 1000;
            
            // Trigger event to record search statistics
            \App\Events\SearchPerformed::dispatch($query, $responseTime);
            
            return response()->json($data, 200, [], JSON_UNESCAPED_SLASHES);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500, [], JSON_UNESCAPED_SLASHES);
        }
    }
}