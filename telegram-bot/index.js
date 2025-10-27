const TelegramBot = require('node-telegram-bot-api');
const axios = require('axios');
const express = require('express');
const cors = require('cors');
const bodyParser = require('body-parser');
require('dotenv').config();

const app = express();
const PORT = process.env.PORT || 3000;

// Middleware
app.use(cors());
app.use(bodyParser.json());

// Store bot instances for different vendors
const botInstances = new Map();

// Global order sessions storage
global.orderSessions = new Map();

// Global pagination sessions storage
global.paginationSessions = new Map();

// Global cart storage
global.userCarts = new Map();

// Laravel API base URL
const LARAVEL_API_URL = process.env.LARAVEL_API_URL || 'http://127.0.0.1:8001/api';

// Initialize bot for a vendor
function initializeBot(token, vendorId) {
    if (botInstances.has(vendorId)) {
        // If bot already exists, stop it and create a new one
        const existingBot = botInstances.get(vendorId);
        existingBot.stopPolling();
        botInstances.delete(vendorId);
    }

    // Use polling for local development
    const bot = new TelegramBot(token, { polling: true });
    
    // Store bot instance
    botInstances.set(vendorId, bot);
    
    return bot;
}

// Get all active vendors with bot tokens
async function getAllActiveVendors() {
    try {
        const timestamp = Date.now();
        const response = await axios.get(`${LARAVEL_API_URL}/vendors/active?_t=${timestamp}`);
        return response.data.filter(vendor => vendor.bot_token); // Only vendors with bot tokens
    } catch (error) {
        console.error('Error getting active vendors:', error.message);
        return [];
    }
}

// Get admin bot token for fallback
async function getAdminBotToken() {
    try {
        const timestamp = Date.now();
        const response = await axios.get(`${LARAVEL_API_URL}/settings/app?_t=${timestamp}`);
        return response.data.bot_token || null;
    } catch (error) {
        console.error('Error getting admin bot token:', error.message);
        return null;
    }
}

// Initialize bots for all active vendors
async function initializeAllVendorBots() {
    try {
        const activeVendors = await getAllActiveVendors();
        console.log(`Found ${activeVendors.length} active vendors with bot tokens`);
        
        if (activeVendors.length === 0) {
            // No vendors have bot tokens, use admin bot as platform-wide bot
            console.log('No vendors with bot tokens found. Initializing admin bot as platform-wide bot...');
            await initializeAdminBotAsPlatform();
        } else {
            // Vendors have bot tokens, initialize individual vendor bots
            console.log('Initializing individual vendor bots...');
            for (const vendor of activeVendors) {
                if (vendor.bot_token) {
                    const bot = initializeBot(vendor.bot_token, vendor.id);
                    
                    // Set up message handlers for each vendor bot
                    bot.on('message', async (msg) => {
                        console.log(`[Vendor ${vendor.id}] Received message:`, msg.text);
                        await handleMessage(bot, msg, vendor);
                    });
                    
                    bot.on('callback_query', async (callbackQuery) => {
                        console.log(`[Vendor ${vendor.id}] Received callback query:`, callbackQuery.data);
                        await handleCallbackQuery(bot, callbackQuery, vendor);
                    });
                    
                    console.log(`✅ Bot initialized for vendor ${vendor.id} (${vendor.name || vendor.company_name})`);
                }
            }
        }
        
    } catch (error) {
        console.error('Error initializing vendor bots:', error);
    }
}

// Initialize admin bot as platform-wide bot (when no vendors have bot tokens)
async function initializeAdminBotAsPlatform() {
    try {
        const adminBotToken = await getAdminBotToken();
        
        if (!adminBotToken) {
            console.error('❌ No admin bot token found. Please configure bot token in admin settings.');
            return;
        }
        
        const bot = initializeBot(adminBotToken, 'admin');
        
        // Get app settings for platform-wide bot
        const appSettings = await getAppSettings();
        const platformInfo = { 
            id: 'admin', 
            name: appSettings.app_name || 'My SaaS App',
            company_name: appSettings.company_name || 'Nexven',
            welcome_message: null,
            phone: appSettings.phone || 'N/A',
            email: appSettings.email || 'N/A',
            help_message: appSettings.help_message || null,
            is_platform_bot: true // Flag to indicate this is a platform-wide bot
        };
        
        // Set up message handlers for platform-wide bot
        bot.on('message', async (msg) => {
            console.log('[Platform Bot] Received message:', msg.text);
            await handleMessage(bot, msg, platformInfo);
        });
        
        bot.on('callback_query', async (callbackQuery) => {
            console.log('[Platform Bot] Received callback query:', callbackQuery.data);
            await handleCallbackQuery(bot, callbackQuery, platformInfo);
        });
        
        console.log('✅ Platform-wide bot initialized with admin token');
        
    } catch (error) {
        console.error('Error initializing platform-wide bot:', error);
    }
}

// Get vendor info by vendor ID
async function getVendorById(vendorId) {
    try {
        const response = await axios.get(`${LARAVEL_API_URL}/vendors/${vendorId}`);
        return response.data;
    } catch (error) {
        console.error('Error getting vendor by ID:', error.message);
        return null;
    }
}

// Get vendor bot info by vendor ID
async function getVendorBotInfo(vendorId) {
    try {
        // Add cache-busting parameter
        const timestamp = Date.now();
        const response = await axios.get(`${LARAVEL_API_URL}/telegram-bot/vendor/${vendorId}?_t=${timestamp}`);
        return response.data;
    } catch (error) {
        console.error('Error getting vendor bot info:', error.message);
        return null;
    }
}

// Get products for a vendor
async function getVendorProducts(vendorId) {
    try {
        // Add cache-busting parameter to ensure fresh data
        const timestamp = Date.now();
        const response = await axios.get(`${LARAVEL_API_URL}/vendors/${vendorId}/products?_t=${timestamp}`);
        console.log(`[BOT DEBUG] Fetched ${response.data.length} products for vendor ${vendorId}`);
        return response.data;
    } catch (error) {
        console.error('Error getting vendor products:', error.message);
        return [];
    }
}

// Create order
async function createOrder(orderData) {
    try {
        const response = await axios.post(`${LARAVEL_API_URL}/orders`, orderData);
        return response.data;
    } catch (error) {
        console.error('Error creating order:', error.message);
        return null;
    }
}

// Send notification to vendor
async function notifyVendor(vendorId, message) {
    try {
        const response = await axios.post(`${LARAVEL_API_URL}/vendors/${vendorId}/notify`, {
            message: message
        });
        return response.data;
    } catch (error) {
        console.error('Error notifying vendor:', error.message);
        return null;
    }
}

// Get enabled gateways for a vendor
async function getEnabledGateways(vendorId) {
    try {
        // Add cache-busting parameter
        const timestamp = Date.now();
        const response = await axios.get(`${LARAVEL_API_URL}/vendors/${vendorId}/gateways?_t=${timestamp}`);
        // New API returns { gateways: [...], using_admin_gateways: true/false }
        return response.data;
    } catch (error) {
        console.error('Error getting gateways:', error.message);
        return { gateways: [], using_admin_gateways: false };
    }
}

// Get app settings
async function getAppSettings() {
    try {
        // Add cache-busting parameter
        const timestamp = Date.now();
        const response = await axios.get(`${LARAVEL_API_URL}/settings/app?_t=${timestamp}`);
        return response.data;
    } catch (error) {
        console.error('Error getting app settings:', error.message);
        return {
            app_name: 'Nexven Shop',
            app_description: 'Your trusted online marketplace'
        };
    }
}

// Get all vendors
async function getAllVendors() {
    try {
        // Add cache-busting parameter
        const timestamp = Date.now();
        const response = await axios.get(`${LARAVEL_API_URL}/vendors?_t=${timestamp}`);
        return response.data;
    } catch (error) {
        console.error('Error getting all vendors:', error.message);
        return [];
    }
}

