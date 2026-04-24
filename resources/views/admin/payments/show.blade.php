<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Payment Details') }} #{{ $payment->id }}</h2>
            <div class="flex gap-2">
                <a href="{{ route('admin.payments.edit', $payment) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">{{ __('Edit') }}</a>
                <a href="{{ route('admin.payments.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">{{ __('Back') }}</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if ($financialSummary)
            <div class="bg-white shadow-xl sm:rounded-lg p-6">
                <h3 class="font-semibold text-gray-700 mb-4">{{ __('Financial Summary for Subscription') }}</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                    <div class="bg-blue-50 rounded-lg p-4">
                        <dt class="font-semibold text-gray-600">{{ __('Final Price') }}</dt>
                        <dd class="mt-1 text-lg font-bold text-blue-700">{{ number_format($financialSummary['final_price'], 2) }}</dd>
                    </div>
                    <div class="bg-green-50 rounded-lg p-4">
                        <dt class="font-semibold text-gray-600">{{ __('Total Paid') }}</dt>
                        <dd class="mt-1 text-lg font-bold text-green-700">{{ number_format($financialSummary['total_paid'], 2) }}</dd>
                    </div>
                    <div class="bg-red-50 rounded-lg p-4">
                        <dt class="font-semibold text-gray-600">{{ __('Remaining') }}</dt>
                        <dd class="mt-1 text-lg font-bold {{ $financialSummary['remaining'] > 0 ? 'text-red-700' : 'text-green-700' }}">{{ number_format($financialSummary['remaining'], 2) }}</dd>
                    </div>
                </div>
            </div>
            @endif

            <div class="bg-white shadow-xl sm:rounded-lg p-6">
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
                    <div>
                        <dt class="font-semibold text-gray-700">{{ __('Member') }}</dt>
                        <dd class="mt-1 text-gray-900">{{ $payment->subscription?->member?->full_name ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-gray-700">{{ __('Subscription') }}</dt>
                        <dd class="mt-1 text-gray-900">{{ $payment->subscription?->subscriptionType?->name ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-gray-700">{{ __('Amount') }}</dt>
                        <dd class="mt-1 text-gray-900">{{ number_format((float)$payment->amount, 2) }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-gray-700">{{ __('Payment Date') }}</dt>
                        <dd class="mt-1 text-gray-900">{{ optional($payment->payment_date)->format('Y-m-d') }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-gray-700">{{ __('Payment Method') }}</dt>
                        <dd class="mt-1 text-gray-900">
                            @switch($payment->payment_method)
                                @case('cash') {{ __('Cash') }} @break
                                @case('card') {{ __('Card') }} @break
                                @case('transfer') {{ __('Transfer') }} @break
                            @endswitch
                        </dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-gray-700">{{ __('Receipt Number') }}</dt>
                        <dd class="mt-1 text-gray-900">{{ $payment->receipt_number ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-gray-700">{{ __('Registration Date') }}</dt>
                        <dd class="mt-1 text-gray-900">{{ $payment->created_at?->format('Y-m-d H:i') }}</dd>
                    </div>
                </dl>

                <div class="mt-6 border-t border-gray-200 pt-4">
                    <h3 class="font-semibold text-gray-700 mb-2">{{ __('Notes') }}</h3>
                    <p class="text-gray-900 whitespace-pre-line">{{ $payment->notes ?: __('No notes') }}</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
