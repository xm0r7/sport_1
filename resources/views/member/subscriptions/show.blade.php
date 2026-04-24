<x-member-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">{{ __('ui.member_subscriptions.details_title') }}</h2>
                <p class="text-gray-600 mt-1">{{ $subscription->subscriptionType->name ?? __('ui.member_subscriptions.subscription_fallback') }}</p>
            </div>
            <a href="{{ route('member.subscriptions.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm font-medium transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                {{ __('ui.actions.back') }}
            </a>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Subscription Info -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-gradient-to-r from-cyan-600 to-blue-600 px-6 py-4">
                <h3 class="text-lg font-semibold text-white">{{ __('ui.member_subscriptions.information') }}</h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div>
                        <p class="text-xs text-gray-500 mb-1">{{ __('ui.member_subscriptions.subscription_type') }}</p>
                        <p class="text-sm font-semibold text-gray-900">{{ $subscription->subscriptionType->name ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 mb-1">{{ __('ui.common.status') }}</p>
                        @php $status = $subscription->effective_status; @endphp
                        <span class="px-2 py-1 text-xs rounded-full font-medium
                            @if($status === 'active') bg-green-100 text-green-800
                            @elseif($status === 'expired') bg-red-100 text-red-800
                            @elseif($status === 'frozen') bg-blue-100 text-blue-800
                            @else bg-gray-100 text-gray-800 @endif">
                            {{ __('ui.statuses.' . $status) }}
                        </span>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 mb-1">{{ __('ui.member_subscriptions.start_date') }}</p>
                        <p class="text-sm font-semibold text-gray-900">{{ $subscription->start_date->format('M d, Y') }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 mb-1">{{ __('ui.member_subscriptions.end_date') }}</p>
                        <p class="text-sm font-semibold text-gray-900">{{ $subscription->end_date->format('M d, Y') }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 mb-1">{{ __('ui.common.final_price') }}</p>
                        <p class="text-sm font-semibold text-gray-900">{{ number_format($subscription->final_price, 2) }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 mb-1">{{ __('ui.common.total_paid') }}</p>
                        <p class="text-sm font-semibold text-green-600">{{ number_format($subscription->total_paid, 2) }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 mb-1">{{ __('ui.common.remaining') }}</p>
                        <p class="text-sm font-semibold {{ $subscription->remaining > 0 ? 'text-red-600' : 'text-green-600' }}">{{ number_format($subscription->remaining, 2) }}</p>
                    </div>
                    @if($subscription->notes)
                    <div class="md:col-span-2">
                        <p class="text-xs text-gray-500 mb-1">{{ __('ui.member_subscriptions.notes') }}</p>
                        <p class="text-sm text-gray-700">{{ $subscription->notes }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Payment History -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-gradient-to-r from-green-600 to-emerald-600 px-6 py-4">
                <h3 class="text-lg font-semibold text-white">{{ __('ui.member_subscriptions.payment_history') }}</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('ui.member_subscriptions.amount') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('ui.member_subscriptions.method') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('ui.common.date') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('ui.member_subscriptions.notes') }}</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($subscription->payments as $payment)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $loop->iteration }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-green-600">{{ number_format($payment->amount, 2) }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ ucfirst($payment->payment_method) }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $payment->payment_date->format('M d, Y') }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $payment->notes ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-gray-500">{{ __('ui.member_subscriptions.no_payments') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-member-layout>