// Search products
async function searchProducts(query) {
    try {
        // Add cache-busting parameter
        const timestamp = Date.now();
        const response = await axios.get(`${LARAVEL_API_URL}/products/search?q=${encodeURIComponent(query)}&_t=${timestamp}`);
        return response.data;
    } catch (error) {
        console.error('Error searching products:', error.message);
        return [];
    }
}

// Get all categories
async function getCategories() {
    try {
        // Add cache-busting parameter
        const timestamp = Date.now();
        const response = await axios.get(`${LARAVEL_API_URL}/categories?_t=${timestamp}`);
        return response.data;
    } catch (error) {
        console.error('Error getting categories:', error.message);
        return [];
    }
}

// Get products by category
async function getCategoryProducts(categoryId) {
    try {
        // Add cache-busting parameter
        const timestamp = Date.now();
        const response = await axios.get(`${LARAVEL_API_URL}/categories/${categoryId}/products?_t=${timestamp}`);
        return response.data;
    } catch (error) {
        console.error('Error getting category products:', error.message);
        return { category: null, products: [] };
    }
}

// Cart management functions
function getCart(chatId) {
    if (!global.userCarts.has(chatId)) {
        global.userCarts.set(chatId, []);
    }
    return global.userCarts.get(chatId);
}

function addToCart(chatId, product) {
    const cart = getCart(chatId);
    const existingItem = cart.find(item => item.id === product.id);
    
    if (existingItem) {
        existingItem.quantity += 1;
    } else {
        cart.push({
            id: product.id,
            name: product.name,
            price: product.price,
            quantity: 1,
            vendor_id: product.vendor_id,
            vendor_name: product.vendor_name
        });
    }
    
    global.userCarts.set(chatId, cart);
    return cart;
}

function removeFromCart(chatId, productId) {
    const cart = getCart(chatId);
    const updatedCart = cart.filter(item => item.id !== productId);
    global.userCarts.set(chatId, updatedCart);
    return updatedCart;
}

function updateCartItemQuantity(chatId, productId, quantity) {
    const cart = getCart(chatId);
    const item = cart.find(item => item.id === productId);
    
    if (item) {
        if (quantity <= 0) {
            return removeFromCart(chatId, productId);
        } else {
            item.quantity = quantity;
            global.userCarts.set(chatId, cart);
        }
    }
    
    return cart;
}

function clearCart(chatId) {
    global.userCarts.set(chatId, []);
}

function getCartTotal(cart) {
    return cart.reduce((total, item) => total + (item.price * item.quantity), 0);
}

// API endpoint to get bot info for a vendor
app.get('/api/bot-info/:vendorId', async (req, res) => {
    const { vendorId } = req.params;
    
    try {
        const botInfo = await getVendorBotInfo(vendorId);
        if (!botInfo) {
            return res.status(404).json({ error: 'Bot configuration not found for this vendor' });
        }
        
        res.json(botInfo);
    } catch (error) {
        console.error('Error getting bot info:', error);
        res.status(500).json({ error: 'Internal server error' });
    }
});

// Simple test endpoint
app.get('/test', (req, res) => {
    res.json({ message: 'Bot server is running!', timestamp: new Date().toISOString() });
});



// Handle incoming messages
async function handleMessage(bot, message, vendor) {
    const chatId = message.chat.id;
    const text = message.text;

    // Handle order step if in session
    if (await handleOrderStep(bot, chatId, text)) {
        return;
    }

    // Handle search if in search session
    if (await handleSearchStep(bot, chatId, text)) {
        return;
    }

    try {
        if (text === '/start') {
            await sendWelcomeMessage(bot, chatId, vendor);
        } else if (text === '/products') {
            await sendProductsList(bot, chatId, vendor);
        } else if (text === '/help') {
            await sendHelpMessage(bot, chatId, vendor);
        } else if (text.startsWith('/product_')) {
            const productId = text.split('_')[1];
            await sendProductDetails(bot, chatId, productId, vendor);
        } else if (text.startsWith('/order_')) {
            const productId = text.split('_')[1];
            await startOrderProcess(bot, chatId, productId, vendor);
        } else {
            await sendUnknownCommand(bot, chatId);
        }
    } catch (error) {
        console.error('Error handling message:', error);
        await bot.sendMessage(chatId, 'Sorry, something went wrong. Please try again.');
    }
}

