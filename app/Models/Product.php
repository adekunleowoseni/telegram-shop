<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'compare_price',
        'inventory',
        'product_type',
        'images',
        'variants',
        'options',
        'is_active',
        'is_featured',
        'sku',
        'weight',
        'digital_file',
        'delivery_zones',
    ];

    protected $casts = [
        'images' => 'array',
        'variants' => 'array',
        'options' => 'array',
        'delivery_zones' => 'array',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
    ];

    /**
     * Get the vendor user
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the category
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Scope for active products
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for featured products
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Check if product is in stock
     */
    public function isInStock(): bool
    {
        return $this->inventory > 0;
    }

    /**
     * Get main image
     */
    public function getMainImage(): ?string
    {
        if (empty($this->images) || !is_array($this->images) || !isset($this->images[0])) {
            return null;
        }
        
        return \Storage::url($this->images[0]);
    }

    /**
     * Get all images with full URLs
     */
    public function getAllImages(): array
    {
        if (empty($this->images) || !is_array($this->images)) {
            return [];
        }
        
        return array_map(function($image) {
            return \Storage::url($image);
        }, $this->images);
    }

    /**
     * Get formatted price
     */
    public function getFormattedPrice(): string
    {
        return '$' . number_format($this->price, 2);
    }

    /**
     * Get delivery zone prices for this product
     */
    public function deliveryZonePrices(): HasMany
    {
        return $this->hasMany(DeliveryZonePrice::class);
    }

    /**
     * Get active delivery zone prices for this product
     */
    public function activeDeliveryZonePrices(): HasMany
    {
        return $this->hasMany(DeliveryZonePrice::class)->where('is_active', true);
    }

    /**
     * Get delivery price for a specific zone
     */
    public function getDeliveryPrice($zoneId)
    {
        return $this->deliveryZonePrices()
            ->where('delivery_zone_id', $zoneId)
            ->where('is_active', true)
            ->first();
    }
}
