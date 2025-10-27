// Example integration of Cloud Secret Manager in the main bot file
// Add this to the top of your index.js file

const SecretManager = require('./secret-manager');

// Initialize secret manager
const secretManager = new SecretManager();

// Configuration object to store secrets
let config = {};

/**
 * Initialize configuration from Cloud Secret Manager
 */
async function initializeConfig() {
    try {
        console.log('🔐 Loading configuration from Cloud Secret Manager...');
        
        // Get all required secrets
        const secrets = await secretManager.getSecrets([
            'telegram-bot-token',
            'webhook-secret',
            'api-base-url',
            'payment-gateway-key',
            'database-connection-string'
        ]);

        // Set configuration
        config = {
            botToken: secrets['telegram-bot-token'],
            webhookSecret: secrets['webhook-secret'],
            apiBaseUrl: secrets['api-base-url'],
            paymentGatewayKey: secrets['payment-gateway-key'],
            databaseUrl: secrets['database-connection-string']
        };

        // Validate required configuration
        if (!config.botToken) {
            throw new Error('Bot token is required');
        }
        if (!config.apiBaseUrl) {
            throw new Error('API base URL is required');
        }

        console.log('✅ Configuration loaded successfully');
        return config;
    } catch (error) {
        console.error('❌ Failed to load configuration:', error.message);
        throw error;
    }
}

/**
 * Enhanced error handling with user-friendly messages
 */
async function handleError(error, chatId, context = {}) {
    console.error('Bot Error:', {
        message: error.message,
        stack: error.stack,
        chatId: chatId,
        context: context,
        timestamp: new Date().toISOString()
    });

    // Send user-friendly error message
    let userMessage = '❌ Something went wrong. Please try again later.';
    
    if (error.code === 'NETWORK_ERROR') {
        userMessage = '🌐 Network connection issue. Please check your internet and try again.';
    } else if (error.code === 'PAYMENT_ERROR') {
        userMessage = '💳 Payment processing failed. Please try a different payment method.';
    } else if (error.code === 'VALIDATION_ERROR') {
        userMessage = '⚠️ Please check your input and try again.';
    } else if (error.code === 'RATE_LIMIT') {
        userMessage = '⏰ Too many requests. Please wait a moment and try again.';
    }

    try {
        await bot.sendMessage(chatId, userMessage);
    } catch (sendError) {
        console.error('Failed to send error message:', sendError.message);
    }
}

/**
 * Enhanced API call with error handling and retry logic
 */
async function makeApiCall(url, data, options = {}) {
    const maxRetries = options.maxRetries || 3;
    const retryDelay = options.retryDelay || 1000;

    for (let attempt = 1; attempt <= maxRetries; attempt++) {
        try {
            const response = await axios({
                method: options.method || 'POST',
                url: url,
                data: data,
                timeout: options.timeout || 10000,
                headers: {
                    'Content-Type': 'application/json',
                    'Authorization': `Bearer ${config.apiKey}`,
                    ...options.headers
                }
            });

            return response.data;
        } catch (error) {
            console.error(`API call attempt ${attempt} failed:`, error.message);
            
            if (attempt === maxRetries) {
                throw {
                    code: 'API_ERROR',
                    message: 'Service temporarily unavailable',
                    originalError: error
                };
            }
            
            // Wait before retry
            await new Promise(resolve => setTimeout(resolve, retryDelay * attempt));
        }
    }
}

/**
 * Stateless session management - all data stored in Laravel backend
 */
class SessionManager {
    constructor(apiBaseUrl) {
        this.apiBaseUrl = apiBaseUrl;
    }

    /**
     * Get user session data from Laravel backend
     */
    async getUserSession(chatId) {
        try {
            const response = await makeApiCall(`${this.apiBaseUrl}/api/telegram/session/${chatId}`);
            return response.data;
        } catch (error) {
            console.error('Failed to get user session:', error.message);
            return null;
        }
    }

    /**
     * Update user session data in Laravel backend
     */
    async updateUserSession(chatId, sessionData) {
        try {
            const response = await makeApiCall(`${this.apiBaseUrl}/api/telegram/session/${chatId}`, sessionData);
            return response.data;
        } catch (error) {
            console.error('Failed to update user session:', error.message);
            throw error;
        }
    }

    /**
     * Clear user session data
     */
    async clearUserSession(chatId) {
        try {
            await makeApiCall(`${this.apiBaseUrl}/api/telegram/session/${chatId}`, {}, { method: 'DELETE' });
        } catch (error) {
            console.error('Failed to clear user session:', error.message);
        }
    }
}

// Initialize session manager
let sessionManager;

/**
 * Main bot initialization with error handling
 */
async function initializeBot() {
    try {
        // Load configuration from Cloud Secret Manager
        await initializeConfig();
        
        // Initialize session manager
        sessionManager = new SessionManager(config.apiBaseUrl);
        
        // Initialize bot
        const bot = new TelegramBot(config.botToken, { polling: true });
        
        // Set up error handling
        bot.on('error', (error) => {
            console.error('Bot error:', error.message);
        });
        
        bot.on('polling_error', (error) => {
            console.error('Polling error:', error.message);
        });
        
        console.log('🤖 Bot initialized successfully');
        return bot;
    } catch (error) {
        console.error('❌ Bot initialization failed:', error.message);
        process.exit(1);
    }
}

// Export for use in main file
module.exports = {
    initializeBot,
    handleError,
    makeApiCall,
    SessionManager,
    config
};
