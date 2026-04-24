<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SubscriptionType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'duration_days',
        'price',
        'status',
        'description',
        'package_type',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'duration_days' => 'integer'
    ];

    /**
     * Scope to get only active subscription types
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    /**
     * Get formatted price with currency symbol
     */
    public function getFormattedPriceAttribute()
    {
        $currencySymbol = \App\Models\Setting::get('currency_symbol', '$');
        return $currencySymbol . number_format($this->price, 2);
    }

    /**
     * Get human readable duration
     */
    public function getFormattedDurationAttribute()
    {
        if ($this->duration_days == 1) {
            return '1 يوم';
        } elseif ($this->duration_days == 7) {
            return 'أسبوع';
        } elseif ($this->duration_days == 30) {
            return 'شهر';
        } elseif ($this->duration_days == 90) {
            return '3 أشهر';
        } elseif ($this->duration_days == 180) {
            return '6 أشهر';
        } elseif ($this->duration_days == 365) {
            return 'سنة';
        } else {
            return $this->duration_days . ' يوم';
        }
    }
}