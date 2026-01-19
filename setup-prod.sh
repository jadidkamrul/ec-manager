#!/bin/bash
set -e

docker compose up -d --build

docker compose exec app composer install --no-dev --optimize-autoloader
docker compose exec app npm install
docker compose exec app npm run build

docker compose exec app php artisan migrate --force
docker compose exec app php artisan storage:link
docker compose exec app php artisan config:cache
docker compose exec app php artisan route:cache
docker compose exec app php artisan view:cache

echo "Production setup complete."
