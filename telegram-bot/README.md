# Telegram Shop Bot

A Node.js Telegram bot for Laravel SaaS shop management that allows customers to browse products and place orders through Telegram.

## Features

- 🛍️ Product browsing and search
- 📦 Order placement and management
- 💬 Interactive chat interface
- 🔔 Real-time notifications
- 📊 Order tracking
- 🎯 Multi-vendor support

## Prerequisites

- Node.js 16+ 
- Laravel SaaS application running
- Telegram Bot Token (from @BotFather)

## Installation

1. **Install dependencies:**
   ```bash
   cd telegram-bot
   npm install
   ```

2. **Configure environment:**
   ```bash
   cp env.example .env
   ```
   
   Edit `.env` file with your configuration:
   ```env
   PORT=3000
   LARAVEL_API_URL=http://localhost:8000/api
   BOT_WEBHOOK_URL=https://your-domain.com/webhook
   ```

3. **Start the bot:**
   ```bash
   # Development
   npm run dev
   
   # Production
   npm start
   ```

## Setup with Laravel

1. **Create a Telegram bot:**
   - Message @BotFather on Telegram
   - Use `/newbot` command
   - Follow instructions to create bot
   - Save the bot token

2. **Configure webhook:**
   ```bash
   curl -X POST "https://api.telegram.org/bot<YOUR_BOT_TOKEN>/setWebhook" \
        -H "Content-Type: application/json" \
        -d '{"url": "https://your-domain.com/webhook/<BOT_TOKEN>"}'
   ```

3. **Link bot to vendor:**
   - Go to vendor dashboard in Laravel
   - Navigate to Telegram Bot settings
   - Enter bot token and save

## API Endpoints

The bot expects these Laravel API endpoints:

### Get Vendor by Token
```
GET /api/telegram-bot/vendor/{token}
```

### Get Vendor Products
```
GET /api/vendors/{vendorId}/products
```

### Get Product Details
```
GET /api/vendors/{vendorId}/products/{productId}
```

### Create Order
```
POST /api/orders
```

### Notify Vendor
```
POST /api/vendors/{vendorId}/notify
```

## Bot Commands

- `/start` - Welcome message and main menu
- `/products` - Browse available products
- `/help` - Show help and support information

## Order Flow

1. Customer sends `/products`
2. Bot shows product list with inline buttons
3. Customer selects product
4. Bot shows product details
5. Customer clicks "Order Now"
6. Bot collects customer information
7. Order is created in Laravel
8. Vendor receives notification

## Development

### Project Structure
```
telegram-bot/
├── index.js          # Main bot file
├── package.json      # Dependencies
├── .env              # Environment variables
└── README.md         # This file
```

### Adding New Features

1. **New Commands:** Add to `handleMessage()` function
2. **New Callbacks:** Add to `handleCallbackQuery()` function
3. **API Integration:** Add new functions for Laravel API calls

### Testing

```bash
# Test webhook locally
curl -X POST http://localhost:3000/webhook/test-token \
     -H "Content-Type: application/json" \
     -d '{"message":{"chat":{"id":123},"text":"/start"}}'
```

## Deployment

### Using PM2
```bash
npm install -g pm2
pm2 start index.js --name telegram-bot
pm2 save
pm2 startup
```

### Using Docker
```dockerfile
FROM node:16-alpine
WORKDIR /app
COPY package*.json ./
RUN npm install
COPY . .
EXPOSE 3000
CMD ["npm", "start"]
```

## Troubleshooting

### Common Issues

1. **Webhook not receiving updates:**
   - Check bot token is correct
   - Verify webhook URL is accessible
   - Check Laravel API is running

2. **Bot not responding:**
   - Check server logs
   - Verify Laravel API endpoints
   - Check environment variables

3. **Orders not creating:**
   - Check Laravel API authentication
   - Verify order data format
   - Check database connection

### Logs

Enable debug logging by setting `LOG_LEVEL=debug` in `.env`.

## Support

For issues and questions:
- Check Laravel application logs
- Review bot server logs
- Verify API endpoints are working
- Test webhook connectivity

## License

MIT License - see LICENSE file for details. 