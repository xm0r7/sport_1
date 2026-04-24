<x-employee-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">{{ __('Add Subscription') }}</h2>
                <p class="text-gray-600 mt-1">{{ __('Create a new subscription') }}</p>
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

        @if (session('error'))
            <x-alert type="error" dismissible>{{ session('error') }}</x-alert>
        @endif

        <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-8">
            <form action="{{ route('employee.subscriptions.store') }}" method="POST" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <x-input-label for="member_id" :value="__('Member') . ' *'" />
                        <select id="member_id" name="member_id" class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent" required>
                            <option value="">{{ __('Select Member') }}</option>
                            @foreach ($members as $member)
                                <option value="{{ $member->id }}" {{ old('member_id') == $member->id ? 'selected' : '' }}>
                                    {{ $member->full_name }} ({{ $member->email }})
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('member_id')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="subscription_type_id" :value="__('Subscription Type') . ' *'" />
                        <select id="subscription_type_id" name="subscription_type_id" class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent" required>
                            <option value="">{{ __('Select Type') }}</option>
                            @foreach ($subscriptionTypes as $type)
                                <option value="{{ $type->id }}" {{ old('subscription_type_id') == $type->id ? 'selected' : '' }}>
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
                        <x-text-input id="start_date" name="start_date" type="date" :value="old('start_date')" required />
                        <x-input-error :messages="$errors->get('start_date')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="end_date" :value="__('End Date') . ' *'" />
                        <x-text-input id="end_date" name="end_date" type="date" :value="old('end_date')" required />
                        <x-input-error :messages="$errors->get('end_date')" class="mt-2" />
                    </div>
                </div>

                <div>
                    <x-input-label for="coupon_code" :value="__('Discount Coupon (Optional)')" />
                    <div class="flex gap-2">
                        <input type="text" id="coupon_code" name="coupon_code" value="{{ old('coupon_code') }}" placeholder="{{ __('Enter coupon code') }}" class="flex-1 block px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent" style="text-transform: uppercase;">
                        <button type="button" id="apply_coupon" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm">{{ __('Apply') }}</button>
                    </div>
                    <p id="coupon_message" class="mt-1 text-sm hidden"></p>
                    <x-input-error :messages="$errors->get('coupon_code')" class="mt-2" />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <x-input-label for="final_price" :value="__('Final Price') . ' *'" />
                        <x-text-input id="final_price" name="final_price" type="number" step="0.01" min="0" :value="old('final_price')" required />
                        <p class="mt-1 text-xs text-gray-500">{{ __('Auto-filled from subscription type price. Adjusted when a coupon is applied.') }}</p>
                        <x-input-error :messages="$errors->get('final_price')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="status" :value="__('Status') . ' *'" />
                        <select id="status" name="status" class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent" required>
                            <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>{{ __('ui.statuses.active') }}</option>
                            <option value="expired" {{ old('status') === 'expired' ? 'selected' : '' }}>{{ __('ui.statuses.expired') }}</option>
                            <option value="cancelled" {{ old('status') === 'cancelled' ? 'selected' : '' }}>{{ __('ui.statuses.cancelled') }}</option>
                        </select>
                        <x-input-error :messages="$errors->get('status')" class="mt-2" />
                    </div>
                </div>

                <div>
                    <x-input-label for="notes" :value="__('Notes')" />
                    <textarea id="notes" name="notes" rows="3" class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent" placeholder="{{ __('Optional notes...') }}">{{ old('notes') }}</textarea>
                    <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                </div>

                <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200">
                    <a href="{{ route('employee.subscriptions.index') }}" class="inline-flex items-center px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors duration-200">
                        {{ __('Cancel') }}
                    </a>
                    <x-primary-button type="submit">
                        {{ __('Save Subscription') }}
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const typePrices = @json($subscriptionTypes->pluck('price', 'id'));
            const typeSelect = document.getElementById('subscription_type_id');
            const priceInput = document.getElementById('final_price');
            const couponInput = document.getElementById('coupon_code');
            const applyBtn = document.getElementById('apply_coupon');
            const couponMsg = document.getElementById('coupon_message');

            let basePrice = 0;
            let couponDiscount = null;

            typeSelect.addEventListener('change', function () {
                const selectedId = this.value;
                if (selectedId && typePrices[selectedId] !== undefined) {
                    basePrice = parseFloat(typePrices[selectedId]);
                    applyDiscount();
                }
            });

            applyBtn.addEventListener('click', function () {
                const code = couponInput.value.trim();
                if (!code) return;

                fetch('{{ route("validate-coupon") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ code: code })
                })
                .then(r => r.json())
                .then(data => {
                    couponMsg.classList.remove('hidden', 'text-green-600', 'text-red-600');
                    if (data.valid) {
                        couponDiscount = { type: data.type, value: data.value };
                        couponMsg.textContent = data.message;
                        couponMsg.classList.add('text-green-600');
                        applyDiscount();
                    } else {
                        couponDiscount = null;
                        couponMsg.textContent = data.message;
                        couponMsg.classList.add('text-red-600');
                        applyDiscount();
                    }
                });
            });

            function applyDiscount() {
                if (basePrice <= 0) return;
                let finalPrice = basePrice;
                if (couponDiscount) {
                    if (couponDiscount.type === 'percentage') {
                        finalPrice = basePrice - (basePrice * couponDiscount.value / 100);
                    } else {
                        finalPrice = basePrice - couponDiscount.value;
                    }
                    if (finalPrice < 0) finalPrice = 0;
                }
                priceInput.value = finalPrice.toFixed(2);
            }
        });
    </script>
</x-employee-layout>
