<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Support\Facades\Http;

class SwapiEndpointsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        
        // Mock successful SWAPI responses
        $baseUrl = config('app.swapi_base_url', 'https://www.swapi.tech/api');
        Http::fake([
            $baseUrl . '/*' => Http::response([
                'message' => 'ok',
                'total_records' => 1,
                'results' => [['name' => 'Test Result']]
            ], 200)
        ]);
    }

    public function test_search_people_endpoint()
    {
        $response = $this->get('/api/swapi/people?name=luke');
        
        $response->assertStatus(200)
                ->assertJsonStructure(['message', 'total_records', 'results']);
    }

    public function test_search_planets_endpoint()
    {
        $response = $this->get('/api/swapi/planets?name=tatooine');
        
        $response->assertStatus(200)
                ->assertJsonStructure(['message', 'total_records', 'results']);
    }

    public function test_search_starships_endpoint()
    {
        $response = $this->get('/api/swapi/starships?name=falcon');
        
        $response->assertStatus(200)
                ->assertJsonStructure(['message', 'total_records', 'results']);
    }

    public function test_search_vehicles_endpoint()
    {
        $response = $this->get('/api/swapi/vehicles?name=speeder');
        
        $response->assertStatus(200)
                ->assertJsonStructure(['message', 'total_records', 'results']);
    }

    public function test_search_species_endpoint()
    {
        $response = $this->get('/api/swapi/species?name=human');
        
        $response->assertStatus(200)
                ->assertJsonStructure(['message', 'total_records', 'results']);
    }

    public function test_search_films_endpoint()
    {
        $response = $this->get('/api/swapi/films?name=hope');
        
        $response->assertStatus(200)
                ->assertJsonStructure(['message', 'total_records', 'results']);
    }

    public function test_get_resource_by_id()
    {
        $response = $this->get('/api/swapi/people/1');
        
        $response->assertStatus(200)
                ->assertJsonStructure(['message', 'total_records', 'results']);
    }

    public function test_invalid_resource_type()
    {
        $response = $this->get('/api/swapi/invalid/1');
        
        $response->assertStatus(404);
    }


}