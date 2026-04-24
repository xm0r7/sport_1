<x-member-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">{{ __('Payment Details') }}</h2>
                <p class="text-gray-600 mt-1">{{ __('Payment') }} #{{ $payment->id }}</p>
            </div>
            <a href="{{ route('member.payments.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm font-medium transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                {{ __('Back') }}
            </a>
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-gradient-to-r from-cyan-600 to-blue-600 px-6 py-4">
                <h3 class="text-lg font-semibold text-white">{{ __('Payment Information') }}</h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <p class="text-xs text-gray-500 mb-1">{{ __('Amount') }}</p>
                        <p class="text-lg font-bold text-green-600">{{ number_format($payment->amount, 2) }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 mb-1">{{ __('Payment Method') }}</p>
                        <p class="text-sm font-semibold text-gray-900">{{ __(ucfirst($payment->payment_method)) }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 mb-1">{{ __('Payment Date') }}</p>
                        <p class="text-sm font-semibold text-gray-900">{{ $payment->payment_date->format('M d, Y') }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 mb-1">{{ __('Subscription') }}</p>
                        <p class="text-sm font-semibold text-gray-900">{{ $payment->subscription->subscriptionType->name ?? '-' }}</p>
                    </div>
                    @if($payment->notes)
                    <div class="md:col-span-2">
                        <p class="text-xs text-gray-500 mb-1">{{ __('Notes') }}</p>
                        <p class="text-sm text-gray-700">{{ $payment->notes }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-member-layout>
