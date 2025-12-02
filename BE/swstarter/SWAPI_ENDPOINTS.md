# SWAPI Wrapper Endpoints

This Laravel application provides wrapper endpoints for the SWAPI.tech API.

## Base URL
```
http://localhost:8000/api/swapi
```

## Available Endpoints

### Search Endpoints

#### People
- **GET** `/api/swapi/people?search={query}`
- Search for Star Wars characters

#### Planets
- **GET** `/api/swapi/planets?search={query}`
- Search for Star Wars planets

#### Starships
- **GET** `/api/swapi/starships?search={query}`
- Search for Star Wars starships

#### Vehicles
- **GET** `/api/swapi/vehicles?search={query}`
- Search for Star Wars vehicles

#### Species
- **GET** `/api/swapi/species?search={query}`
- Search for Star Wars species

#### Films
- **GET** `/api/swapi/films?search={query}`
- Search for Star Wars films

### Get by ID Endpoints

#### Get Specific Resource
- **GET** `/api/swapi/{resource}/{id}`
- Get a specific resource by ID
- Valid resources: `people`, `planets`, `starships`, `vehicles`, `species`, `films`

## Examples

```bash
# Search for Luke Skywalker
curl "http://localhost:8000/api/swapi/people?search=luke"

# Get person with ID 1
curl "http://localhost:8000/api/swapi/people/1"

# Search for planets containing "tatooine"
curl "http://localhost:8000/api/swapi/planets?search=tatooine"

# Get starship with ID 9
curl "http://localhost:8000/api/swapi/starships/9"
```

## Response Format

All endpoints return JSON responses in the same format as the original SWAPI.tech API.

### Success Response
```json
{
  "message": "ok",
  "total_records": 1,
  "total_pages": 1,
  "previous": null,
  "next": null,
  "results": [...]
}
```

### Error Response
```json
{
  "error": "Error message description"
}
```

## Running the Application

1. Start the Laravel development server:
```bash
php artisan serve
```

2. The API will be available at `http://localhost:8000`