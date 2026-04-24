<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <title>{{ __('Subscription Contract') }} - {{ $subscription->member?->full_name }}</title>
    <style>
        @media print { .no-print { display: none !important; } body { margin: 0; } }
        body { font-family: 'Cairo', 'Segoe UI', Tahoma, sans-serif; direction: rtl; color: #333; max-width: 800px; margin: 0 auto; padding: 30px; line-height: 1.8; }
        .header { text-align: center; border-bottom: 3px double #7c3aed; padding-bottom: 20px; margin-bottom: 30px; }
        .header h1 { color: #7c3aed; font-size: 24px; margin: 0; }
        .header p { color: #666; margin: 5px 0; }
        .section { margin-bottom: 25px; }
        .section h3 { background: #f3f4f6; padding: 8px 15px; border-right: 4px solid #7c3aed; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; }
        table td { padding: 8px 12px; border-bottom: 1px solid #eee; }
        table td:first-child { font-weight: bold; width: 40%; color: #555; }
        .signatures { display: flex; justify-content: space-between; margin-top: 60px; }
        .sig-block { text-align: center; width: 40%; }
        .sig-line { border-top: 1px solid #333; margin-top: 50px; padding-top: 5px; }
        .print-btn { position: fixed; top: 20px; left: 20px; background: #7c3aed; color: white; border: none; padding: 10px 25px; border-radius: 8px; cursor: pointer; font-size: 14px; }
        .print-btn:hover { background: #6d28d9; }
    </style>
</head>
<body>
    <button onclick="window.print()" class="print-btn no-print">🖨️ {{ __('Print Contract') }}</button>

    <div class="header">
        <h1>{{ $settings?->club_name ?? 'النادي الرياضي' }}</h1>
        <p>{{ $settings?->address ?? '' }}</p>
        <p>{{ $settings?->phone ?? '' }}</p>
        <h2 style="margin-top:15px; color:#333;">{{ __('Subscription Contract') }}</h2>
        <p style="color:#999;">{{ __('Subscription #') }}{{ $subscription->id }}</p>
    </div>

    <div class="section">
        <h3>{{ __('Member Data') }}</h3>
        <table>
            <tr><td>{{ __('Full Name') }}</td><td>{{ $subscription->member?->full_name ?? '—' }}</td></tr>
            <tr><td>{{ __('Phone Number') }}</td><td>{{ $subscription->member?->phone ?? '—' }}</td></tr>
            <tr><td>{{ __('Email') }}</td><td>{{ $subscription->member?->user?->email ?? '—' }}</td></tr>
            <tr><td>{{ __('Date of Birth') }}</td><td>{{ $subscription->member?->date_of_birth?->format('Y-m-d') ?? '—' }}</td></tr>
        </table>
    </div>

    <div class="section">
        <h3>{{ __('Subscription Details') }}</h3>
        <table>
            <tr><td>{{ __('Subscription Type') }}</td><td>{{ $subscription->subscriptionType?->name ?? '—' }}</td></tr>
            <tr><td>{{ __('Start Date') }}</td><td>{{ $subscription->start_date?->format('Y-m-d') ?? '—' }}</td></tr>
            <tr><td>{{ __('End Date') }}</td><td>{{ $subscription->end_date?->format('Y-m-d') ?? '—' }}</td></tr>
            <tr><td>{{ __('Original Price') }}</td><td>{{ number_format($subscription->subscriptionType?->price ?? 0, 2) }}</td></tr>
            @if($subscription->discount_amount > 0)
            <tr><td>{{ __('Discount') }}</td><td>{{ number_format($subscription->discount_amount, 2) }}</td></tr>
            @endif
            <tr><td>{{ __('Amount Due') }}</td><td style="font-weight:bold; color:#7c3aed;">{{ number_format($subscription->amount, 2) }}</td></tr>
        </table>
    </div>

    <div class="section">
        <h3>{{ __('Terms and Conditions') }}</h3>
        <ol style="padding-right: 20px; font-size: 14px; color: #555;">
            <li>{{ __('contract_term_1') }}</li>
            <li>{{ __('contract_term_2') }}</li>
            <li>{{ __('contract_term_3') }}</li>
            <li>{{ __('contract_term_4') }}</li>
            <li>{{ __('contract_term_5') }}</li>
            <li>{{ __('contract_term_6') }}</li>
            <li>{{ __('contract_term_7') }}</li>
        </ol>
    </div>

    <div class="signatures">
        <div class="sig-block">
            <div class="sig-line">{{ __('Member Signature') }}</div>
            <p>{{ $subscription->member?->full_name ?? '' }}</p>
        </div>
        <div class="sig-block">
            <div class="sig-line">{{ __('Management Signature') }}</div>
            <p>{{ $settings?->club_name ?? __('Club Management') }}</p>
        </div>
    </div>

    <p style="text-align: center; color: #999; margin-top: 40px; font-size: 12px;">
        {{ __('This contract was generated on') }} {{ now()->format('Y-m-d') }}
    </p>
</body>
</html>
