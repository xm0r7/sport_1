<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DiscountCoupon extends Model
{
    protected $fillable = [
        'code',
        'type',
        'value',
        'start_date',
        'end_date',
        'max_uses',
        'used_count',
        'status',
        'description',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
        'value'      => 'decimal:2',
    ];

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeValid($query)
    {
        $today = Carbon::today();
        return $query->active()
            ->where('start_date', '<=', $today)
            ->where('end_date', '>=', $today)
            ->where(function ($q) {
                $q->whereNull('max_uses')
                  ->orWhereColumn('used_count', '<', 'max_uses');
            });
    }

    public function isValid(): bool
    {
        $today = Carbon::today();
        return $this->status === 'active'
            && $this->start_date->lte($today)
            && $this->end_date->gte($today)
            && ($this->max_uses === null || $this->used_count < $this->max_uses);
    }

    public function calculateDiscount(float $basePrice): float
    {
        if ($this->type === 'percentage') {
            return round($basePrice * ($this->value / 100), 2);
        }

        return min($this->value, $basePrice);
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class, 'coupon_id');
    }
}
