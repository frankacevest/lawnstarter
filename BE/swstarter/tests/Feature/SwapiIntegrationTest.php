<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class SwapiIntegrationTest extends TestCase
{
    use DatabaseTransactions;
    private function debugResponse($response, $testName)
    {
        if ($response->status() !== 200) {
            echo "\n=== {$testName} FAILED ===\n";
            echo "Status: {$response->status()}\n";
            echo "Response: {$response->getContent()}\n";
            echo "Headers: " . json_encode($response->headers->all()) . "\n";
        }
    }
    /**
     * @group integration
     */
    public function test_actual_swapi_people_search()
    {
        $response = $this->get('/api/swapi/people?name=anakin');
        
        if ($response->status() !== 200) {
            dump('Response status: ' . $response->status());
            dump('Response body: ' . $response->getContent());
        }
        
        $response->assertStatus(200);
        
        if ($response->json('message') === 'ok') {
            $response->assertJsonStructure([
                'message',
                'result' => [
                    '*' => [
                        'properties' => ['name'],
                        'uid'
                    ]
                ]
            ]);
        }
    }

    /**
     * @group integration
     */
    public function test_actual_swapi_get_person_by_id()
    {
        $response = $this->get('/api/swapi/people/1');
        
        $response->assertStatus(200);
        
        if ($response->json('message') === 'ok') {
            $response->assertJsonStructure([
                'message',
                'result' => [
                    'properties' => ['name', 'height', 'mass']
                ]
            ]);
        }
    }

    /**
     * @group integration
     */
    public function test_actual_swapi_planets_search()
    {
        $response = $this->get('/api/swapi/planets?name=mustafar');
        
        $response->assertStatus(200);
        
        if ($response->json('message') === 'ok') {
            $response->assertJsonStructure([
                'message',
                'result' => [
                    '*' => [
                        'properties' => ['name'],
                        'uid'
                    ]
                ]
            ]);
        }
    }

    /**
     * @group integration
     */
    public function test_actual_swapi_starships_search()
    {
        $response = $this->get('/api/swapi/starships?name=falcon');
        
        $response->assertStatus(200);
        
        if ($response->json('message') === 'ok') {
            $response->assertJsonStructure([
                'message',
                'result' => [
                    '*' => [
                        'properties' => ['name'],
                        'uid'
                    ]
                ]
            ]);
        }
    }

    /**
     * @group integration
     */
    public function test_actual_swapi_vehicles_search()
    {
        $response = $this->get('/api/swapi/vehicles?name=speeder');
        
        $response->assertStatus(200);
        
        if ($response->json('message') === 'ok') {
            $response->assertJsonStructure([
                'message',
                'result' => [
                    '*' => [
                        'properties' => ['name'],
                        'uid'
                    ]
                ]
            ]);
        }
    }

    /**
     * @group integration
     */
    public function test_actual_swapi_species_search()
    {
        $response = $this->get('/api/swapi/species?name=wookie');
        
        $response->assertStatus(200);
        
        if ($response->json('message') === 'ok') {
            $response->assertJsonStructure([
                'message',
                'result' => [
                    '*' => [
                        'properties' => ['name'],
                        'uid'
                    ]
                ]
            ]);
        }
    }

    /**
     * @group integration
     */
    public function test_actual_swapi_films_search()
    {
        $response = $this->get('/api/swapi/films?name=sith');
        
        $response->assertStatus(200);
        
        if ($response->json('message') === 'ok') {
            $response->assertJsonStructure([
                'message',
                'result' => [
                    '*' => [
                        'properties' => ['title', 'opening_crawl'],
                        'uid'
                    ]
                ]
            ]);
        }
    }

    /**
     * @group integration
     */
    public function test_actual_swapi_get_planet_by_id()
    {
        $response = $this->get('/api/swapi/planets/1');
        
        $response->assertStatus(200);
        
        if ($response->json('message') === 'ok') {
            $response->assertJsonStructure([
                'message',
                'result' => [
                    'properties' => ['name'],
                    'uid'
                ]
            ]);
        }
    }

    /**
     * @group integration
     */
    public function test_actual_swapi_get_starship_by_id()
    {
        $response = $this->get('/api/swapi/starships/9');
        
        $response->assertStatus(200);
        
        if ($response->json('message') === 'ok') {
            $response->assertJsonStructure([
                'message',
                'result' => [
                    'properties' => ['name'],
                    'uid'
                ]
            ]);
        }
    }

    /**
     * @group integration
     */
    public function test_actual_swapi_get_film_by_id()
    {
        $response = $this->get('/api/swapi/films/1');
        
        $response->assertStatus(200);
        
        if ($response->json('message') === 'ok') {
            $response->assertJsonStructure([
                'message',
                'result' => [
                    'properties' => ['title'],
                    'uid'
                ]
            ]);
        }
    }
}