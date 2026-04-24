<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class MemberDocument extends Model
{
    protected $fillable = [
        'member_id', 'uploaded_by', 'document_type',
        'original_name', 'file_path', 'mime_type',
        'file_size', 'notes',
    ];

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function getFileSizeFormattedAttribute(): string
    {
        $bytes = $this->file_size ?? 0;
        if ($bytes >= 1048576) {
            return round($bytes / 1048576, 1) . ' MB';
        }
        return round($bytes / 1024, 1) . ' KB';
    }

    public function getTypeNameAttribute(): string
    {
        return match ($this->document_type) {
            'id_card' => 'هوية شخصية',
            'photo' => 'صورة شخصية',
            'medical_certificate' => 'شهادة طبية',
            'consent_form' => 'نموذج موافقة',
            'contract' => 'عقد اشتراك',
            default => 'أخرى',
        };
    }
}
