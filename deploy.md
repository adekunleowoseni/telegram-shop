# Deployment Guide for Nexven Live Server

## 🚀 Quick Deployment Steps

### 1. Upload Files to Server
Upload all your project files to your live server at `nexven.ascentsbizhub.com`

### 2. Set Up Environment
Create a `.env` file on your server with production settings:

```env
APP_NAME=Nexven
APP_ENV=production
APP_KEY=base64:YOUR_APP_KEY_HERE
APP_DEBUG=false
APP_URL=https://nexven.ascentsbizhub.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password

# Add your other environment variables here
```

### 3. Install Dependencies
```bash
composer install --optimize-autoloader --no-dev
npm install
npm run build
```

### 4. Run Laravel Commands
```bash
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan storage:link
```

### 5. Set Permissions
```bash
chmod -R 755 storage
chmod -R 755 bootstrap/cache
```

### 6. Configure Web Server
Make sure your web server points to the `public` directory as the document root.

## 🔧 Important Notes

- Make sure your database is set up and accessible
- Update your `.env` file with the correct database credentials
- Ensure all file permissions are correct
- Test the application after deployment

## 📁 File Structure
Your server should have this structure:
```
nexven.ascentsbizhub.com/
├── app/
├── bootstrap/
├── config/
├── database/
├── public/          # This should be your document root
├── resources/
├── routes/
├── storage/
├── vendor/
├── .env
├── artisan
└── composer.json
```

## 🌐 Access Your Site
Once deployed, your site should be accessible at:
- Main site: `https://nexven.ascentsbizhub.com`
- Admin panel: `https://nexven.ascentsbizhub.com/admin`
