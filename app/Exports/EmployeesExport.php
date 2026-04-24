<?php

namespace App\Exports;

use App\Models\Employee;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class EmployeesExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Employee::select(
            'id',
            'first_name',
            'last_name',
            'email',
            'phone',
            'position',
            'salary',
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
            'المنصب',
            'الراتب',
            'الحالة',
            'تاريخ الإنشاء',
        ];
    }
}
