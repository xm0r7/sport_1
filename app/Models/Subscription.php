<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'member_id',
        'subscription_type_id',
        'start_date',
        'end_date',
        'final_price',
        'status',
        'notes',
        'coupon_id',
        'base_price',
        'discount_amount',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'final_price' => 'decimal:2',
        'base_price' => 'decimal:2',
        'discount_amount' => 'decimal:2',
    ];

    public function getEffectiveStatusAttribute(): string
    {
        if ($this->status === 'active' && $this->end_date && $this->end_date->lt(Carbon::today())) {
            return 'expired';
        }

        return $this->status;
    }

    public function scopeCurrentlyActive(Builder $query): Builder
    {
        return $query->where('status', 'active')
            ->where('end_date', '>=', Carbon::today());
    }

    public function getTotalPaidAttribute(): float
    {
        return (float) ($this->relationLoaded('payments')
            ? $this->payments->sum('amount')
            : $this->payments()->sum('amount'));
    }

    public function getRemainingAttribute(): float
    {
        return (float) $this->final_price - $this->total_paid + $this->approved_refunds_total;
    }

    public function getApprovedRefundsTotalAttribute(): float
    {
        return (float) ($this->relationLoaded('refunds')
            ? $this->refunds->where('status', 'approved')->sum('amount')
            : $this->refunds()->where('status', 'approved')->sum('amount'));
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function subscriptionType(): BelongsTo
    {
        return $this->belongsTo(SubscriptionType::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function coupon(): BelongsTo
    {
        return $this->belongsTo(DiscountCoupon::class, 'coupon_id');
    }

    public function refunds(): HasMany
    {
        return $this->hasMany(Refund::class);
    }
}
