# Telegram Bot - Production Deployment Guide

## 🚀 Automated Cloud Run Deployment

### Cloud Build Configuration

The bot uses Google Cloud Build for automated deployments. When code is pushed to the repository, it automatically:

1. **Builds Docker Image**: Creates a containerized version of the bot
2. **Pushes to Registry**: Stores the image in Google Container Registry
3. **Deploys to Cloud Run**: Updates the running service with the new version

### Setup Instructions

1. **Enable APIs**:
   ```bash
   gcloud services enable cloudbuild.googleapis.com
   gcloud services enable run.googleapis.com
   gcloud services enable containerregistry.googleapis.com
   ```

2. **Create Cloud Build Trigger**:
   ```bash
   gcloud builds triggers create github \
     --repo-name=your-repo \
     --repo-owner=your-username \
     --branch-pattern="^main$" \
     --build-config=telegram-bot/cloudbuild.yaml
   ```

3. **Set up Secrets**:
   ```bash
   # Create secret for bot token
   echo -n "YOUR_BOT_TOKEN" | gcloud secrets create telegram-bot-token --data-file=-
   
   # Create secret for webhook secret
   echo -n "YOUR_WEBHOOK_SECRET" | gcloud secrets create telegram-webhook-secret --data-file=-
   ```

## 🛡️ Error Handling Strategy

### Comprehensive Error Management

The bot implements a multi-layered error handling approach:

#### 1. **Try-Catch Blocks**
```javascript
// Example from payment processing
try {
    const paymentResponse = await axios.post(paymentUrl, paymentData);
    // Process successful payment
} catch (error) {
    console.error('Payment processing failed:', error.message);
    await bot.sendMessage(chatId, '❌ Payment processing failed. Please try again.');
    // Log error for monitoring
    await logError('payment_error', error, { chatId, orderId });
}
```

#### 2. **User-Friendly Error Messages**
- **Payment Errors**: Clear messages about payment failures
- **Network Issues**: Informative messages about connectivity problems
- **Validation Errors**: Specific guidance on fixing input issues
- **System Errors**: Generic messages that don't expose internal details

#### 3. **Error Logging & Monitoring**
```javascript
async function logError(type, error, context = {}) {
    const errorLog = {
        timestamp: new Date().toISOString(),
        type: type,
        message: error.message,
        stack: error.stack,
        context: context
    };
    
    // Log to console for Cloud Logging
    console.error('Bot Error:', JSON.stringify(errorLog));
    
    // Send to monitoring service (optional)
    // await sendToMonitoring(errorLog);
}
```

#### 4. **Graceful Degradation**
- **Fallback Messages**: When primary features fail, show alternative options
- **Retry Logic**: Automatic retry for transient failures
- **Circuit Breaker**: Prevent cascading failures

## 💾 Session & Data Persistence Strategy

### Stateless Bot Architecture

**Core Principle**: The Telegram bot is completely stateless and uses the Laravel backend as the single source of truth.

#### Why Stateless?
- **Scalability**: Multiple bot instances can run simultaneously
- **Reliability**: No data loss if bot restarts
- **Consistency**: All data operations go through the same backend
- **Security**: Sensitive data stays in the database, not in memory

#### Data Flow
```
User Input → Bot → Laravel API → Database
           ← Bot ← Laravel API ← Database
```

#### Session Management
```javascript
// No local session storage - everything goes to Laravel
async function handleUserAction(chatId, action) {
    try {
        // Get user data from Laravel backend
        const userData = await axios.get(`${API_BASE}/api/user/${chatId}`);
        
        // Process action
        const result = await processAction(action, userData.data);
        
        // Update data in Laravel backend
        await axios.post(`${API_BASE}/api/user/${chatId}/update`, result);
        
        // Send response to user
        await bot.sendMessage(chatId, result.message);
    } catch (error) {
        await handleError(error, chatId);
    }
}
```

#### Cart Management
```javascript
// Cart state is maintained in Laravel database
async function addToCart(chatId, productId, quantity) {
    const response = await axios.post(`${API_BASE}/api/cart/add`, {
        telegram_user_id: chatId,
        product_id: productId,
        quantity: quantity
    });
    
    return response.data;
}
```

