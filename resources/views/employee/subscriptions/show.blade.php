<x-employee-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">{{ __('Subscription Details') }}</h2>
                <p class="text-gray-600 mt-1">{{ __('Subscription') }} #{{ $subscription->id }}</p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('employee.subscriptions.edit', $subscription) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors duration-200">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    {{ __('Edit') }}
                </a>
                <a href="{{ route('employee.subscriptions.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors duration-200">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    {{ __('Back to List') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto space-y-6">
        <!-- Subscription Info -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-6 flex items-center">
                <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                {{ __('Subscription Information') }}
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <span class="text-sm font-medium text-gray-500">{{ __('Member') }}</span>
                    <p class="mt-1 text-gray-900">{{ $subscription->member?->full_name ?? '—' }}</p>
                </div>
                <div>
                    <span class="text-sm font-medium text-gray-500">{{ __('Email') }}</span>
                    <p class="mt-1 text-gray-900">{{ $subscription->member?->email ?? '—' }}</p>
                </div>
                <div>
                    <span class="text-sm font-medium text-gray-500">{{ __('Subscription Type') }}</span>
                    <p class="mt-1 text-gray-900">{{ $subscription->subscriptionType?->name ?? '—' }}</p>
                </div>
                <div>
                    <span class="text-sm font-medium text-gray-500">{{ __('Status') }}</span>
                    <p class="mt-1">
                        @if($subscription->effective_status === 'active')
                            <x-badge variant="success">{{ __('ui.statuses.active') }}</x-badge>
                        @elseif($subscription->effective_status === 'expired')
                            <x-badge variant="error">{{ __('ui.statuses.expired') }}</x-badge>
                        @else
                            <x-badge variant="warning">{{ __('ui.statuses.cancelled') }}</x-badge>
                        @endif
                    </p>
                </div>
                <div>
                    <span class="text-sm font-medium text-gray-500">{{ __('Start Date') }}</span>
                    <p class="mt-1 text-gray-900">{{ optional($subscription->start_date)->format('Y-m-d') }}</p>
                </div>
                <div>
                    <span class="text-sm font-medium text-gray-500">{{ __('End Date') }}</span>
                    <p class="mt-1 text-gray-900">{{ optional($subscription->end_date)->format('Y-m-d') }}</p>
                </div>
                <div>
                    <span class="text-sm font-medium text-gray-500">{{ __('Created At') }}</span>
                    <p class="mt-1 text-gray-900">{{ $subscription->created_at?->format('Y-m-d H:i') }}</p>
                </div>
            </div>
        </div>

        <!-- Financial Summary -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-6 flex items-center">
                <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                {{ __('Financial Summary') }}
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-blue-50 rounded-lg p-4">
                    <span class="text-sm font-medium text-gray-600">{{ __('Final Price') }}</span>
                    <p class="mt-1 text-lg font-bold text-blue-700">{{ number_format((float)$subscription->final_price, 2) }}</p>
                </div>
                <div class="bg-green-50 rounded-lg p-4">
                    <span class="text-sm font-medium text-gray-600">{{ __('Total Paid') }}</span>
                    <p class="mt-1 text-lg font-bold text-green-700">{{ number_format($subscription->total_paid, 2) }}</p>
                </div>
                <div class="bg-red-50 rounded-lg p-4">
                    <span class="text-sm font-medium text-gray-600">{{ __('Remaining') }}</span>
                    <p class="mt-1 text-lg font-bold {{ $subscription->remaining > 0 ? 'text-red-700' : 'text-green-700' }}">{{ number_format($subscription->remaining, 2) }}</p>
                </div>
            </div>
        </div>

        <!-- Notes -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('Notes') }}</h3>
            <p class="text-gray-900 whitespace-pre-line">{{ $subscription->notes ?: __('No notes') }}</p>
        </div>
    </div>
</x-employee-layout>
