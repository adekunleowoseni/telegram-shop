# Laravel SaaS Telegram Shop

A comprehensive Laravel SaaS application with role-based admin/vendor portals and Node.js Telegram bot integration for e-commerce management.

## 🚀 Features

### Admin Portal
- **Subscription Package Management**: Create and manage tiered subscription packages (Basic/Pro/Enterprise)
- **Vendor Management**: View, suspend, and manage vendor accounts with activity logs
- **Manager Management**: Create staff with role-based permissions
- **Payment Gateway Configuration**: Enable/disable and configure multiple payment gateways (Stripe, PayPal, Paystack, Monify)
- **Dashboard Analytics**: Revenue tracking, active vendors, subscription metrics
- **Login as Vendor**: Session-based access to vendor dashboards
- **Add-on Module System**: Upload and manage ZIP modules with version control

### Vendor Portal
- **Subscription Management**: Renew, upgrade, downgrade subscriptions with payment history
- **Product Management**: CRUD operations with variants, digital uploads, and inventory tracking
- **Order Management**: Real-time order dashboard with fulfillment workflow
- **Telegram Bot Integration**: Bot linking interface with webhook setup and test functionality
- **Payment History**: Downloadable invoices and transaction records

### Telegram Bot (Node.js)
- **Product Browsing**: Interactive product catalog with inline buttons
- **Order Placement**: Complete order flow through chat interface
- **Real-time Notifications**: Instant vendor notifications for new orders
- **Multi-vendor Support**: Separate bot instances for each vendor
- **Webhook Integration**: Seamless Laravel API communication

## 🛠️ Technology Stack

- **Backend**: Laravel 12.x (PHP 8.4+)
- **Frontend**: Blade templates with Alpine.js
- **Database**: MySQL/PostgreSQL
- **Telegram Bot**: Node.js with Express
- **Authentication**: Laravel Breeze
- **Payment**: Multiple gateway support (Stripe, PayPal, Paystack, Monify)

## 📋 Prerequisites

- PHP 8.4+
- Composer
- Node.js 16+
- MySQL/PostgreSQL
- Telegram Bot Token (from @BotFather)

## 🚀 Installation

### 1. Clone and Setup Laravel

```bash
# Clone the repository
git clone <repository-url>
cd telegram-shop

# Install PHP dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Configure database in .env file
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=telegram_shop
DB_USERNAME=your_username
DB_PASSWORD=your_password

# Run migrations
php artisan migrate

# Seed database with sample data
php artisan db:seed --class=AdminUserSeeder

# Install and build frontend assets
npm install
npm run build
```

### 2. Setup Telegram Bot

```bash
# Navigate to bot directory
cd telegram-bot

# Install Node.js dependencies
npm install

# Copy environment file
cp env.example .env

# Configure bot environment
LARAVEL_API_URL=http://localhost:8000/api
PORT=3000

# Start the bot
npm run dev
```

### 3. Create Telegram Bot

1. Message @BotFather on Telegram
2. Use `/newbot` command
3. Follow instructions to create bot
4. Save the bot token

## 🔧 Configuration

### Admin Access
- **Email**: admin@example.com
- **Password**: password

### Database Structure

#### Core Tables
- `users` - Admin, vendor, and manager accounts
- `subscription_packages` - Available subscription tiers
- `vendor_subscriptions` - Vendor subscription records
- `payment_gateways` - Payment gateway configurations
- `products` - Vendor products with variants
- `orders` - Customer orders and status
- `categories` - Nested product categories
- `telegram_bots` - Bot configurations per vendor
- `modules` - Add-on module management

#### Key Relationships
- Users have roles (admin, vendor, manager)
- Vendors have subscriptions and products
- Products belong to categories and vendors
- Orders are linked to vendors and products
- Telegram bots are linked to vendors

## 🎯 Usage

### Admin Workflow

1. **Login** to admin dashboard
2. **Create subscription packages** with features and limits
3. **Add vendors** and assign subscription packages
4. **Configure payment gateways** with API keys
5. **Monitor analytics** and vendor activities
6. **Manage modules** and system settings

### Vendor Workflow

