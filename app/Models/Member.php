<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        'email',
        'phone',
        'date_of_birth',
        'gender',
        'address',
        'emergency_contact',
        'emergency_phone',
        'status',
        'archived_at',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'archived_at' => 'datetime',
    ];

    public function getFullNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(\App\Models\Subscription::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(\App\Models\Attendance::class);
    }

    public function trainingPrograms(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(TrainingProgram::class, 'program_member')->withTimestamps();
    }

    public function trainingSessions(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(TrainingSession::class, 'session_member')
            ->withPivot('attended')
            ->withTimestamps();
    }

    public function bodyMeasurements(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(BodyMeasurement::class);
    }

    public function trainingGoals(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(TrainingGoal::class);
    }

    public function documents(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(MemberDocument::class);
    }

    public function medicalConsents(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(MedicalConsent::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
