<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrainingGoal extends Model
{
    protected $fillable = [
        'member_id', 'coach_id', 'type', 'title',
        'target_value', 'current_value', 'unit',
        'target_date', 'status', 'notes',
    ];

    protected $casts = [
        'target_date' => 'date',
        'target_value' => 'decimal:2',
        'current_value' => 'decimal:2',
    ];

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function coach(): BelongsTo
    {
        return $this->belongsTo(Coach::class);
    }

    public function getProgressPercentageAttribute(): float
    {
        if (!$this->target_value || $this->target_value == 0) {
            return 0;
        }

        return min(100, round(($this->current_value / $this->target_value) * 100, 1));
    }
}