// Handle callback queries
async function handleCallbackQuery(bot, callbackQuery, vendor) {
    const chatId = callbackQuery.message.chat.id;
    const data = callbackQuery.data;

    try {
        if (data.startsWith('paygw_')) {
            // Format: paygw_{gatewayId}_{orderId}
            const parts = data.split('_');
            const gatewayId = parts[1];
            const orderId = parts[2];
            // Call Laravel API to create payment session
            try {
                const paymentResponse = await axios.post(`${LARAVEL_API_URL}/orders/${orderId}/pay`, {
                    gateway_id: gatewayId
                });
                // Debug log for API response
                console.log('[BOT PAYMENT DEBUG]', {
                    gatewayId,
                    orderId,
                    apiResponse: paymentResponse.data
                });
                if (paymentResponse.data && paymentResponse.data.payment_url) {
                    await bot.sendMessage(chatId, `Please complete your payment:\n${paymentResponse.data.payment_url}`);
                    // If confirmation_method is polling, show the 'I've Paid' button
                    if ((paymentResponse.data.confirmation_method || 'polling') === 'polling') {
                        await bot.sendMessage(chatId, 'Once you have completed your payment, click below:', {
                            reply_markup: {
                                inline_keyboard: [[{ text: "✅ I've Paid", callback_data: `checkpaid_${gatewayId}_${orderId}` }]]
                            }
                        });
                    }
                } else {
                    // Debug log for missing payment_url
                    console.error('[BOT PAYMENT ERROR] No payment_url in API response', {
                        gatewayId,
                        orderId,
                        apiResponse: paymentResponse.data
                    });
                    await bot.sendMessage(chatId, 'Could not generate payment link. Please try again.');
                }
            } catch (error) {
                // Debug log for API error
                console.error('[BOT PAYMENT ERROR] Exception during payment link generation', {
                    gatewayId,
                    orderId,
                    error: error.message,
                    response: error.response && error.response.data
                });
                await bot.sendMessage(chatId, 'Error generating payment link. Please try again.');
            }
            await bot.answerCallbackQuery(callbackQuery.id);
            return;
        }
        
        if (data === 'browse_products') {
            await sendProductsList(bot, chatId, vendor);
        } else if (data === 'browse_categories') {
            await sendCategoriesList(bot, chatId, vendor);
        } else if (data === 'browse_vendors') {
            await sendVendorsList(bot, chatId, vendor);
        } else if (data === 'search_products') {
            await startProductSearch(bot, chatId);
        } else if (data.startsWith('product_')) {
            const productId = data.split('_')[1];
            await sendProductDetails(bot, chatId, productId, vendor);
        } else if (data.startsWith('order_')) {
            const productId = data.split('_')[1];
            await startOrderProcess(bot, chatId, productId, vendor);
        } else if (data.startsWith('vendor_')) {
            const vendorId = data.split('_')[1];
            await sendVendorProducts(bot, chatId, vendorId);
        } else if (data.startsWith('category_')) {
            const categoryId = data.split('_')[1];
            await sendCategoryProducts(bot, chatId, categoryId);
        } else if (data.startsWith('products_page_')) {
            const page = parseInt(data.split('_')[2]);
            await sendProductsList(bot, chatId, vendor, page);
        } else if (data.startsWith('category_') && data.includes('_page_')) {
            const parts = data.split('_');
            const categoryId = parts[1];
            const page = parseInt(parts[3]);
            await sendCategoryProducts(bot, chatId, categoryId, page);
        } else if (data.startsWith('vendor_') && data.includes('_page_')) {
            const parts = data.split('_');
            const vendorId = parts[1];
            const page = parseInt(parts[3]);
            await sendVendorProducts(bot, chatId, vendorId, page);
        } else if (data.startsWith('search_') && data.includes('_page_')) {
            const parts = data.split('_');
            const query = decodeURIComponent(parts[1]);
            const page = parseInt(parts[3]);
            await handleProductSearch(bot, chatId, query, page);
        } else if (data === 'back_to_products') {
            await sendProductsList(bot, chatId, vendor);
        } else if (data === 'back_to_vendors') {
            await sendVendorsList(bot, chatId, vendor);
        } else if (data === 'back_to_categories') {
            await sendCategoriesList(bot, chatId, vendor);
        } else if (data === 'back_to_main') {
            await sendWelcomeMessage(bot, chatId, vendor);
        } else if (data === 'help') {
            await sendHelpMessage(bot, chatId, vendor);
        } else if (data === 'view_cart') {
            await sendCartView(bot, chatId);
        } else if (data === 'my_orders') {
            await sendMyOrders(bot, chatId, vendor);
        } else if (data === 'contact_support') {
            await sendContactSupport(bot, chatId, vendor);
        } else if (data === 'faq') {
            await sendFAQ(bot, chatId, vendor);
        } else if (data === 'about_us') {
            await sendAboutUs(bot, chatId, vendor);
        } else if (data === 'clear_cart') {
            clearCart(chatId);
            await bot.sendMessage(chatId, '🗑️ Cart cleared successfully!');
            await sendWelcomeMessage(bot, chatId, vendor);
        } else if (data === 'checkout_cart') {
            await startCartCheckout(bot, chatId, vendor);
        } else if (data.startsWith('add_to_cart_')) {
            const productId = data.split('_')[3];
            await handleAddToCart(bot, chatId, productId, vendor);
        } else if (data.startsWith('remove_from_cart_')) {
            const productId = data.split('_')[3];
            await handleRemoveFromCart(bot, chatId, productId, vendor);
        } else if (data.startsWith('update_quantity_')) {
            const parts = data.split('_');
            const productId = parts[3];
            const quantity = parseInt(parts[4]);
            await handleUpdateQuantity(bot, chatId, productId, quantity, vendor);
        }
        if (data.startsWith('checkpaid_paypal_')) {
            const orderId = data.split('_')[2];
            try {
                const response = await axios.get(`${LARAVEL_API_URL}/orders/${orderId}/check-paypal`);
                if (response.data.status === 'paid') {
                    await sendOrderConfirmationMessage(bot, chatId, orderId);
                } else {
                    await bot.sendMessage(chatId, '❌ Payment not yet confirmed. Please wait a few moments and try again.');
                }
            } catch (error) {
                await bot.sendMessage(chatId, 'Error checking payment status. Please try again later.');
            }
            await bot.answerCallbackQuery(callbackQuery.id);
            return;
        }
        if (data.startsWith('checkpaid_paystack_')) {
            const orderId = data.split('_')[2];
            try {
                const response = await axios.get(`${LARAVEL_API_URL}/orders/${orderId}/check-paystack`);
                if (response.data.status === 'paid') {
                    await sendOrderConfirmationMessage(bot, chatId, orderId);
                } else {
                    await bot.sendMessage(chatId, '❌ Payment not yet confirmed. Please wait a few moments and try again.');
                }
            } catch (error) {
                await bot.sendMessage(chatId, 'Error checking payment status. Please try again later.');
            }
            await bot.answerCallbackQuery(callbackQuery.id);
            return;
        }
        
        if (data.startsWith('checkpaid_monnify_')) {
            const orderId = data.split('_')[2];
            try {
                const response = await axios.get(`${LARAVEL_API_URL}/orders/${orderId}/check-monnify`);
                if (response.data.status === 'paid') {
                    await sendOrderConfirmationMessage(bot, chatId, orderId);
                } else {
                    await bot.sendMessage(chatId, '❌ Payment not yet confirmed. Please wait a few moments and try again.');
                }
            } catch (error) {
                await bot.sendMessage(chatId, 'Error checking payment status. Please try again later.');
            }
            await bot.answerCallbackQuery(callbackQuery.id);
            return;
        }
        
        // Generic handler for gateway ID-based callbacks (fallback)
        if (data.startsWith('checkpaid_') && data.split('_').length === 3) {
            const parts = data.split('_');
            const buttonGatewayId = parts[1];
            const orderId = parts[2];
            
            console.log(`[BOT DEBUG] Generic payment check for button gateway ID: ${buttonGatewayId}, order ID: ${orderId}`);
            
            try {
                // Get order details to find the actual payment gateway used
                const orderResponse = await axios.get(`${LARAVEL_API_URL}/orders/${orderId}`);
                const order = orderResponse.data;
                
                if (order && order.payment_gateway_id) {
                    console.log(`[BOT DEBUG] Order uses payment gateway ID: ${order.payment_gateway_id}`);
                    
                    // Get gateway info to determine the correct endpoint
                    const gatewaysResponse = await axios.get(`${LARAVEL_API_URL}/vendors/${order.user_id}/gateways`);
                    const gateways = gatewaysResponse.data.gateways || [];
                    const gateway = gateways.find(g => g.id == order.payment_gateway_id);
                    
                    if (gateway) {
                        console.log(`[BOT DEBUG] Found gateway: ${gateway.name} for order gateway ID: ${order.payment_gateway_id}`);
                        
                        let endpoint = '';
                        switch (gateway.name.toLowerCase()) {
                            case 'paypal':
                                endpoint = 'check-paypal';
                                break;
                            case 'paystack':
                                endpoint = 'check-paystack';
                                break;
                            case 'monnify':
                            case 'monify':
                                endpoint = 'check-monnify';
                                break;
                            default:
                                await bot.sendMessage(chatId, '❌ Unsupported payment gateway for status check.');
                                await bot.answerCallbackQuery(callbackQuery.id);
                                return;
                        }
                        
                        const response = await axios.get(`${LARAVEL_API_URL}/orders/${orderId}/${endpoint}`);
                        if (response.data.status === 'paid') {
                            await sendOrderConfirmationMessage(bot, chatId, orderId);
                        } else {
                            await bot.sendMessage(chatId, '❌ Payment not yet confirmed. Please wait a few moments and try again.');
                        }
                    } else {
                        console.log(`[BOT DEBUG] Gateway not found for order gateway ID: ${order.payment_gateway_id}`);
                        await bot.sendMessage(chatId, '❌ Could not determine payment gateway. Please contact support.');
                    }
                } else {
                    console.log(`[BOT DEBUG] Order has no payment gateway ID, using button gateway ID: ${buttonGatewayId}`);
                    
                    // Fallback to button gateway ID if order doesn't have payment gateway stored
                    const gatewaysResponse = await axios.get(`${LARAVEL_API_URL}/vendors/${order.user_id}/gateways`);
                    const gateways = gatewaysResponse.data.gateways || [];
                    const gateway = gateways.find(g => g.id == buttonGatewayId);
                    
                    if (gateway) {
                        console.log(`[BOT DEBUG] Found gateway: ${gateway.name} for button gateway ID: ${buttonGatewayId}`);
                        
                        let endpoint = '';
                        switch (gateway.name.toLowerCase()) {
                            case 'paypal':
                                endpoint = 'check-paypal';
                                break;
                            case 'paystack':
                                endpoint = 'check-paystack';
                                break;
                            case 'monnify':
                            case 'monify':
                                endpoint = 'check-monnify';
                                break;
                            default:
                                await bot.sendMessage(chatId, '❌ Unsupported payment gateway for status check.');
                                await bot.answerCallbackQuery(callbackQuery.id);
                                return;
                        }
                        
                        const response = await axios.get(`${LARAVEL_API_URL}/orders/${orderId}/${endpoint}`);
                        if (response.data.status === 'paid') {
                            await sendOrderConfirmationMessage(bot, chatId, orderId);
                        } else {
                            await bot.sendMessage(chatId, '❌ Payment not yet confirmed. Please wait a few moments and try again.');
                        }
                    } else {
                        console.log(`[BOT DEBUG] Gateway not found for button gateway ID: ${buttonGatewayId}`);
                        await bot.sendMessage(chatId, '❌ Could not determine payment gateway. Please contact support.');
                    }
                }
            } catch (error) {
                console.error('[BOT ERROR] Payment status check failed:', error.message);
                await bot.sendMessage(chatId, 'Error checking payment status. Please try again later.');
            }
            await bot.answerCallbackQuery(callbackQuery.id);
            return;
        }
        
        // Handle mark as received callback
        if (data.startsWith('mark_as_received_')) {
            const orderId = data.split('_')[3];
            try {
                const response = await axios.post(`${LARAVEL_API_URL}/orders/${orderId}/mark-received`);
                if (response.data.success) {
                    await bot.sendMessage(chatId, '✅ Order marked as received! Thank you for your purchase. We hope you enjoy your product! 🎉');
                } else {
                    await bot.sendMessage(chatId, '❌ Could not mark order as received. Please contact support.');
                }
            } catch (error) {
                console.error('Error marking order as received:', error);
                await bot.sendMessage(chatId, 'Error marking order as received. Please try again later.');
            }
            await bot.answerCallbackQuery(callbackQuery.id);
            return;
        }
        
        await bot.answerCallbackQuery(callbackQuery.id);
    } catch (error) {
        console.error('Error handling callback query:', error);
        await bot.sendMessage(chatId, 'Sorry, something went wrong. Please try again.');
    }
}

