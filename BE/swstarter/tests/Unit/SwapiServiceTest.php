<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\SwapiService;
use Illuminate\Support\Facades\Http;

class SwapiServiceTest extends TestCase
{
    private SwapiService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new SwapiService();
    }

    public function test_search_method()
    {
        $baseUrl = config('app.swapi_base_url', 'https://www.swapi.tech/api');
        Http::fake([
            $baseUrl . '/people*' => Http::response([
                'message' => 'ok',
                'results' => [['name' => 'Luke Skywalker']]
            ])
        ]);

        $result = $this->service->search('people', 'luke');
        
        $this->assertArrayHasKey('message', $result);
        $this->assertArrayHasKey('results', $result);
    }

    public function test_get_by_id_method()
    {
        $baseUrl = config('app.swapi_base_url', 'https://www.swapi.tech/api');
        Http::fake([
            $baseUrl . '/people/1' => Http::response([
                'message' => 'ok',
                'result' => ['properties' => ['name' => 'Luke Skywalker']]
            ])
        ]);

        $result = $this->service->getById('people', 1);
        
        $this->assertArrayHasKey('message', $result);
        $this->assertArrayHasKey('result', $result);
    }

    public function test_search_throws_exception_on_failure()
    {
        $baseUrl = config('app.swapi_base_url', 'https://www.swapi.tech/api');
        Http::fake([
            $baseUrl . '/people*' => Http::response([], 500)
        ]);

        $this->expectException(\Exception::class);
        $this->service->search('people', 'test');
    }

    public function test_get_by_id_throws_exception_on_failure()
    {
        $baseUrl = config('app.swapi_base_url', 'https://www.swapi.tech/api');
        Http::fake([
            $baseUrl . '/people/999' => Http::response([], 404)
        ]);

        $this->expectException(\Exception::class);
        $this->service->getById('people', 999);
    }
}