<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TelegramBot extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'bot_token',
        'bot_username',
        'webhook_url',
        'is_active',
        'settings',
        'order_notifications',
        'payment_notifications',
        'welcome_message',
        'help_message',
        'last_activity',
    ];

    protected $casts = [
        'settings' => 'array',
        'is_active' => 'boolean',
        'order_notifications' => 'boolean',
        'payment_notifications' => 'boolean',
        'last_activity' => 'datetime',
    ];

    /**
     * Get the vendor user
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope for active bots
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Check if bot is configured
     */
    public function isConfigured(): bool
    {
        return !empty($this->bot_token);
    }

    /**
     * Get webhook URL
     */
    public function getWebhookUrl(): string
    {
        return $this->webhook_url ?? route('telegram.webhook', ['token' => $this->bot_token]);
    }

    /**
     * Update last activity
     */
    public function updateActivity(): void
    {
        $this->update(['last_activity' => now()]);
    }
}