// Send welcome message
async function sendWelcomeMessage(bot, chatId, vendor) {
    // Get app settings for proper branding
    const appSettings = await getAppSettings();
    const appName = appSettings.app_name || 'My SaaS App';
    
    let shopName;
    let welcomeText;
    let keyboard;
    
    if (vendor.is_platform_bot) {
        // Platform-wide bot
        shopName = appName;
        welcomeText = vendor.welcome_message || 
            `Welcome to ${shopName}! 🛍️\n\n` +
            'Choose an option to get started:';
        
        keyboard = {
            inline_keyboard: [
                [
                    { text: '🛍️ Browse All Products', callback_data: 'browse_products' },
                    { text: '📂 Browse Categories', callback_data: 'browse_categories' }
                ],
                [
                    { text: '🏪 Browse Vendors', callback_data: 'browse_vendors' },
                    { text: '🔍 Search Products', callback_data: 'search_products' }
                ],
                [
                    { text: '🛒 View Cart', callback_data: 'view_cart' },
                    { text: '📋 My Orders', callback_data: 'my_orders' }
                ],
                [
                    { text: '❓ Help', callback_data: 'help' },
                    { text: '📞 Contact Support', callback_data: 'contact_support' }
                ],
                [
                    { text: '❔ FAQ', callback_data: 'faq' },
                    { text: 'ℹ️ About Us', callback_data: 'about_us' }
                ]
            ]
        };
    } else {
        // Vendor-specific bot
        shopName = vendor.company_name || vendor.name || appName;
        welcomeText = vendor.welcome_message || 
            `Welcome to ${shopName}! 🛍️\n\n` +
            'Choose an option to get started:';
        
        keyboard = {
            inline_keyboard: [
                [
                    { text: '🛍️ Browse Our Products', callback_data: 'browse_products' },
                    { text: '📂 Browse Categories', callback_data: 'browse_categories' }
                ],
                [
                    { text: '🔍 Search Products', callback_data: 'search_products' },
                    { text: '🛒 View Cart', callback_data: 'view_cart' }
                ],
                [
                    { text: '📋 My Orders', callback_data: 'my_orders' },
                    { text: '❓ Help', callback_data: 'help' }
                ],
                [
                    { text: '📞 Contact Support', callback_data: 'contact_support' },
                    { text: '❔ FAQ', callback_data: 'faq' }
                ]
            ]
        };
    }

    await bot.sendMessage(chatId, welcomeText, { reply_markup: keyboard });
}

// Send products list
async function sendProductsList(bot, chatId, vendor, page = 0) {
    let allProducts;
    let messageText;
    
    // Check if this is a vendor-specific bot or platform-wide bot
    if (vendor.is_platform_bot) {
        // Platform-wide bot: show all products from all vendors
        allProducts = await searchProducts(''); // Empty search returns all products
        messageText = `🛍️ Available Products (${allProducts.length} total from all vendors):\n\nPage ${page + 1} of ${Math.ceil(allProducts.length / 15)}\n\nSelect a product to view details:`;
        console.log(`[Platform Bot] sendProductsList: ${allProducts.length} total products from all vendors`);
    } else {
        // Vendor-specific bot: show only this vendor's products
        allProducts = await getVendorProducts(vendor.id);
        messageText = `🛍️ ${vendor.company_name || vendor.name} Products (${allProducts.length} total):\n\nPage ${page + 1} of ${Math.ceil(allProducts.length / 15)}\n\nSelect a product to view details:`;
        console.log(`[Vendor ${vendor.id}] sendProductsList: ${allProducts.length} products from vendor ${vendor.id}`);
    }
    
    if (allProducts.length === 0) {
        const noProductsMessage = vendor.is_platform_bot 
            ? 'No products available at the moment. Please check back later!'
            : 'No products available from this vendor at the moment.';
        await bot.sendMessage(chatId, noProductsMessage);
        return;
    }

    // Pagination settings
    const productsPerPage = 15;
    const totalPages = Math.ceil(allProducts.length / productsPerPage);
    const startIndex = page * productsPerPage;
    const endIndex = startIndex + productsPerPage;
    const currentProducts = allProducts.slice(startIndex, endIndex);

    // Create keyboard with paginated products
    const keyboard = {
        inline_keyboard: currentProducts.map(product => [
            { 
                text: `${product.name} - $${product.price}`, 
                callback_data: `product_${product.id}` 
            }
        ])
    };

    // Add navigation buttons
    const navigationRow = [];
    if (page > 0) {
        navigationRow.push({ text: '⬅️ Previous', callback_data: `products_page_${page - 1}` });
    }
    if (page < totalPages - 1) {
        navigationRow.push({ text: 'Next ➡️', callback_data: `products_page_${page + 1}` });
    }
    
    if (navigationRow.length > 0) {
        keyboard.inline_keyboard.push(navigationRow);
    }

    // Add back button
    keyboard.inline_keyboard.push([{ text: '⬅️ Back to Main Menu', callback_data: 'back_to_main' }]);

    console.log(`[BOT DEBUG] Creating keyboard with ${currentProducts.length} product buttons (page ${page + 1}/${totalPages})`);

    await bot.sendMessage(chatId, messageText, { reply_markup: keyboard });
}

