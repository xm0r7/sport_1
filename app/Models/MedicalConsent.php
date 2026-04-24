<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MedicalConsent extends Model
{
    protected $fillable = [
        'member_id', 'recorded_by',
        'has_medical_conditions', 'medical_conditions_details',
        'has_allergies', 'allergies_details',
        'has_injuries', 'injuries_details',
        'taking_medications', 'medications_details',
        'emergency_contact_name', 'emergency_contact_phone',
        'consent_given', 'consent_date', 'notes',
    ];

    protected $casts = [
        'has_medical_conditions' => 'boolean',
        'has_allergies' => 'boolean',
        'has_injuries' => 'boolean',
        'taking_medications' => 'boolean',
        'consent_given' => 'boolean',
        'consent_date' => 'date',
    ];

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
