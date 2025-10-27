<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PaymentGateway extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'display_name',
        'type',
        'settings',
        'is_active',
        'is_test_mode',
        'webhook_url',
        'webhook_secret',
        'transaction_fee',
        'fixed_fee',
        'supported_currencies',
    ];

    protected $casts = [
        'settings' => 'array',
        'test_settings' => 'array',
        'is_active' => 'boolean',
        'is_test_mode' => 'boolean',
        'supported_currencies' => 'array',
    ];

    /**
     * Scope for active gateways
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Get API key from settings
     */
    public function getApiKey(): ?string
    {
        return $this->settings['api_key'] ?? null;
    }

    /**
     * Get secret key from settings
     */
    public function getSecretKey(): ?string
    {
        return $this->settings['secret_key'] ?? null;
    }

    /**
     * Check if gateway is in test mode
     */
    public function isTestMode(): bool
    {
        return $this->is_test_mode;
    }
}