// Send product details
async function sendProductDetails(bot, chatId, productId, vendor) {
    try {
        // Use the generic product endpoint instead of vendor-specific one
        const response = await axios.get(`${LARAVEL_API_URL}/products/${productId}`);
        const product = response.data;

        const message = `
🛍️ *${product.name}*

${product.description || 'No description available'}

💰 Price: $${product.price}
📦 Stock: ${product.inventory > 0 ? product.inventory : 'Out of stock'}
🆔 SKU: ${product.sku || 'N/A'}\
🏪 Vendor: ${product.vendor_name || 'Unknown Vendor'}

${product.inventory > 0 ? '✅ In stock and ready to order!' : '❌ Out of stock'}
        `;

        const keyboard = {
            inline_keyboard: [
                product.inventory > 0 ? [
                    { text: '🛒 Add to Cart', callback_data: `add_to_cart_${product.id}` },
                    { text: '🛒 Order Now', callback_data: `order_${product.id}` }
                ] : [],
                [{ text: '⬅️ Back to Products', callback_data: 'back_to_products' }]
            ].filter(row => row.length > 0)
        };

        // Send image with caption if available, otherwise send text message
        if (product.main_image) {
            // Construct full URL for the image - extract base URL without /api/ for static files
            const baseUrl = LARAVEL_API_URL.replace('/api', ''); // Remove /api from the end
            const fullImageUrl = `${baseUrl}${product.main_image}`;
            console.log(`[BOT DEBUG] Sending image with URL: ${fullImageUrl}`);
            
            try {
                await bot.sendPhoto(chatId, fullImageUrl, {
                    caption: message,
                    parse_mode: 'Markdown',
                    reply_markup: keyboard
                });
            } catch (imageError) {
                console.log(`[BOT DEBUG] Image sending failed, falling back to text message: ${imageError.message}`);
                // Fall back to text-only message if image sending fails
                await bot.sendMessage(chatId, message, { 
                    parse_mode: 'Markdown',
                    reply_markup: keyboard 
                });
            }
        } else {
            await bot.sendMessage(chatId, message, { 
                parse_mode: 'Markdown',
                reply_markup: keyboard 
            });
        }
    } catch (error) {
        console.error('Error getting product details:', error);
        await bot.sendMessage(chatId, 'Sorry, could not load product details. Please try again.');
    }
}

// Start order process (updated to collect customer details)
async function startOrderProcess(bot, chatId, productId, vendor) {
    try {
        // Use the generic product endpoint to get product details
        const response = await axios.get(`${LARAVEL_API_URL}/products/${productId}`);
        const product = response.data;

        if (product.inventory <= 0) {
            await bot.sendMessage(chatId, '❌ Sorry, this product is out of stock.');
            return;
        }

        // Start order session using the product's vendor_id
        const orderSession = {
            vendorId: product.vendor_id, // Use product's vendor_id instead of hardcoded vendor.id
            productId: product.id,
            telegramUserId: chatId, // Store Telegram user ID
            step: 'customer_name',
            orderData: { 
                product_id: product.id, 
                vendor_id: product.vendor_id, // Use product's vendor_id
                telegram_user_id: chatId // Include Telegram user ID in order data
            }
        };
        
        global.orderSessions.set(chatId, orderSession);
        
        // Debug logging
        console.log('🔍 DEBUG: Order session created:', {
            chatId: chatId,
            telegramUserId: orderSession.telegramUserId,
            productVendorId: product.vendor_id,
            orderData: orderSession.orderData
        });

        await bot.sendMessage(chatId, `🛒 Ordering: *${product.name}*\n\nPlease provide your name:`, { parse_mode: 'Markdown' });
    } catch (error) {
        console.error('Error starting order process:', error);
        await bot.sendMessage(chatId, 'Sorry, could not start order process. Please try again.');
    }
}

// Handle search step
async function handleSearchStep(bot, chatId, text) {
    const searchSession = global.searchSessions?.get(chatId);
    if (!searchSession || !searchSession.active) return false;

    // Process the search query
    await handleProductSearch(bot, chatId, text);
    
    // Clear the search session
    global.searchSessions.delete(chatId);
    
    return true;
}

// Handle order steps (call this from your message handler)
async function handleOrderStep(bot, chatId, text) {
    const session = global.orderSessions.get(chatId);
    if (!session) return false;

    // Debug logging for each step
    console.log('🔍 DEBUG: Processing order step:', {
        chatId: chatId,
        step: session.step,
        telegramUserId: session.telegramUserId,
        orderData: session.orderData
    });

    if (session.step === 'customer_name') {
        session.orderData.customer_name = text;
        session.step = 'customer_phone';
        await bot.sendMessage(chatId, 'Please provide your phone number:');
    } else if (session.step === 'customer_phone') {
        session.orderData.customer_phone = text;
        session.step = 'customer_email';
        await bot.sendMessage(chatId, 'Please provide your email address:');
    } else if (session.step === 'customer_email') {
        session.orderData.customer_email = text;
        session.step = 'customer_address';
        await bot.sendMessage(chatId, 'Please provide your delivery address:');
    } else if (session.step === 'customer_address') {
        session.orderData.customer_address = text;
        // All details collected, create order
        try {
            // Ensure telegram_user_id is included in the order data
            const orderData = {
                ...session.orderData,
                telegram_user_id: session.telegramUserId || chatId
            };
            
            // Debug logging before API call
            console.log('🔍 DEBUG: Creating order with data:', {
                chatId: chatId,
                telegramUserId: session.telegramUserId,
                telegram_user_id: orderData.telegram_user_id,
                fullOrderData: orderData
            });
            
            let orderResponse;
            
            // Check if this is a cart checkout or single product order
            if (session.cart) {
                // Cart checkout - create multiple orders or single order with multiple items
                orderResponse = await axios.post(`${LARAVEL_API_URL}/orders/cart-checkout`, orderData);
            } else {
                // Single product order
                orderResponse = await axios.post(`${LARAVEL_API_URL}/orders`, orderData);
            }
            
            console.log('Order API response:', JSON.stringify(orderResponse.data, null, 2));
            
            if (orderResponse.data && orderResponse.data.order && orderResponse.data.order.id) {
                session.orderId = orderResponse.data.order.id;
                await bot.sendMessage(chatId, '✅ Order created! Now choose a payment method:');
                await presentPaymentGateways(bot, chatId, session.vendorId, session.orderId);
                
                // Clear cart if this was a cart checkout
                if (session.cart) {
                    clearCart(chatId);
                }
                
                global.orderSessions.delete(chatId);
            } else {
                await bot.sendMessage(chatId, 'Could not create order. Please try again.');
            }
        } catch (error) {
            console.error('Error creating order:', error);
            await bot.sendMessage(chatId, 'Error creating order. Please try again.');
        }
    }
    return true;
}

// Present payment gateways to the customer
async function presentPaymentGateways(bot, chatId, vendorId, orderId) {
    const gatewayResult = await getEnabledGateways(vendorId);
    const gateways = gatewayResult.gateways || [];
    const usingAdminGateways = gatewayResult.using_admin_gateways;

    if (!gateways || gateways.length === 0) {
        await bot.sendMessage(chatId, 'No payment gateways are available at the moment.');
        return;
    }
    const keyboard = {
        inline_keyboard: gateways.map(gw => [
            { text: gw.name + (gw.is_test_mode ? ' (Test)' : ''), callback_data: `paygw_${gw.id}_${orderId}` }
        ])
    };
    let message = 'Choose a payment method:';
    if (usingAdminGateways) {
        message += '\n\nNote: This vendor does not have their own payment gateways. You are using the default payment methods.';
    }
    await bot.sendMessage(chatId, message, { reply_markup: keyboard });
}

// Send help message
async function sendHelpMessage(bot, chatId, vendor) {
    const helpText = vendor.help_message || 
        `🤝 *Help & Support*\n\n` +
        `Here's how to use our shop:\n\n` +
        `📋 *Commands:*\n` +
        `• /start - Welcome message\n` +
        `• /products - Browse products\n` +
        `• /help - This help message\n\n` +
        `🛒 *How to Order:*\n` +
        `1. Use /products to browse\n` +
        `2. Select a product\n` +
        `3. Add to cart or order directly\n` +
        `4. View your cart\n` +
        `5. Complete your order\n\n` +
        `🛒 *Cart Features:*\n` +
        `• Add products to cart\n` +
        `• Remove items from cart\n` +
        `• View cart contents\n` +
        `• Checkout from cart\n\n` +
        `📞 *Need Help?*\n` +
        `Contact: ${vendor.phone || 'Not available'}\n` +
        `Email: ${vendor.email || 'Not available'}`;

    const keyboard = {
        inline_keyboard: [
            [
                { text: '📞 Contact Support', callback_data: 'contact_support' },
                { text: '❔ FAQ', callback_data: 'faq' }
            ],
            [
                { text: 'ℹ️ About Us', callback_data: 'about_us' },
                { text: '⬅️ Back to Main Menu', callback_data: 'back_to_main' }
            ]
        ]
    };

    await bot.sendMessage(chatId, helpText, { 
        parse_mode: 'Markdown',
        reply_markup: keyboard 
    });
}

