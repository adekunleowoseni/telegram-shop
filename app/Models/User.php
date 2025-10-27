<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'address',
        'company_name',
        'is_active',
        'parent_id', // For manager relationships
        'is_trial',
        'trial_ends_at',
        'trial_used',
        // Shop settings fields
        'shop_name',
        'shop_description',
        'shop_address',
        'shop_phone',
        'shop_email',
        'shop_website',
        'business_hours',
        'minimum_order_amount',
        'free_shipping_threshold',
        'auto_accept_orders',
        'require_order_confirmation',
        'send_order_notifications',
        'tax_rate',
        'currency',
        // Business profile fields
        'business_name',
        'business_email',
        'business_phone',
        'business_address',
        'business_website',
        'business_description',
        'tax_id',
        'business_license',
        'contact_person',
        'contact_phone',
        'contact_email',
        // Bank account fields
        'bank_name',
        'bank_account_name',
        'bank_account_number',
        'bank_routing_number',
        'bank_swift_code',
        'bank_iban',
        'bank_branch_code',
        'bank_address',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'is_trial' => 'boolean',
            'trial_ends_at' => 'datetime',
            'trial_used' => 'boolean',
            // Shop settings casts
            'auto_accept_orders' => 'boolean',
            'require_order_confirmation' => 'boolean',
            'send_order_notifications' => 'boolean',
            'minimum_order_amount' => 'decimal:2',
            'free_shipping_threshold' => 'decimal:2',
            'tax_rate' => 'decimal:2',
        ];
    }

    /**
     * User roles
     */
    const ROLE_ADMIN = 'admin';
    const ROLE_VENDOR = 'vendor';
    const ROLE_MANAGER = 'manager';

    /**
     * Check if user is admin
     */
    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    /**
     * Check if user is vendor
     */
    public function isVendor(): bool
    {
        return $this->role === self::ROLE_VENDOR;
    }

    /**
     * Check if user is manager
     */
    public function isManager(): bool
    {
        return $this->role === self::ROLE_MANAGER;
    }

    /**
     * Get vendor subscription
     */
    public function vendorSubscription(): HasOne
    {
        return $this->hasOne(VendorSubscription::class);
    }

    /**
     * Get active subscription (alias for vendorSubscription)
     */
    public function activeSubscription(): HasOne
    {
        return $this->hasOne(VendorSubscription::class);
    }

    /**
     * Get products for vendor
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Get orders for vendor
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Get orders as customer
     */
    public function customerOrders(): HasMany
    {
        return $this->hasMany(Order::class, 'customer_id');
    }

    /**
     * Get telegram bot for vendor
     */
    public function telegramBot(): HasOne
    {
        return $this->hasOne(TelegramBot::class, 'user_id');
    }

    public function vendorPaymentGateways()
    {
        return $this->hasMany(VendorPaymentGateway::class, 'vendor_id');
    }

    /**
     * Get managers (for admin)
     */
    public function managers(): HasMany
    {
        return $this->hasMany(User::class, 'parent_id');
    }

    /**
     * Get parent user (for managers)
     */
    public function parent(): HasOne
    {
        return $this->hasOne(User::class, 'id', 'parent_id');
    }

    /**
     * Check if user is on trial
     */
    public function isOnTrial(): bool
    {
        return $this->is_trial && $this->trial_ends_at && $this->trial_ends_at->isFuture();
    }

    /**
     * Check if user has used trial
     */
    public function hasUsedTrial(): bool
    {
        return $this->trial_used;
    }

    /**
     * Check if user can start trial
     */
    public function canStartTrial(): bool
    {
        return !$this->hasUsedTrial() && !$this->isOnTrial();
    }

    /**
     * Start trial for user
     */
    public function startTrial(int $days = 7): void
    {
        $this->update([
            'is_trial' => true,
            'trial_ends_at' => now()->addDays($days),
            'trial_used' => true,
        ]);
    }

    /**
     * End trial for user
     */
    public function endTrial(): void
    {
        $this->update([
            'is_trial' => false,
            'trial_ends_at' => null,
        ]);
    }

    /**
     * Get trial days remaining
     */
    public function getTrialDaysRemaining(): int
    {
        if (!$this->isOnTrial()) {
            return 0;
        }

        return max(0, now()->diffInDays($this->trial_ends_at, false));
    }

    /**
     * Check if user has active subscription (including trial)
     */
    public function hasActiveSubscription(): bool
    {
        return $this->isOnTrial() || $this->vendorSubscription?->isActive();
    }

    public function hasSubscriptionFeature($feature)
    {
        // If user is on trial, they have access to all features
        if ($this->isOnTrial()) {
            return true;
        }

        // If user has no active subscription, they have no features
        if (!$this->hasActiveSubscription()) {
            return false;
        }

        // Check if vendorSubscription exists
        if (!$this->vendorSubscription) {
            return false;
        }

        $subscription = $this->vendorSubscription;
        $package = $subscription->subscriptionPackage;

        // Check if package exists
        if (!$package) {
            return false;
        }

        // Check if the feature is enabled in the subscription package
        switch ($feature) {
            case 'telegram_bot':
                return $package->telegram_bot ?? false;
            case 'digital_products':
                return $package->digital_products ?? false;
            case 'analytics':
                return $package->analytics ?? false;
            case 'custom_payment_gateway':
                return $package->custom_payment_gateway ?? false;
            case 'products':
                // Check if user hasn't exceeded max_products limit
                $currentProducts = $this->products()->count();
                return $currentProducts < ($package->max_products ?? 0);
            case 'orders':
                // Check if user hasn't exceeded max_orders limit
                $currentOrders = $this->orders()->count();
                return $currentOrders < ($package->max_orders ?? 0);
            case 'staff':
                // Check if user hasn't exceeded max_staff limit
                $currentStaff = 0; // You might need to implement staff counting
                return $currentStaff < ($package->max_staff ?? 0);
            default:
                return false;
        }
    }

    public function getSubscriptionFeatureLimit($feature)
    {
        // If user is on trial, give them generous limits
        if ($this->isOnTrial()) {
            switch ($feature) {
                case 'products':
                    return 100; // Generous limit for trial
                case 'orders':
                    return 1000; // Generous limit for trial
                case 'staff':
                    return 5; // Reasonable limit for trial
                default:
                    return 0;
            }
        }

        if (!$this->hasActiveSubscription()) {
            return 0;
        }

        // Check if vendorSubscription exists
        if (!$this->vendorSubscription) {
            return 0;
        }

        $package = $this->vendorSubscription->subscriptionPackage;

        // Check if package exists
        if (!$package) {
            return 0;
        }

        switch ($feature) {
            case 'products':
                return $package->max_products ?? 0;
            case 'orders':
                return $package->max_orders ?? 0;
            case 'staff':
                return $package->max_staff ?? 0;
            default:
                return 0;
        }
    }

    public function getSubscriptionFeatureUsage($feature)
    {
        switch ($feature) {
            case 'products':
                return $this->products()->count();
            case 'orders':
                return $this->orders()->count();
            case 'staff':
                return 0; // You might need to implement staff counting
            default:
                return 0;
        }
    }

    /**
     * Get all sessions for the user.
     */
    public function sessions()
    {
        return DB::table('sessions')->where('user_id', $this->id);
    }

    /**
     * Get the last activity timestamp for the user.
     */
    public function lastActivity()
    {
        return DB::table('sessions')
            ->where('user_id', $this->id)
            ->orderByDesc('last_activity')
            ->value('last_activity');
    }

    /**
     * Get recent session history for the user.
     */
    public function sessionHistory($limit = 10)
    {
        return DB::table('sessions')
            ->where('user_id', $this->id)
            ->orderByDesc('last_activity')
            ->limit($limit)
            ->get();
    }
}
