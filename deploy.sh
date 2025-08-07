#!/bin/bash

# Deployment script for Laravel application

echo "Starting deployment process..."

# Clear all caches
echo "Clearing caches..."
php artisan cache:clear-all

# Clear any existing configuration cache
echo "Clearing configuration cache..."
php artisan config:clear

# Cache configuration for production
echo "Caching configuration..."
php artisan config:cache

# Cache routes for production
echo "Caching routes..."
php artisan route:cache

# Cache views for production
echo "Caching views..."
php artisan view:cache

# Run database migrations
echo "Running database migrations..."
php artisan migrate --force

# Clear and rebuild application cache
echo "Rebuilding application cache..."
php artisan cache:clear
php artisan cache:store

echo "Deployment completed successfully!"