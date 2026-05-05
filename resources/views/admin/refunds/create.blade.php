<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Add New Refund') }}</h2>
            <a href="{{ route('admin.refunds.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">{{ __('Back') }}</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if (session('error'))
                <x-alert type="error">{{ session('error') }}</x-alert>
            @endif

            <div class="bg-white shadow-xl sm:rounded-lg p-6">
                <form method="POST" action="{{ route('admin.refunds.store') }}" class="space-y-6" x-data="refundForm()">
                    @csrf

                    <div>
                        <label for="subscription_id" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Subscription') }} *</label>
                        <select id="subscription_id" name="subscription_id" x-model="subscriptionId" @change="loadPayments()" class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('subscription_id') border-red-500 @enderror" required>
                            <option value="">{{ __('Select subscription') }}</option>
                            @foreach ($subscriptions as $sub)
                                <option value="{{ $sub->id }}" {{ old('subscription_id') == $sub->id ? 'selected' : '' }}>
                                    {{ $sub->member->full_name ?? '—' }} — {{ $sub->subscriptionType->name ?? '' }} ({{ number_format($sub->final_price, 2) }})
                                </option>
                            @endforeach
                        </select>
                        @error('subscription_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="payment_id" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Payment') }} *</label>
                        <select id="payment_id" name="payment_id" x-model="paymentId" @change="updateMaxAmount()" class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('payment_id') border-red-500 @enderror" required>
                            <option value="">{{ __('Select Payment') }}</option>
                            <template x-for="p in payments" :key="p.id">
                                <option :value="p.id" x-text="'#' + p.id + ' — ' + parseFloat(p.amount).toFixed(2) + ' (' + p.payment_date + ')'"></option>
                            </template>
                        </select>
                        @error('payment_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="amount" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Refund Amount') }} *</label>
                        <input type="number" step="0.01" min="0.01" :max="maxAmount" id="amount" name="amount" value="{{ old('amount') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('amount') border-red-500 @enderror" required>
                        <p class="mt-1 text-xs text-gray-500" x-show="maxAmount > 0">{{ __('Maximum:') }} <span x-text="maxAmount.toFixed(2)"></span></p>
                        @error('amount')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="reason" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Refund Reason') }} *</label>
                        <textarea id="reason" name="reason" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('reason') border-red-500 @enderror" required>{{ old('reason') }}</textarea>
                        @error('reason')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
                        <a href="{{ route('admin.refunds.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-semibold px-6 py-2 rounded-lg">{{ __('Cancel') }}</a>
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-6 py-2 rounded-lg">{{ __('Submit Request') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function refundForm() {
            const subscriptionsData = @json($subscriptions->keyBy('id')->map(fn($s) => $s->payments));
            return {
                subscriptionId: '{{ old('subscription_id') }}',
                paymentId: '{{ old('payment_id') }}',
                payments: [],
                maxAmount: 0,
                loadPayments() {
                    this.payments = subscriptionsData[this.subscriptionId] || [];
                    this.paymentId = '';
                    this.maxAmount = 0;
                },
                updateMaxAmount() {
                    const p = this.payments.find(x => x.id == this.paymentId);
                    this.maxAmount = p ? Math.max(0, parseFloat(p.available)) : 0;
                }
            };
        }
    </script>
</x-app-layout>
