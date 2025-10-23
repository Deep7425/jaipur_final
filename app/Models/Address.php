<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Address extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'type',
        'full_name',
        'phone',
        'email',
        'address_line1',
        'address_line2',
        'city',
        'state',
        'pincode',
        'country',
        'is_default',
        'is_active',
    ];

    protected $casts = [
        'is_default' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * Get the customer that owns the address.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Get the full address as a single string
     */
    public function getFullAddressAttribute()
    {
        $address = $this->address_line1;
        if ($this->address_line2) {
            $address .= ', ' . $this->address_line2;
        }
        $address .= ', ' . $this->city . ', ' . $this->state . ' - ' . $this->pincode;
        if ($this->country && $this->country !== 'India') {
            $address .= ', ' . $this->country;
        }
        return $address;
    }

    /**
     * Scope to get addresses by type
     */
    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope to get default addresses
     */
    public function scopeDefault($query)
    {
        return $query->where('is_default', true);
    }

    /**
     * Scope to get active addresses
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to get shipping addresses
     */
    public function scopeShipping($query)
    {
        return $query->where('type', 'shipping');
    }

    /**
     * Scope to get billing addresses
     */
    public function scopeBilling($query)
    {
        return $query->where('type', 'billing');
    }

    /**
     * Set as default address and unset others of the same type
     */
    public function setAsDefault()
    {
        // Unset other default addresses for this customer and type
        static::where('customer_id', $this->customer_id)
            ->where('type', $this->type)
            ->where('id', '!=', $this->id)
            ->update(['is_default' => false]);

        // Set this as default
        $this->update(['is_default' => true]);
    }

    /**
     * Soft delete by setting is_active to false
     */
    public function softDelete()
    {
        $this->update(['is_active' => false]);
    }

    /**
     * Restore soft deleted address
     */
    public function restore()
    {
        $this->update(['is_active' => true]);
    }

    /**
     * Get formatted address for display
     */
    public function getFormattedAddressAttribute()
    {
        $lines = [
            $this->full_name,
            $this->address_line1,
        ];

        if ($this->address_line2) {
            $lines[] = $this->address_line2;
        }

        $lines[] = $this->city . ', ' . $this->state . ' - ' . $this->pincode;

        if ($this->country && $this->country !== 'India') {
            $lines[] = $this->country;
        }

        $lines[] = 'Phone: ' . $this->phone;
        $lines[] = 'Email: ' . $this->email;

        return implode('<br>', $lines);
    }
}
