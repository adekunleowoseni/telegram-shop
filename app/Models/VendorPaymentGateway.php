<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class VendorPaymentGateway extends Model
{
    use HasFactory;

    protected $fillable = [
        'vendor_id',
        'name',
        'display_name',
        'type',
        'payment_link',
        'settings',
        'is_active',
        'is_test_mode',
        'transaction_fee',
        'fixed_fee',
        'supported_currencies',
        'description',
    ];

    protected $casts = [
        'settings' => 'array',
        'is_active' => 'boolean',
        'is_test_mode' => 'boolean',
        'supported_currencies' => 'array',
        'transaction_fee' => 'decimal:2',
        'fixed_fee' => 'decimal:2',
    ];

    /**
     * Get the vendor that owns this payment gateway
     */
    public function vendor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'vendor_id');
    }

    /**
     * Scope for active gateways
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Calculate fee for a given amount
     */
    public function calculateFee(float $amount): float
    {
        $percentageFee = ($amount * $this->transaction_fee) / 100;
        return $percentageFee + $this->fixed_fee;
    }

    /**
     * Get total amount with fees
     */
    public function getTotalWithFees(float $amount): float
    {
        return $amount + $this->calculateFee($amount);
    }
}
