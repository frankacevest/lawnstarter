#!/bin/bash

echo "Running SWAPI Wrapper Tests..."

# Run unit tests
echo "=== Unit Tests ==="
php artisan test tests/Unit/SwapiServiceTest.php

# Run feature tests (mocked)
echo "=== Feature Tests (Mocked) ==="
php artisan test tests/Feature/SwapiEndpointsTest.php
php artisan test tests/Feature/SwapiInternalErrorTest.php

# Run integration tests (requires internet)
echo "=== Integration Tests (Real API) ==="
echo "Note: These tests require internet connection and may fail if SWAPI is down"
php artisan test tests/Feature/SwapiIntegrationTest.php --group=integration

echo "Tests completed!"