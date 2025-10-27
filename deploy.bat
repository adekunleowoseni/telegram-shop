@echo off
echo 🚀 Starting Nexven deployment...

echo 📦 Installing dependencies...
composer install --optimize-autoloader --no-dev
npm install
npm run build

echo ⚙️ Running Laravel commands...
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan storage:link

echo ✅ Deployment complete!
echo 🌐 Your site should now be accessible at: https://nexven.ascentsbizhub.com
pause
