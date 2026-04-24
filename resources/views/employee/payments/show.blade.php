<x-employee-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">{{ __('Payment Details') }}</h2>
                <p class="text-gray-600 mt-1">{{ __('Payment') }} #{{ $payment->id }}</p>
            </div>
            <a href="{{ route('employee.payments.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors duration-200">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                {{ __('Back to List') }}
            </a>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto space-y-6">
        @if ($financialSummary)
        <!-- Financial Summary -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                {{ __('Subscription Financial Summary') }}
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-blue-50 rounded-lg p-4">
                    <span class="text-sm font-medium text-gray-600">{{ __('Final Price') }}</span>
                    <p class="mt-1 text-lg font-bold text-blue-700">{{ number_format($financialSummary['final_price'], 2) }}</p>
                </div>
                <div class="bg-green-50 rounded-lg p-4">
                    <span class="text-sm font-medium text-gray-600">{{ __('Total Paid') }}</span>
                    <p class="mt-1 text-lg font-bold text-green-700">{{ number_format($financialSummary['total_paid'], 2) }}</p>
                </div>
                <div class="bg-red-50 rounded-lg p-4">
                    <span class="text-sm font-medium text-gray-600">{{ __('Remaining') }}</span>
                    <p class="mt-1 text-lg font-bold {{ $financialSummary['remaining'] > 0 ? 'text-red-700' : 'text-green-700' }}">{{ number_format($financialSummary['remaining'], 2) }}</p>
                </div>
            </div>
        </div>
        @endif

        <!-- Payment Details -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-6 flex items-center">
                <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
                {{ __('Payment Information') }}
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <span class="text-sm font-medium text-gray-500">{{ __('Member') }}</span>
                    <p class="mt-1 text-gray-900">{{ $payment->subscription?->member?->full_name ?? '—' }}</p>
                </div>
                <div>
                    <span class="text-sm font-medium text-gray-500">{{ __('Subscription') }}</span>
                    <p class="mt-1 text-gray-900">{{ $payment->subscription?->subscriptionType?->name ?? '—' }}</p>
                </div>
                <div>
                    <span class="text-sm font-medium text-gray-500">{{ __('Amount') }}</span>
                    <p class="mt-1 text-lg font-bold text-gray-900">{{ number_format((float)$payment->amount, 2) }}</p>
                </div>
                <div>
                    <span class="text-sm font-medium text-gray-500">{{ __('Payment Date') }}</span>
                    <p class="mt-1 text-gray-900">{{ optional($payment->payment_date)->format('Y-m-d') }}</p>
                </div>
                <div>
                    <span class="text-sm font-medium text-gray-500">{{ __('Payment Method') }}</span>
                    <p class="mt-1">
                        @switch($payment->payment_method)
                            @case('cash') <x-badge variant="success">{{ __('Cash') }}</x-badge> @break
                            @case('card') <x-badge variant="info">{{ __('Card') }}</x-badge> @break
                            @case('transfer') <x-badge variant="warning">{{ __('Transfer') }}</x-badge> @break
                        @endswitch
                    </p>
                </div>
                <div>
                    <span class="text-sm font-medium text-gray-500">{{ __('Receipt Number') }}</span>
                    <p class="mt-1 text-gray-900">{{ $payment->receipt_number ?? '—' }}</p>
                </div>
                <div>
                    <span class="text-sm font-medium text-gray-500">{{ __('Created At') }}</span>
                    <p class="mt-1 text-gray-900">{{ $payment->created_at?->format('Y-m-d H:i') }}</p>
                </div>
            </div>

            <div class="mt-6 border-t border-gray-200 pt-4">
                <h3 class="text-sm font-medium text-gray-500 mb-2">{{ __('Notes') }}</h3>
                <p class="text-gray-900 whitespace-pre-line">{{ $payment->notes ?: __('No notes') }}</p>
            </div>
        </div>
    </div>
</x-employee-layout>
