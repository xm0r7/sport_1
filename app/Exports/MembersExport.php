<?php

namespace App\Exports;

use App\Models\Member;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class MembersExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Member::select(
            'id',
            'first_name',
            'last_name',
            'email',
            'phone',
            'gender',
            'date_of_birth',
            'emergency_contact',
            'emergency_phone',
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
            'الجنس',
            'تاريخ الميلاد',
            'جهة اتصال الطوارئ',
            'هاتف الطوارئ',
            'الحالة',
            'تاريخ الإنشاء',
        ];
    }
}
