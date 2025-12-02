#!/bin/bash

# Start nginx
service nginx start

# Start PHP-FPM in background
php-fpm &

# Start Laravel queue worker
php artisan queue:work --daemon &

# Keep container running
wait