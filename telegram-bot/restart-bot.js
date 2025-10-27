const { spawn } = require('child_process');
const fs = require('fs');
const path = require('path');

let botProcess = null;

function startBot() {
    console.log('🚀 Starting Telegram bot...');
    
    // Kill existing process if running
    if (botProcess) {
        botProcess.kill('SIGTERM');
        console.log('🔄 Restarting bot...');
    }
    
    // Start new bot process
    botProcess = spawn('node', ['index.js'], {
        stdio: 'inherit',
        cwd: __dirname
    });
    
    botProcess.on('error', (error) => {
        console.error('❌ Error starting bot:', error);
    });
    
    botProcess.on('exit', (code) => {
        console.log(`Bot process exited with code ${code}`);
    });
}

function watchForChanges() {
    console.log('👀 Watching for changes in Telegram bot files...');
    
    // Watch for changes in the current directory
    fs.watch(__dirname, { recursive: true }, (eventType, filename) => {
        if (filename && filename.endsWith('.js') && !filename.includes('restart-bot.js')) {
            console.log(`📝 File changed: ${filename}`);
            console.log('🔄 Restarting bot due to file change...');
            startBot();
        }
    });
}

// Handle process termination
process.on('SIGINT', () => {
    console.log('\n🛑 Shutting down...');
    if (botProcess) {
        botProcess.kill('SIGTERM');
    }
    process.exit(0);
});

process.on('SIGTERM', () => {
    console.log('\n🛑 Shutting down...');
    if (botProcess) {
        botProcess.kill('SIGTERM');
    }
    process.exit(0);
});

// Start the bot and watch for changes
startBot();
watchForChanges();

console.log('✅ Bot watcher started. Press Ctrl+C to stop.'); 