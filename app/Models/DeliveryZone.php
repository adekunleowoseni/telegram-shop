<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DeliveryZone extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'description',
        'countries',
        'states',
        'cities',
        'postal_codes',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'countries' => 'array',
        'states' => 'array',
        'cities' => 'array',
        'postal_codes' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Get the vendor that owns the delivery zone
     */
    public function vendor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the delivery zone prices for this zone
     */
    public function prices(): HasMany
    {
        return $this->hasMany(DeliveryZonePrice::class);
    }

    /**
     * Get active delivery zone prices for this zone
     */
    public function activePrices(): HasMany
    {
        return $this->hasMany(DeliveryZonePrice::class)->where('is_active', true);
    }

    /**
     * Check if a location matches this delivery zone
     */
    public function matchesLocation($country = null, $state = null, $city = null, $postalCode = null): bool
    {
        // Check countries
        if ($country && $this->countries && !in_array($country, $this->countries)) {
            return false;
        }

        // Check states
        if ($state && $this->states && !in_array($state, $this->states)) {
            return false;
        }

        // Check cities
        if ($city && $this->cities && !in_array($city, $this->cities)) {
            return false;
        }

        // Check postal codes
        if ($postalCode && $this->postal_codes) {
            $matches = false;
            foreach ($this->postal_codes as $pattern) {
                if (preg_match('/' . str_replace('*', '.*', $pattern) . '/i', $postalCode)) {
                    $matches = true;
                    break;
                }
            }
            if (!$matches) {
                return false;
            }
        }

        return true;
    }

    /**
     * Get delivery price for a specific product
     */
    public function getDeliveryPrice($productId)
    {
        return $this->prices()
            ->where('product_id', $productId)
            ->where('is_active', true)
            ->first();
    }
}