// Send contact support message
async function sendContactSupport(bot, chatId, vendor) {
    const contactText = `📞 *Contact Support*\n\n` +
        `We're here to help! Here's how you can reach us:\n\n` +
        `🏪 *${vendor.company_name || vendor.name || 'Our Shop'}*\n` +
        `📧 Email: ${vendor.email || 'support@example.com'}\n` +
        `📱 Phone: ${vendor.phone || '+1234567890'}\n` +
        `📍 Address: ${vendor.address || 'Not available'}\n\n` +
        `⏰ *Business Hours:*\n` +
        `Monday - Friday: 9:00 AM - 6:00 PM\n` +
        `Saturday: 10:00 AM - 4:00 PM\n` +
        `Sunday: Closed\n\n` +
        `💬 *Live Chat:* Available during business hours\n` +
        `📧 *Email Support:* 24/7 response within 24 hours`;

    const keyboard = {
        inline_keyboard: [
            [
                { text: '❓ Help', callback_data: 'help' },
                { text: '❔ FAQ', callback_data: 'faq' }
            ],
            [
                { text: '⬅️ Back to Main Menu', callback_data: 'back_to_main' }
            ]
        ]
    };

    await bot.sendMessage(chatId, contactText, { 
        parse_mode: 'Markdown',
        reply_markup: keyboard 
    });
}

// Send FAQ message
async function sendFAQ(bot, chatId, vendor) {
    const faqText = `❔ *Frequently Asked Questions*\n\n` +
        `🤔 *How do I place an order?*\n` +
        `1. Browse our products\n` +
        `2. Select items you want\n` +
        `3. Add to cart or order directly\n` +
        `4. Complete payment\n` +
        `5. Receive confirmation\n\n` +
        `💳 *What payment methods do you accept?*\n` +
        `We accept various payment methods including:\n` +
        `• Credit/Debit Cards\n` +
        `• PayPal\n` +
        `• Bank Transfers\n` +
        `• Mobile Money\n\n` +
        `🚚 *How long does delivery take?*\n` +
        `• Local delivery: 1-3 business days\n` +
        `• National shipping: 3-7 business days\n` +
        `• International: 7-14 business days\n\n` +
        `🔄 *What's your return policy?*\n` +
        `• 30-day return window\n` +
        `• Items must be unused and in original packaging\n` +
        `• Contact us for return authorization\n\n` +
        `🔒 *Is my payment secure?*\n` +
        `Yes! We use industry-standard encryption and secure payment gateways to protect your information.`;

    const keyboard = {
        inline_keyboard: [
            [
                { text: '❓ Help', callback_data: 'help' },
                { text: '📞 Contact Support', callback_data: 'contact_support' }
            ],
            [
                { text: '⬅️ Back to Main Menu', callback_data: 'back_to_main' }
            ]
        ]
    };

    await bot.sendMessage(chatId, faqText, { 
        parse_mode: 'Markdown',
        reply_markup: keyboard 
    });
}

// Send about us message
async function sendAboutUs(bot, chatId, vendor) {
    const aboutText = `ℹ️ *About ${vendor.company_name || vendor.name || 'Our Shop'}*\n\n` +
        `Welcome to our online marketplace! We're dedicated to providing you with the best shopping experience.\n\n` +
        `🌟 *Our Mission:*\n` +
        `To connect customers with quality products from trusted vendors, making shopping convenient and enjoyable.\n\n` +
        `🏆 *Why Choose Us?*\n` +
        `• Wide selection of products\n` +
        `• Secure payment options\n` +
        `• Fast and reliable delivery\n` +
        `• Excellent customer service\n` +
        `• Quality guaranteed\n\n` +
        `📈 *Our Numbers:*\n` +
        `• ${vendor.company_name ? 'Established' : 'Serving customers'} since ${new Date().getFullYear() - 2}\n` +
        `• Thousands of satisfied customers\n` +
        `• Multiple trusted vendors\n` +
        `• 24/7 customer support\n\n` +
        `🤝 *Our Commitment:*\n` +
        `We're committed to providing you with:\n` +
        `• Quality products\n` +
        `• Competitive prices\n` +
        `• Excellent service\n` +
        `• Secure transactions`;

    const keyboard = {
        inline_keyboard: [
            [
                { text: '❓ Help', callback_data: 'help' },
                { text: '📞 Contact Support', callback_data: 'contact_support' }
            ],
            [
                { text: '⬅️ Back to Main Menu', callback_data: 'back_to_main' }
            ]
        ]
    };

    await bot.sendMessage(chatId, aboutText, { 
        parse_mode: 'Markdown',
        reply_markup: keyboard 
    });
}

// Send my orders message
async function sendMyOrders(bot, chatId, vendor) {
    const ordersText = `📋 *My Orders*\n\n` +
        `Here you can view your order history and track current orders.\n\n` +
        `🔍 *To view your orders:*\n` +
        `Please contact our customer support with your order number or email address.\n\n` +
        `📞 *Contact Information:*\n` +
        `Email: ${vendor.email || 'support@example.com'}\n` +
        `Phone: ${vendor.phone || '+1234567890'}\n\n` +
        `📝 *Order Status Types:*\n` +
        `• Pending - Order received, processing\n` +
        `• Confirmed - Payment received, preparing\n` +
        `• Shipped - On its way to you\n` +
        `• Delivered - Successfully delivered\n` +
        `• Cancelled - Order cancelled\n\n` +
        `💡 *Need to track an order?*\n` +
        `Contact our support team with your order number.`;

    const keyboard = {
        inline_keyboard: [
            [
                { text: '📞 Contact Support', callback_data: 'contact_support' },
                { text: '❓ Help', callback_data: 'help' }
            ],
            [
                { text: '⬅️ Back to Main Menu', callback_data: 'back_to_main' }
            ]
        ]
    };

    await bot.sendMessage(chatId, ordersText, { 
        parse_mode: 'Markdown',
        reply_markup: keyboard 
    });
}

// Send unknown command message
async function sendUnknownCommand(bot, chatId) {
    await bot.sendMessage(
        chatId,
        '❓ Unknown command. Use /help to see available commands.'
    );
}

