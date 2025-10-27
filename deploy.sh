#!/bin/bash

# Nexven Deployment Script
echo "🚀 Starting Nexven deployment..."

# Install/Update Dependencies
echo "📦 Installing dependencies..."
composer install --optimize-autoloader --no-dev
npm install
npm run build

# Laravel Commands
echo "⚙️ Running Laravel commands..."
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan storage:link

# Set Permissions
echo "🔐 Setting permissions..."
chmod -R 755 storage
chmod -R 755 bootstrap/cache

echo "✅ Deployment complete!"
echo "🌐 Your site should now be accessible at: https://nexven.ascentsbizhub.com"
