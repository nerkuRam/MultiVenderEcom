<?php

namespace App\Models\Customer;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Customer extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        'phone',
        'date_of_birth',
        'avatar',
        'is_active',
        'email_verified_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'date_of_birth' => 'date',
        'email_verified_at' => 'datetime',
    ];

    /**
     * Get the user that owns the customer
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get all addresses for the customer
     */
    public function addresses(): HasMany
    {
        return $this->hasMany(CustomerAddress::class);
    }

    /**
     * Get default address for the customer
     */
    public function defaultAddress(): HasOne
    {
        return $this->hasOne(CustomerAddress::class)->where('is_default', true);
    }

    /**
     * Get the wallet for the customer
     */
    public function wallet(): HasOne
    {
        return $this->hasOne(Wallet::class, 'user_id', 'user_id');
    }

    /**
     * Get the loyalty program for the customer
     */
    public function loyaltyProgram(): HasOne
    {
        return $this->hasOne(LoyaltyProgram::class, 'user_id', 'user_id');
    }

    /**
     * Get all orders for the customer
     */
    public function orders(): HasMany
    {
        return $this->hasMany(\App\Models\Order\Order::class);
    }

    /**
     * Get all reviews written by the customer
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(\App\Models\Product\Review::class, 'customer_id');
    }

    /**
     * Get wishlist items
     */
    public function wishlistItems(): HasMany
    {
        return $this->hasMany(WishlistItem::class);
    }

    /**
     * Get full name attribute
     */
    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }
}
