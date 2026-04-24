<?php

namespace App\Exports;

use App\Models\Attendance;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AttendanceExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Attendance::with('member')->get()->map(function ($att) {
            return [
                'id' => $att->id,
                'member' => $att->member ? $att->member->first_name . ' ' . $att->member->last_name : '—',
                'date' => $att->date?->format('Y-m-d'),
                'check_in' => $att->check_in?->format('H:i:s'),
                'check_out' => $att->check_out?->format('H:i:s') ?? '—',
                'notes' => $att->notes ?? '—',
            ];
        });
    }

    public function headings(): array
    {
        return [
            '#',
            'العضو',
            'التاريخ',
            'وقت الدخول',
            'وقت الخروج',
            'ملاحظات',
        ];
    }
}
