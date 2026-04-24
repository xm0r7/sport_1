<?php

namespace App\Exports;

use App\Models\Payment;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PaymentsExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Payment::with(['subscription.member', 'subscription.subscriptionType'])->get()->map(function ($payment) {
            return [
                'id' => $payment->id,
                'receipt_number' => $payment->receipt_number,
                'member' => $payment->subscription?->member ? $payment->subscription->member->first_name . ' ' . $payment->subscription->member->last_name : '—',
                'subscription_type' => $payment->subscription?->subscriptionType?->name ?? '—',
                'amount' => $payment->amount,
                'payment_date' => $payment->payment_date?->format('Y-m-d'),
                'payment_method' => $payment->payment_method,
                'created_at' => $payment->created_at?->format('Y-m-d'),
            ];
        });
    }

    public function headings(): array
    {
        return [
            '#',
            'رقم الإيصال',
            'العضو',
            'نوع الاشتراك',
            'المبلغ',
            'تاريخ الدفع',
            'طريقة الدفع',
            'تاريخ الإنشاء',
        ];
    }
}
