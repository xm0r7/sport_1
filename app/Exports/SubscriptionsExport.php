<?php

namespace App\Exports;

use App\Models\Subscription;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SubscriptionsExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Subscription::with(['member', 'subscriptionType'])->get()->map(function ($sub) {
            return [
                'id' => $sub->id,
                'member' => $sub->member ? $sub->member->first_name . ' ' . $sub->member->last_name : '—',
                'type' => $sub->subscriptionType?->name ?? '—',
                'start_date' => $sub->start_date?->format('Y-m-d'),
                'end_date' => $sub->end_date?->format('Y-m-d'),
                'final_price' => $sub->final_price,
                'status' => $sub->status,
                'created_at' => $sub->created_at?->format('Y-m-d'),
            ];
        });
    }

    public function headings(): array
    {
        return [
            '#',
            'العضو',
            'نوع الاشتراك',
            'تاريخ البداية',
            'تاريخ النهاية',
            'السعر النهائي',
            'الحالة',
            'تاريخ الإنشاء',
        ];
    }
}
