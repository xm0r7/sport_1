<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BodyMeasurement extends Model
{
    protected $fillable = [
        'member_id', 'coach_id', 'weight', 'height',
        'muscle_mass', 'body_fat_percentage', 'measured_at', 'notes',
    ];

    protected $casts = [
        'measured_at' => 'date',
        'weight' => 'decimal:2',
        'height' => 'decimal:2',
        'muscle_mass' => 'decimal:2',
        'body_fat_percentage' => 'decimal:2',
    ];

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function coach(): BelongsTo
    {
        return $this->belongsTo(Coach::class);
    }
}
