<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\Response;

class SwapiService
{
    private const TIMEOUT = 30;
    private string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = config('app.swapi_base_url', 'https://www.swapi.tech/api');
    }

    /**
     * Make a request to SWAPI
     */
    private function makeRequest(string $endpoint, array $params = []): Response
    {
        return Http::timeout(self::TIMEOUT)
            ->get($this->baseUrl . $endpoint, $params);
    }

    /**
     * Search for resources
     */
    public function search(string $resource, string $query = ''): array
    {   
        $searchBy = $resource === 'films' ? 'title' : 'name';
        $response = $this->makeRequest("/{$resource}", [
            $searchBy => $query
        ]);

        if ($response->successful()) {
            return $response->json();
        }

        throw new \Exception("Failed to fetch {$resource} data: " . $response->status());
    }

    /**
     * Get resource by ID
     */
    public function getById(string $resource, int $id): array
    {
        $response = $this->makeRequest("/{$resource}/{$id}");

        if ($response->successful()) {
            return $response->json();
        }

        throw new \Exception("Failed to fetch {$resource} with ID {$id}: " . $response->status());
    }
}