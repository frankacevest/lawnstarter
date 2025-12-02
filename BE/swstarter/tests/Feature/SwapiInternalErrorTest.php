<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Support\Facades\Http;

class SwapiInternalErrorTest extends TestCase
{
    public function test_api_internal_error_handling()
    {
        $baseUrl = config('app.swapi_base_url', 'https://www.swapi.tech/api');
        Http::fake([
            $baseUrl . '/*' => Http::response([], 500)
        ]);

        $response = $this->get('/api/swapi/people?search=test');
        
        $response->assertStatus(500)
                ->assertJsonStructure(['error']);
    }
}