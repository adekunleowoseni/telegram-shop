<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'gateway_name',
        'transaction_id',
        'amount',
        'currency',
        'status',
        'gateway_response',
        'verification_attempts',
        'last_verified_at',
        'payment_method',
        'customer_email',
        'gateway_reference',
        'webhook_received',
        'webhook_verified',
        'error_message',
        'metadata'
    ];

    protected $casts = [
        'gateway_response' => 'array',
        'metadata' => 'array',
        'last_verified_at' => 'datetime',
        'webhook_received' => 'boolean',
        'webhook_verified' => 'boolean',
        'amount' => 'decimal:2'
    ];

    /**
     * Get the order that owns the transaction
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Get the payment gateway
     */
    public function gateway()
    {
        return $this->belongsTo(PaymentGateway::class, 'gateway_name', 'name');
    }

    /**
     * Scope for successful payments
     */
    public function scopeSuccessful($query)
    {
        return $query->where('status', 'success');
    }

    /**
     * Scope for pending payments
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope for failed payments
     */
    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    /**
     * Check if payment is verified
     */
    public function isVerified(): bool
    {
        return $this->status === 'success' && $this->webhook_verified;
    }

    /**
     * Check if payment needs verification
     */
    public function needsVerification(): bool
    {
        return $this->status === 'pending' || 
               ($this->status === 'success' && !$this->webhook_verified);
    }

    /**
     * Get formatted amount
     */
    public function getFormattedAmountAttribute(): string
    {
        return number_format($this->amount, 2) . ' ' . strtoupper($this->currency);
    }

    /**
     * Get status badge class
     */
    public function getStatusBadgeClassAttribute(): string
    {
        return match($this->status) {
            'success' => 'bg-green-100 text-green-800',
            'pending' => 'bg-yellow-100 text-yellow-800',
            'failed' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800'
        };
    }
} 