<x-employee-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">{{ __('Record Payment') }}</h2>
                <p class="text-gray-600 mt-1">{{ __('Register a new payment') }}</p>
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
        @if ($errors->any())
            <x-alert type="error">
                <div class="font-medium">{{ __('Please correct the following errors:') }}</div>
                <ul class="mt-2 list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </x-alert>
        @endif

        <!-- Financial Summary -->
        <div id="financial-summary" class="bg-white rounded-xl shadow-lg border border-gray-100 p-6 hidden">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('Subscription Financial Summary') }}</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-blue-50 rounded-lg p-4">
                    <span class="text-sm font-medium text-gray-600">{{ __('Final Price') }}</span>
                    <p class="mt-1 text-lg font-bold text-blue-700" id="summary-final-price">—</p>
                </div>
                <div class="bg-green-50 rounded-lg p-4">
                    <span class="text-sm font-medium text-gray-600">{{ __('Total Paid') }}</span>
                    <p class="mt-1 text-lg font-bold text-green-700" id="summary-total-paid">—</p>
                </div>
                <div class="bg-red-50 rounded-lg p-4">
                    <span class="text-sm font-medium text-gray-600">{{ __('Remaining') }}</span>
                    <p class="mt-1 text-lg font-bold text-red-700" id="summary-remaining">—</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-8">
            <form action="{{ route('employee.payments.store') }}" method="POST" class="space-y-6">
                @csrf

                <div>
                    <x-input-label for="subscription_id" :value="__('Subscription') . ' *'" />
                    <select id="subscription_id" name="subscription_id" class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent" required>
                        <option value="">{{ __('Select Subscription') }}</option>
                        @foreach ($subscriptions as $subscription)
                            <option value="{{ $subscription->id }}"
                                data-final-price="{{ $subscription->final_price }}"
                                data-total-paid="{{ $subscription->total_paid_amount }}"
                                data-remaining="{{ $subscription->remaining_amount }}"
                                {{ old('subscription_id') == $subscription->id ? 'selected' : '' }}>
                                {{ $subscription->member?->full_name }} — {{ $subscription->subscriptionType?->name }}
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('subscription_id')" class="mt-2" />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <x-input-label for="amount" :value="__('Amount') . ' *'" />
                        <x-text-input id="amount" name="amount" type="number" step="0.01" min="0.01" :value="old('amount')" required />
                        <x-input-error :messages="$errors->get('amount')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="payment_date" :value="__('Payment Date') . ' *'" />
                        <x-text-input id="payment_date" name="payment_date" type="date" :value="old('payment_date', date('Y-m-d'))" required />
                        <x-input-error :messages="$errors->get('payment_date')" class="mt-2" />
                    </div>
                </div>

                <div>
                    <x-input-label for="payment_method" :value="__('Payment Method') . ' *'" />
                    <select id="payment_method" name="payment_method" class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent" required>
                        <option value="cash" {{ old('payment_method', 'cash') === 'cash' ? 'selected' : '' }}>{{ __('Cash') }}</option>
                        <option value="card" {{ old('payment_method') === 'card' ? 'selected' : '' }}>{{ __('Card') }}</option>
                        <option value="transfer" {{ old('payment_method') === 'transfer' ? 'selected' : '' }}>{{ __('Transfer') }}</option>
                    </select>
                    <x-input-error :messages="$errors->get('payment_method')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="notes" :value="__('Notes')" />
                    <textarea id="notes" name="notes" rows="3" class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent" placeholder="{{ __('Optional notes...') }}">{{ old('notes') }}</textarea>
                    <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                </div>

                <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200">
                    <a href="{{ route('employee.payments.index') }}" class="inline-flex items-center px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors duration-200">
                        {{ __('Cancel') }}
                    </a>
                    <x-primary-button type="submit">
                        {{ __('Save Payment') }}
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const select = document.getElementById('subscription_id');
            const summary = document.getElementById('financial-summary');
            const finalPriceEl = document.getElementById('summary-final-price');
            const totalPaidEl = document.getElementById('summary-total-paid');
            const remainingEl = document.getElementById('summary-remaining');

            function updateSummary() {
                const option = select.options[select.selectedIndex];
                if (option && option.value) {
                    const fp = parseFloat(option.dataset.finalPrice || 0).toFixed(2);
                    const tp = parseFloat(option.dataset.totalPaid || 0).toFixed(2);
                    const rm = parseFloat(option.dataset.remaining || 0).toFixed(2);
                    finalPriceEl.textContent = fp;
                    totalPaidEl.textContent = tp;
                    remainingEl.textContent = rm;
                    summary.classList.remove('hidden');
                } else {
                    summary.classList.add('hidden');
                }
            }

            select.addEventListener('change', updateSummary);
            updateSummary();
        });
    </script>
</x-employee-layout>
