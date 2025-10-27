<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SubscriptionPackage extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price',
        'duration',
        'features',
        'status',
        'max_products',
        'max_orders',
        'max_staff',
        'telegram_bot',
        'digital_products',
        'analytics',
        'custom_payment_gateway',
    ];

    protected $casts = [
        'features' => 'array',
        'telegram_bot' => 'boolean',
        'digital_products' => 'boolean',
        'analytics' => 'boolean',
        'custom_payment_gateway' => 'boolean',
        'max_products' => 'int',
        'max_orders'=> 'int',
        'max_staff'=> 'int',

    ];

    /**
     * Get vendor subscriptions for this package
     */
    public function vendorSubscriptions(): HasMany
    {
        return $this->hasMany(VendorSubscription::class);
    }

    /**
     * Scope for active packages
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
