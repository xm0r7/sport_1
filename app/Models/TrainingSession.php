<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class TrainingSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'training_program_id',
        'coach_id',
        'date',
        'start_time',
        'end_time',
        'status',
        'recurrence_pattern',
        'parent_session_id',
        'notes',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function trainingProgram(): BelongsTo
    {
        return $this->belongsTo(TrainingProgram::class);
    }

    public function coach(): BelongsTo
    {
        return $this->belongsTo(Coach::class);
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(Member::class, 'session_member')
            ->withPivot('attended')
            ->withTimestamps();
    }

    public function parentSession(): BelongsTo
    {
        return $this->belongsTo(TrainingSession::class, 'parent_session_id');
    }

    public function childSessions(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(TrainingSession::class, 'parent_session_id');
    }
}
