<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Edit Payment') }} #{{ $payment->id }}</h2>
            <a href="{{ route('admin.payments.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">{{ __('Back') }}</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-xl sm:rounded-lg p-6">
                <form method="POST" action="{{ route('admin.payments.update', $payment) }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="subscription_id" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Subscription') }} *</label>
                        <select id="subscription_id" name="subscription_id" class="w-full px-4 py-2 border {{ $errors->has('subscription_id') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:ring-2 focus:ring-purple-500" required>
                            <option value="">{{ __('Select subscription') }}</option>
                            @foreach ($subscriptions as $subscription)
                                <option value="{{ $subscription->id }}" {{ old('subscription_id', $payment->subscription_id) == $subscription->id ? 'selected' : '' }}>
                                    {{ $subscription->member?->full_name }} — {{ $subscription->subscriptionType?->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('subscription_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="amount" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Amount') }} *</label>
                            <input type="number" step="0.01" min="0.01" id="amount" name="amount" value="{{ old('amount', $payment->amount) }}" class="w-full px-4 py-2 border {{ $errors->has('amount') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:ring-2 focus:ring-purple-500" required>
                            @error('amount')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="payment_date" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Payment Date') }} *</label>
                            <input type="date" id="payment_date" name="payment_date" value="{{ old('payment_date', optional($payment->payment_date)->format('Y-m-d')) }}" class="w-full px-4 py-2 border {{ $errors->has('payment_date') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:ring-2 focus:ring-purple-500" required>
                            @error('payment_date')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="payment_method" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Payment Method') }} *</label>
                            <select id="payment_method" name="payment_method" class="w-full px-4 py-2 border {{ $errors->has('payment_method') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:ring-2 focus:ring-purple-500" required>
                                <option value="cash" {{ old('payment_method', $payment->payment_method) === 'cash' ? 'selected' : '' }}>{{ __('Cash') }}</option>
                                <option value="card" {{ old('payment_method', $payment->payment_method) === 'card' ? 'selected' : '' }}>{{ __('Card') }}</option>
                                <option value="transfer" {{ old('payment_method', $payment->payment_method) === 'transfer' ? 'selected' : '' }}>{{ __('Transfer') }}</option>
                            </select>
                            @error('payment_method')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('Receipt Number') }}</label>
                            <input type="text" value="{{ $payment->receipt_number ?? '—' }}" class="w-full px-4 py-2 border border-gray-200 rounded-lg bg-gray-100 text-gray-500" disabled>
                        </div>
                    </div>

                    <div>
                        <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Notes') }}</label>
                        <textarea id="notes" name="notes" rows="4" class="w-full px-4 py-2 border {{ $errors->has('notes') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:ring-2 focus:ring-purple-500">{{ old('notes', $payment->notes) }}</textarea>
                        @error('notes')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
                        <a href="{{ route('admin.payments.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-semibold px-6 py-2 rounded-lg">{{ __('Cancel') }}</a>
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-6 py-2 rounded-lg">{{ __('Update') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