1. **Register** and subscribe to a package
2. **Add products** with images and variants
3. **Configure Telegram bot** with bot token
4. **Manage orders** and fulfill customer requests
5. **Track analytics** and payment history

### Customer Workflow (Telegram)

1. **Start bot** with `/start` command
2. **Browse products** with `/products`
3. **Select items** and view details
4. **Place orders** through chat interface
5. **Receive confirmations** and tracking info

## 🔌 API Endpoints

### Admin API
```
GET    /admin/dashboard
GET    /admin/subscription-packages
POST   /admin/subscription-packages
GET    /admin/vendors
POST   /admin/vendors/{id}/login-as
GET    /admin/payment-gateways
POST   /admin/modules/upload
```

### Vendor API
```
GET    /vendor/dashboard
GET    /vendor/products
POST   /vendor/products
GET    /vendor/orders
POST   /vendor/telegram-bot/setup-webhook
```

### Public API (for Telegram Bot)
```
GET    /api/telegram-bot/vendor/{token}
GET    /api/vendors/{id}/products
POST   /api/orders
POST   /api/vendors/{id}/notify
```

## 🏗️ Architecture

### Laravel Application
```
app/
├── Http/Controllers/
│   ├── Admin/          # Admin portal controllers
│   └── Vendor/         # Vendor portal controllers
├── Models/             # Eloquent models
├── Http/Middleware/    # Role-based middleware
└── Providers/          # Service providers
```

### Telegram Bot
```
telegram-bot/
├── index.js           # Main bot application
├── package.json       # Node.js dependencies
└── README.md          # Bot documentation
```

## 🔐 Security Features

- **Role-based Access Control**: Admin, vendor, manager roles
- **Session Management**: Secure session handling
- **API Authentication**: Token-based API security
- **Payment Security**: PCI-compliant payment processing
- **Webhook Verification**: Secure Telegram webhook handling

## 📊 Monitoring & Analytics

### Admin Dashboard
- Total revenue and subscription metrics
- Active vendor count and growth
- Payment gateway performance
- System health and module status

### Vendor Dashboard
- Order volume and revenue tracking
- Product performance analytics
- Customer engagement metrics
- Inventory and stock alerts

## 🚀 Deployment

### Laravel Application
```bash
# Production build
composer install --optimize-autoloader --no-dev
php artisan config:cache
php artisan route:cache
php artisan view:cache
npm run build

# Set up web server (Apache/Nginx)
# Configure SSL certificates
# Set up database backups
```

### Telegram Bot
```bash
# Using PM2
npm install -g pm2
pm2 start index.js --name telegram-bot
pm2 save
pm2 startup

# Using Docker
docker build -t telegram-bot .
docker run -d -p 3000:3000 telegram-bot
```

## 🔧 Customization

### Adding New Features
1. **Models**: Create new Eloquent models
2. **Controllers**: Add controller logic
3. **Views**: Create Blade templates
4. **Routes**: Define new routes
5. **Migrations**: Update database schema

### Module System
1. **Create ZIP module** with proper structure
2. **Upload via admin panel**
3. **Auto-extract** to modules directory
4. **Run migrations** if included
5. **Activate/deactivate** as needed

## 🐛 Troubleshooting

### Common Issues

1. **Database Connection**
   ```bash
   php artisan migrate:status
   php artisan config:clear
   ```

2. **Telegram Bot Not Responding**
   ```bash
   # Check bot logs
   pm2 logs telegram-bot
   
   # Verify webhook
   curl -X GET "https://api.telegram.org/bot<TOKEN>/getWebhookInfo"
   ```

3. **Payment Gateway Issues**
   - Verify API keys in admin panel
   - Check webhook URLs
   - Test in sandbox mode first

### Logs
- Laravel logs: `storage/logs/laravel.log`
- Bot logs: PM2 logs or console output
- Web server logs: Apache/Nginx error logs

## 📝 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests if applicable
5. Submit a pull request

## 📞 Support

For support and questions:
- Check the documentation
- Review troubleshooting section
- Open an issue on GitHub
- Contact the development team

## 🔄 Updates

Stay updated with the latest features and security patches:
```bash
composer update
php artisan migrate
npm update
```

---

**Built with ❤️ using Laravel and Node.js**
