# SWStarter - Star Wars Search Application

A full-stack application for searching Star Wars characters and movies using the SWAPI.tech API.

## Quick Start with Docker

### Prerequisites
- Docker
- Docker Compose

### Setup & Run

1. **Start all services:**
```bash
[sudo] docker-compose up -d
```

2. **Initialize database:**
```bash
[sudo] docker exec swstarter-backend php artisan migrate
```

3. **Access the application:**
- Frontend: http://localhost:5173
- Backend API: http://localhost:8000/api
- Stats endpoint: http://localhost:8000/api/stats

### Services
- **Frontend (Vue.js)**: Port 5173
- **Backend (Laravel)**: Port 8000  
- **MySQL Database**: Port 3306

### Features
- Search Star Wars people and movies
- View detailed character and film information
- Real-time search with 2-character minimum
- Search statistics tracking
- Responsive design

### Stop Services
```bash
[sudo] docker-compose down
```

### Testing

#### Backend Tests
```bash
# Run all tests using the test script
[sudo] docker exec swstarter-backend ./run-tests.sh
```

#### Test Types
- **Unit Tests**: Test individual service methods with mocked responses
- **Feature Tests**: Test API endpoints with mocked HTTP calls
- **Integration Tests**: Test against real SWAPI.tech API (requires internet)
- **Failure Tests**: Test error handling scenarios

#### About Database testing
Transactions are used to prevent data pollution.

### Volumes
For development with live reload, the containers mount local directories as volumes.