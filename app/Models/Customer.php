<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;

class Customer extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The table associated with the model.
     */
    protected $table = 'customers';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'otp',
        'otp_expires_at',
        'is_verified',
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'password',
        'otp',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'otp_expires_at' => 'datetime',
        'is_verified' => 'boolean',
        'password' => 'hashed',
    ];

    /**
     * Generate a 6-digit OTP
     */
    public function generateOtp(): string
    {
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $this->update([
            'otp' => $otp,
            'otp_expires_at' => now()->addMinutes(10),
        ]);

        return $otp;
    }

    /**
     * Check if OTP is valid and not expired
     */
    public function isOtpValid(string $otp): bool
    {
        return $this->otp === $otp &&
               $this->otp_expires_at &&
               $this->otp_expires_at->isFuture();
    }

    /**
     * Clear OTP after verification
     */
    public function clearOtp(): void
    {
        $this->update([
            'otp' => null,
            'otp_expires_at' => null,
        ]);
    }

    /**
     * Mark customer as verified
     */
    public function markAsVerified(): void
    {
        $this->update([
            'is_verified' => true,
        ]);
        $this->clearOtp();
    }

    /**
     * Get the orders for the customer.
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Get the shipping addresses for the customer.
     */
    public function shippingAddresses(): HasMany
    {
        return $this->hasMany(ShippingAddress::class);
    }

    /**
     * Get the default shipping address for the customer (from shipping_addresses table).
     */
    public function defaultShippingAddressFromShippingTable()
    {
        return $this->shippingAddresses()->where('is_default', true)->first();
    }

    /**
     * Get recent orders for the customer
     */
    public function recentOrders($limit = 5)
    {
        return $this->orders()->recent($limit)->get();
    }

    /**
     * Get the addresses for the customer.
     */
    public function addresses()
    {
        return $this->hasMany(Address::class);
    }

    /**
     * Get the shipping addresses for the customer (from addresses table).
     */
    public function customerShippingAddresses()
    {
        return $this->addresses()->shipping()->active();
    }

    /**
     * Get the billing addresses for the customer.
     */
    public function billingAddresses()
    {
        return $this->addresses()->billing()->active();
    }

    /**
     * Get the default shipping address for the customer.
     */
    public function defaultShippingAddress()
    {
        return $this->addresses()->shipping()->default()->active()->first();
    }

    /**
     * Get the default billing address for the customer.
     */
    public function defaultBillingAddress()
    {
        return $this->addresses()->billing()->default()->active()->first();
    }

    /**
     * Get all active addresses for the customer
     */
    public function activeAddresses()
    {
        return $this->addresses()->active()->get();
    }
}
