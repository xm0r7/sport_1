<x-employee-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">{{ __('Edit Subscription') }}</h2>
                <p class="text-gray-600 mt-1">{{ __('Subscription') }} #{{ $subscription->id }}</p>
            </div>
            <a href="{{ route('employee.subscriptions.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors duration-200">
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

        <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-8">
            <form action="{{ route('employee.subscriptions.update', $subscription) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <x-input-label for="member_id" :value="__('Member') . ' *'" />
                        <select id="member_id" name="member_id" class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent" required>
                            @foreach ($members as $member)
                                <option value="{{ $member->id }}" {{ (string)old('member_id', $subscription->member_id) === (string)$member->id ? 'selected' : '' }}>
                                    {{ $member->full_name }} ({{ $member->email }})
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('member_id')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="subscription_type_id" :value="__('Subscription Type') . ' *'" />
                        <select id="subscription_type_id" name="subscription_type_id" class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent" required>
                            @foreach ($subscriptionTypes as $type)
                                <option value="{{ $type->id }}" {{ (string)old('subscription_type_id', $subscription->subscription_type_id) === (string)$type->id ? 'selected' : '' }}>
                                    {{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('subscription_type_id')" class="mt-2" />
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <x-input-label for="start_date" :value="__('Start Date') . ' *'" />
                        <x-text-input id="start_date" name="start_date" type="date" :value="old('start_date', optional($subscription->start_date)->format('Y-m-d'))" required />
                        <x-input-error :messages="$errors->get('start_date')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="end_date" :value="__('End Date') . ' *'" />
                        <x-text-input id="end_date" name="end_date" type="date" :value="old('end_date', optional($subscription->end_date)->format('Y-m-d'))" required />
                        <x-input-error :messages="$errors->get('end_date')" class="mt-2" />
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <x-input-label for="final_price" :value="__('Final Price') . ' *'" />
                        <x-text-input id="final_price" name="final_price" type="number" step="0.01" min="0" :value="old('final_price', $subscription->final_price)" required />
                        <x-input-error :messages="$errors->get('final_price')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="status" :value="__('Status') . ' *'" />
                        <select id="status" name="status" class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent" required>
                            <option value="active" {{ old('status', $subscription->status) === 'active' ? 'selected' : '' }}>{{ __('ui.statuses.active') }}</option>
                            <option value="expired" {{ old('status', $subscription->status) === 'expired' ? 'selected' : '' }}>{{ __('ui.statuses.expired') }}</option>
                            <option value="cancelled" {{ old('status', $subscription->status) === 'cancelled' ? 'selected' : '' }}>{{ __('ui.statuses.cancelled') }}</option>
                        </select>
                        <x-input-error :messages="$errors->get('status')" class="mt-2" />
                    </div>
                </div>

                <div>
                    <x-input-label for="notes" :value="__('Notes')" />
                    <textarea id="notes" name="notes" rows="3" class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">{{ old('notes', $subscription->notes) }}</textarea>
                    <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                </div>

                <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200">
                    <a href="{{ route('employee.subscriptions.index') }}" class="inline-flex items-center px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors duration-200">
                        {{ __('Cancel') }}
                    </a>
                    <x-primary-button type="submit">
                        {{ __('Update Subscription') }}
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-employee-layout>