// Send cart view
async function sendCartView(bot, chatId) {
    const cart = getCart(chatId);
    
    if (cart.length === 0) {
        await bot.sendMessage(
            chatId, 
            '🛒 Your cart is empty.\n\nBrowse products to add items to your cart!',
            { reply_markup: { inline_keyboard: [[{ text: '⬅️ Back to Main Menu', callback_data: 'back_to_main' }]] } }
        );
        return;
    }
    
    const total = getCartTotal(cart);
    let cartText = `🛒 *Your Cart*\n\n`;
    
    cart.forEach((item, index) => {
        cartText += `${index + 1}. *${item.name}*\n`;
        cartText += `   💰 $${item.price} x ${item.quantity} = $${(item.price * item.quantity).toFixed(2)}\n`;
        cartText += `   🏪 ${item.vendor_name}\n\n`;
    });
    
    cartText += `💰 *Total: $${total.toFixed(2)}*\n\n`;
    cartText += `Select an option:`;
    
    // Create keyboard with cart items and controls
    const keyboard = {
        inline_keyboard: []
    };
    
    // Add cart items with quantity controls
    cart.forEach((item, index) => {
        const itemRow = [
            { text: `🗑️ ${item.name}`, callback_data: `remove_from_cart_${item.id}` }
        ];
        
        // Add quantity controls
        const quantityRow = [];
        if (item.quantity > 1) {
            quantityRow.push({ text: '➖', callback_data: `update_quantity_${item.id}_${item.quantity - 1}` });
        }
        quantityRow.push({ text: `${item.quantity}`, callback_data: `product_${item.id}` });
        quantityRow.push({ text: '➕', callback_data: `update_quantity_${item.id}_${item.quantity + 1}` });
        
        keyboard.inline_keyboard.push(itemRow);
        keyboard.inline_keyboard.push(quantityRow);
    });
    
    // Add action buttons
    keyboard.inline_keyboard.push([
        { text: '🛒 Checkout', callback_data: 'checkout_cart' },
        { text: '🗑️ Clear Cart', callback_data: 'clear_cart' }
    ]);
    
    keyboard.inline_keyboard.push([{ text: '⬅️ Back to Main Menu', callback_data: 'back_to_main' }]);
    
    await bot.sendMessage(chatId, cartText, { 
        parse_mode: 'Markdown',
        reply_markup: keyboard 
    });
}

// Send vendors list
async function sendVendorsList(bot, chatId, vendor) {
    // If this is a vendor-specific bot, don't show vendors list
    if (!vendor.is_platform_bot) {
        await bot.sendMessage(chatId, 'This feature is not available for individual vendor bots.');
        return;
    }
    
    const vendors = await getAllVendors();
    
    if (vendors.length === 0) {
        await bot.sendMessage(chatId, 'No vendors available at the moment. Please check back later!');
        return;
    }

    // Create keyboard with vendor buttons
    const keyboard = {
        inline_keyboard: vendors.map(vendor => [
            { 
                text: `${vendor.company_name || vendor.name}`, 
                callback_data: `vendor_${vendor.id}` 
            }
        ]).concat([
            [{ text: '⬅️ Back to Main Menu', callback_data: 'back_to_main' }]
        ])
    };

    await bot.sendMessage(
        chatId, 
        `🏪 Available Vendors (${vendors.length} total):\n\nSelect a vendor to browse their products:`,
        { reply_markup: keyboard }
    );
}

// Send categories list
async function sendCategoriesList(bot, chatId, vendor) {
    let categories;
    let messageText;
    
    if (vendor.is_platform_bot) {
        // Platform-wide bot: show all categories
        categories = await getCategories();
        messageText = `📂 Available Categories (${categories.length} total):\n\nSelect a category to browse products:`;
    } else {
        // Vendor-specific bot: show only categories that have this vendor's products
        const allCategories = await getCategories();
        const vendorProducts = await getVendorProducts(vendor.id);
        
        // Filter categories to only show those that have products from this vendor
        const vendorProductCategories = new Set(vendorProducts.map(p => p.category).filter(Boolean));
        categories = allCategories.filter(cat => vendorProductCategories.has(cat.name));
        
        messageText = `📂 ${vendor.company_name || vendor.name} Categories (${categories.length} total):\n\nSelect a category to browse our products:`;
    }
    
    if (categories.length === 0) {
        const noCategoriesMessage = vendor.is_platform_bot 
            ? 'No categories available at the moment. Please check back later!'
            : 'No categories available from this vendor at the moment.';
        await bot.sendMessage(chatId, noCategoriesMessage);
        return;
    }

    // Create keyboard with category buttons
    const keyboard = {
        inline_keyboard: categories.map(category => [
            { 
                text: `${category.name} (${category.product_count} products)`, 
                callback_data: `category_${category.id}` 
            }
        ]).concat([
            [{ text: '⬅️ Back to Main Menu', callback_data: 'back_to_main' }]
        ])
    };

    await bot.sendMessage(chatId, messageText, { reply_markup: keyboard });
}

// Send vendor products
async function sendVendorProducts(bot, chatId, vendorId, page = 0) {
    const products = await getVendorProducts(vendorId);
    
    if (products.length === 0) {
        await bot.sendMessage(chatId, 'No products available from this vendor at the moment.');
        return;
    }

    // Pagination settings
    const productsPerPage = 15;
    const totalPages = Math.ceil(products.length / productsPerPage);
    const startIndex = page * productsPerPage;
    const endIndex = startIndex + productsPerPage;
    const currentProducts = products.slice(startIndex, endIndex);

    // Create keyboard with paginated products
    const keyboard = {
        inline_keyboard: currentProducts.map(product => [
            { 
                text: `${product.name} - $${product.price}`, 
                callback_data: `product_${product.id}` 
            }
        ])
    };

    // Add navigation buttons
    const navigationRow = [];
    if (page > 0) {
        navigationRow.push({ text: '⬅️ Previous', callback_data: `vendor_${vendorId}_page_${page - 1}` });
    }
    if (page < totalPages - 1) {
        navigationRow.push({ text: 'Next ➡️', callback_data: `vendor_${vendorId}_page_${page + 1}` });
    }
    
    if (navigationRow.length > 0) {
        keyboard.inline_keyboard.push(navigationRow);
    }

    // Add back button
    keyboard.inline_keyboard.push([{ text: '⬅️ Back to Vendors', callback_data: 'back_to_vendors' }]);

    await bot.sendMessage(
        chatId, 
        `🛍️ Vendor Products (${products.length} total):\n\nPage ${page + 1} of ${totalPages}\n\nSelect a product to view details:`,
        { reply_markup: keyboard }
    );
}

// Send category products
async function sendCategoryProducts(bot, chatId, categoryId, page = 0) {
    const result = await getCategoryProducts(categoryId);
    const { category, products } = result;
    
    if (!category) {
        await bot.sendMessage(chatId, 'Category not found. Please try again.');
        return;
    }
    
    if (products.length === 0) {
        await bot.sendMessage(chatId, `No products available in the "${category.name}" category at the moment.`);
        return;
    }

    // Pagination settings
    const productsPerPage = 15;
    const totalPages = Math.ceil(products.length / productsPerPage);
    const startIndex = page * productsPerPage;
    const endIndex = startIndex + productsPerPage;
    const currentProducts = products.slice(startIndex, endIndex);

    // Create keyboard with paginated products
    const keyboard = {
        inline_keyboard: currentProducts.map(product => [
            { 
                text: `${product.name} - $${product.price}`, 
                callback_data: `product_${product.id}` 
            }
        ])
    };

    // Add navigation buttons
    const navigationRow = [];
    if (page > 0) {
        navigationRow.push({ text: '⬅️ Previous', callback_data: `category_${categoryId}_page_${page - 1}` });
    }
    if (page < totalPages - 1) {
        navigationRow.push({ text: 'Next ➡️', callback_data: `category_${categoryId}_page_${page + 1}` });
    }
    
    if (navigationRow.length > 0) {
        keyboard.inline_keyboard.push(navigationRow);
    }

    // Add back button
    keyboard.inline_keyboard.push([{ text: '⬅️ Back to Categories', callback_data: 'back_to_categories' }]);

    await bot.sendMessage(
        chatId, 
        `📂 ${category.name} (${products.length} products):\n\nPage ${page + 1} of ${totalPages}\n\nSelect a product to view details:`,
        { reply_markup: keyboard }
    );
}

