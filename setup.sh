#!/bin/bash
set -e

docker compose up -d --build

docker compose exec app composer install
docker compose exec app npm install

docker compose exec app php artisan migrate
docker compose exec app php artisan storage:link

docker compose exec app chown -R www-data:www-data \
  storage \
  bootstrap/cache
  
echo "Setup complete. Laravel is running (dev mode)."
