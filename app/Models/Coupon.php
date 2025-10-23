<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Coupon extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'coupons';

    protected $fillable = [
        'code',
        'name',
        'description',
        'type',
        'value',
        'min_amount',
        'max_uses',
        'used_count',
        'starts_at',
        'expires_at',
        'is_active',
    ];

    protected $casts = [
        'starts_at' => 'date',
        'expires_at' => 'date',
        'is_active' => 'boolean',
    ];

    /**
     * Check if coupon is valid for use.
     */
    public function isValid()
    {
        $today = Carbon::today();

        return $this->is_active &&
            ($this->starts_at === null || $this->starts_at <= $today) &&
            ($this->expires_at === null || $this->expires_at >= $today) &&
            ($this->max_uses === null || $this->used_count < $this->max_uses);
    }

    /**
     * Apply the coupon to a given total.
     */
    public function applyDiscount($total)
    {
        if (! $this->isValid()) {
            return $total; // No discount if invalid
        }

        if ($this->type === 'fixed') {
            return max($total - $this->value, 0);
        }

        if ($this->type === 'percentage') {
            return max($total - ($total * ($this->value / 100)), 0);
        }

        return $total;
    }

    /**
     * Increment the used count when coupon is applied successfully.
     */
    public function incrementUsage()
    {
        $this->increment('used_count');
    }
}