## 🔐 Cloud Secret Manager Integration

### Secure Configuration Management

Instead of using environment variables, the bot uses Google Cloud Secret Manager for sensitive data:

#### 1. **Secret Storage**
```bash
# Store bot token
echo -n "1234567890:ABCdefGHIjklMNOpqrsTUVwxyz" | \
  gcloud secrets create telegram-bot-token --data-file=-

# Store webhook secret
echo -n "your-webhook-secret-key" | \
  gcloud secrets create telegram-webhook-secret --data-file=-

# Store API base URL
echo -n "https://your-domain.com" | \
  gcloud secrets create api-base-url --data-file=-
```

#### 2. **Secret Access in Code**
```javascript
// Access secrets at runtime
const { SecretManagerServiceClient } = require('@google-cloud/secret-manager');
const client = new SecretManagerServiceClient();

async function getSecret(secretName) {
    const [version] = await client.accessSecretVersion({
        name: `projects/${process.env.GOOGLE_CLOUD_PROJECT}/secrets/${secretName}/versions/latest`,
    });
    return version.payload.data.toString();
}

// Initialize bot with secret token
const BOT_TOKEN = await getSecret('telegram-bot-token');
const bot = new TelegramBot(BOT_TOKEN);
```

#### 3. **Cloud Run Configuration**
```yaml
# In cloudbuild.yaml
- '--set-secrets'
- 'TELEGRAM_BOT_TOKEN=telegram-bot-token:latest'
- '--set-secrets'
- 'WEBHOOK_SECRET=telegram-webhook-secret:latest'
- '--set-secrets'
- 'API_BASE_URL=api-base-url:latest'
```

### Security Benefits

1. **Encryption at Rest**: Secrets are encrypted in Secret Manager
2. **Access Control**: IAM-based access to secrets
3. **Audit Logging**: All secret access is logged
4. **Rotation**: Easy secret rotation without code changes
5. **No Hardcoded Secrets**: No sensitive data in code or environment variables

## 📊 Monitoring & Observability

### Health Checks
```javascript
// Health check endpoint for Cloud Run
app.get('/health', (req, res) => {
    res.status(200).json({
        status: 'healthy',
        timestamp: new Date().toISOString(),
        uptime: process.uptime()
    });
});
```

### Logging Strategy
- **Structured Logging**: JSON format for easy parsing
- **Error Tracking**: Comprehensive error logging with context
- **Performance Metrics**: Response times and resource usage
- **User Activity**: Track user interactions for analytics

### Alerting
- **Error Rate Monitoring**: Alert on high error rates
- **Response Time**: Alert on slow responses
- **Resource Usage**: Alert on high memory/CPU usage
- **Payment Failures**: Immediate alerts for payment issues

## 🔄 Deployment Process

### Automated Workflow
1. **Code Push**: Developer pushes to main branch
2. **Build Trigger**: Cloud Build automatically starts
3. **Image Build**: Docker image is created and tested
4. **Registry Push**: Image is pushed to Container Registry
5. **Cloud Run Deploy**: New version is deployed with zero downtime
6. **Health Check**: Automated health verification
7. **Rollback**: Automatic rollback if health checks fail

### Manual Deployment
```bash
# Build and deploy manually
gcloud builds submit --config=telegram-bot/cloudbuild.yaml

# Deploy specific version
gcloud run deploy telegram-bot \
  --image=gcr.io/PROJECT_ID/telegram-bot:COMMIT_SHA \
  --region=us-central1
```

## 🛠️ Development Workflow

### Local Development
```bash
# Install dependencies
npm install

# Set up environment
cp .env.example .env

# Run locally
npm start
```

### Testing
```bash
# Run tests
npm test

# Run with coverage
npm run test:coverage
```

### Code Quality
- **ESLint**: Code linting and formatting
- **Prettier**: Code formatting
- **Husky**: Git hooks for quality checks
- **Jest**: Unit and integration testing

This architecture ensures a robust, scalable, and secure Telegram bot deployment on Google Cloud Platform.