// Handle product search
async function handleProductSearch(bot, chatId, query, page = 0) {
    const products = await searchProducts(query);
    
    if (products.length === 0) {
        await bot.sendMessage(
            chatId, 
            `🔍 No products found for "${query}"\n\nTry searching with different keywords.`,
            { reply_markup: { inline_keyboard: [[{ text: '⬅️ Back to Main Menu', callback_data: 'back_to_main' }]] } }
        );
        return;
    }

    // Pagination settings
    const productsPerPage = 15;
    const totalPages = Math.ceil(products.length / productsPerPage);
    const startIndex = page * productsPerPage;
    const endIndex = startIndex + productsPerPage;
    const currentProducts = products.slice(startIndex, endIndex);

    // Create keyboard with paginated products
    const keyboard = {
        inline_keyboard: currentProducts.map(product => [
            { 
                text: `${product.name} - $${product.price}`, 
                callback_data: `product_${product.id}` 
            }
        ])
    };

    // Add navigation buttons
    const navigationRow = [];
    if (page > 0) {
        navigationRow.push({ text: '⬅️ Previous', callback_data: `search_${encodeURIComponent(query)}_page_${page - 1}` });
    }
    if (page < totalPages - 1) {
        navigationRow.push({ text: 'Next ➡️', callback_data: `search_${encodeURIComponent(query)}_page_${page + 1}` });
    }
    
    if (navigationRow.length > 0) {
        keyboard.inline_keyboard.push(navigationRow);
    }

    // Add back button
    keyboard.inline_keyboard.push([{ text: '⬅️ Back to Main Menu', callback_data: 'back_to_main' }]);

    await bot.sendMessage(
        chatId, 
        `🔍 Search Results for "${query}":\n\nFound ${products.length} product(s)\nPage ${page + 1} of ${totalPages}:`,
        { reply_markup: keyboard }
    );
}

// Start product search
async function startProductSearch(bot, chatId) {
    // Initialize search session
    if (!global.searchSessions) {
        global.searchSessions = new Map();
    }
    
    global.searchSessions.set(chatId, { active: true });
    
    await bot.sendMessage(
        chatId, 
        '🔍 *Product Search*\n\nPlease enter the name or description of the product you\'re looking for:',
        { parse_mode: 'Markdown' }
    );
}

// Cart handler functions
async function handleAddToCart(bot, chatId, productId, vendor) {
    try {
        const response = await axios.get(`${LARAVEL_API_URL}/products/${productId}`);
        const product = response.data;
        
        if (product.inventory <= 0) {
            await bot.sendMessage(chatId, '❌ Sorry, this product is out of stock.');
            return;
        }
        
        addToCart(chatId, product);
        await bot.sendMessage(chatId, `✅ *${product.name}* added to cart!`, { parse_mode: 'Markdown' });
        
        // Show updated cart
        await sendCartView(bot, chatId);
    } catch (error) {
        console.error('Error adding to cart:', error);
        await bot.sendMessage(chatId, '❌ Error adding product to cart. Please try again.');
    }
}

async function handleRemoveFromCart(bot, chatId, productId, vendor) {
    try {
        const cart = getCart(chatId);
        const item = cart.find(item => item.id == productId);
        
        if (!item) {
            await bot.sendMessage(chatId, '❌ Item not found in cart.');
            return;
        }
        
        removeFromCart(chatId, productId);
        await bot.sendMessage(chatId, `🗑️ *${item.name}* removed from cart!`, { parse_mode: 'Markdown' });
        
        // Show updated cart
        await sendCartView(bot, chatId);
    } catch (error) {
        console.error('Error removing from cart:', error);
        await bot.sendMessage(chatId, '❌ Error removing product from cart. Please try again.');
    }
}

async function handleUpdateQuantity(bot, chatId, productId, quantity, vendor) {
    try {
        const cart = getCart(chatId);
        const item = cart.find(item => item.id == productId);
        
        if (!item) {
            await bot.sendMessage(chatId, '❌ Item not found in cart.');
            return;
        }
        
        updateCartItemQuantity(chatId, productId, quantity);
        
        if (quantity <= 0) {
            await bot.sendMessage(chatId, `🗑️ *${item.name}* removed from cart!`, { parse_mode: 'Markdown' });
        } else {
            await bot.sendMessage(chatId, `✅ *${item.name}* quantity updated to ${quantity}!`, { parse_mode: 'Markdown' });
        }
        
        // Show updated cart
        await sendCartView(bot, chatId);
    } catch (error) {
        console.error('Error updating quantity:', error);
        await bot.sendMessage(chatId, '❌ Error updating quantity. Please try again.');
    }
}

async function startCartCheckout(bot, chatId, vendor) {
    const cart = getCart(chatId);
    
    if (cart.length === 0) {
        await bot.sendMessage(chatId, '🛒 Your cart is empty. Add some products first!');
        return;
    }
    
    // Check if all items are from the same vendor
    const vendors = [...new Set(cart.map(item => item.vendor_id))];
    
    if (vendors.length > 1) {
        await bot.sendMessage(
            chatId, 
            '⚠️ Your cart contains items from different vendors. Please checkout items from one vendor at a time.',
            { reply_markup: { inline_keyboard: [[{ text: '⬅️ Back to Cart', callback_data: 'view_cart' }]] } }
        );
        return;
    }
    
    // Start checkout process
    const vendorId = vendors[0];
    const total = getCartTotal(cart);
    
    // Create order data from cart
    const orderData = {
        vendor_id: vendorId,
        telegram_user_id: chatId,
        cart_items: cart.map(item => ({
            product_id: item.id,
            quantity: item.quantity,
            price: item.price
        })),
        total_amount: total
    };
    
    // Store checkout session
    const checkoutSession = {
        vendorId: vendorId,
        cart: cart,
        total: total,
        step: 'customer_name',
        orderData: orderData
    };
    
    global.orderSessions.set(chatId, checkoutSession);
    
    await bot.sendMessage(
        chatId, 
        `🛒 *Cart Checkout*\n\nTotal Items: ${cart.length}\nTotal Amount: $${total.toFixed(2)}\n\nPlease provide your name:`,
        { parse_mode: 'Markdown' }
    );
}

// Send order confirmation message
async function sendOrderConfirmationMessage(bot, chatId, orderId) {
    try {
        const order = await axios.get(`${LARAVEL_API_URL}/orders/${orderId}`);
        const orderData = order.data;

        const message = `✅ *Order Confirmed!*\n\n` +
            `🛍️ *Order Details:*\n` +
            `• Order ID: ${orderData.id}\n` +
            `• Product: ${orderData.product_name}\n` +
            `• Price: $${orderData.total_price}\n` +
            `• Status: ${orderData.status}\n` +
            `• Payment Method: ${orderData.payment_method}\n` +
            `• Payment Status: ${orderData.payment_status}\n` +
            `• Delivery Address: ${orderData.delivery_address}\n` +
            `• Customer Name: ${orderData.customer_name}\n` +
            `• Customer Phone: ${orderData.customer_phone}\n` +
            `• Customer Email: ${orderData.customer_email}\n` +
            `• Created At: ${orderData.created_at}\n` +
            `• Updated At: ${orderData.updated_at}\n\n` +
            `Thank you for your purchase! We will notify you once your order is ready for delivery.`;

        await bot.sendMessage(chatId, message, { parse_mode: 'Markdown' });

        // Notify vendor
        await notifyVendor(orderData.vendor_id, `New order received! Order ID: ${orderData.id}`);

    } catch (error) {
        console.error('Error sending order confirmation:', error);
        await bot.sendMessage(chatId, 'Error sending order confirmation. Please try again.');
    }
}

// Main function to run the bot
async function runBot() {
    try {
        console.log('🚀 Starting multi-vendor bot system...');
        
        // Initialize bots for all active vendors
        await initializeAllVendorBots();
        
        console.log('✅ Multi-vendor bot system initialized successfully');
        
        // Set up periodic refresh of vendor bots (every 5 minutes)
        setInterval(async () => {
            console.log('🔄 Refreshing vendor bot instances...');
            await initializeAllVendorBots();
        }, 5 * 60 * 1000); // 5 minutes
        
    } catch (error) {
        console.error('Error initializing multi-vendor bot system:', error);
    }
}

// Start the bot
runBot();
