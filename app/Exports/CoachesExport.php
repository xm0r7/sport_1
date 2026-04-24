<?php

namespace App\Exports;

use App\Models\Coach;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class CoachesExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Coach::select(
            'id',
            'first_name',
            'last_name',
            'email',
            'phone',
            'specialty',
            'status',
            'created_at'
        )->get();
    }

    public function headings(): array
    {
        return [
            '#',
            'الاسم الأول',
            'الاسم الأخير',
            'الإيميل',
            'الهاتف',
            'الاختصاص',
            'الحالة',
            'تاريخ الإنشاء',
        ];
    }
}
