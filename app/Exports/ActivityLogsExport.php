<?php

namespace App\Exports;

use App\Models\ActivityLog;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ActivityLogsExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return ActivityLog::with('user')->latest()->get()->map(function ($log) {
            return [
                'id' => $log->id,
                'user' => $log->user?->name ?? '—',
                'action' => $log->action,
                'description' => $log->description,
                'created_at' => $log->created_at?->format('Y-m-d H:i:s'),
            ];
        });
    }

    public function headings(): array
    {
        return [
            '#',
            'المستخدم',
            'الإجراء',
            'الوصف',
            'التاريخ والوقت',
        ];
    }
}
