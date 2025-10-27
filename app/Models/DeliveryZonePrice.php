<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeliveryZonePrice extends Model
{
    protected $fillable = [
        'delivery_zone_id',
        'product_id',
        'price',
        'free_shipping_threshold',
        'estimated_days_min',
        'estimated_days_max',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'free_shipping_threshold' => 'decimal:2',
        'estimated_days_min' => 'integer',
        'estimated_days_max' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Get the delivery zone that owns this price
     */
    public function deliveryZone(): BelongsTo
    {
        return $this->belongsTo(DeliveryZone::class);
    }

    /**
     * Get the product that owns this price
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get formatted price
     */
    public function getFormattedPriceAttribute()
    {
        return '$' . number_format($this->price, 2);
    }

    /**
     * Get formatted free shipping threshold
     */
    public function getFormattedFreeShippingThresholdAttribute()
    {
        if (!$this->free_shipping_threshold) {
            return null;
        }
        return '$' . number_format($this->free_shipping_threshold, 2);
    }

    /**
     * Get estimated delivery range
     */
    public function getEstimatedDeliveryRangeAttribute()
    {
        if (!$this->estimated_days_min && !$this->estimated_days_max) {
            return null;
        }

        if ($this->estimated_days_min && $this->estimated_days_max) {
            if ($this->estimated_days_min === $this->estimated_days_max) {
                return $this->estimated_days_min . ' day' . ($this->estimated_days_min > 1 ? 's' : '');
            }
            return $this->estimated_days_min . '-' . $this->estimated_days_max . ' days';
        }

        if ($this->estimated_days_min) {
            return $this->estimated_days_min . '+ days';
        }

        if ($this->estimated_days_max) {
            return 'Up to ' . $this->estimated_days_max . ' days';
        }

        return null;
    }
}
