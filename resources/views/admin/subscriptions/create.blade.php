<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">إضافة اشتراك</h2>
            <a href="{{ route('admin.subscriptions.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">العودة</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-xl sm:rounded-lg p-6">
                <form method="POST" action="{{ route('admin.subscriptions.store') }}" class="space-y-6">
                    @csrf

                    <div>
                        <label for="member_id" class="block text-sm font-medium text-gray-700 mb-2">العضو *</label>
                        <select id="member_id" name="member_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('member_id') border-red-500 @enderror" required>
                            <option value="">اختر عضوًا</option>
                            @foreach ($members as $member)
                                <option value="{{ $member->id }}" {{ old('member_id') == $member->id ? 'selected' : '' }}>
                                    {{ $member->full_name }} ({{ $member->email }})
                                </option>
                            @endforeach
                        </select>
                        @error('member_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="subscription_type_id" class="block text-sm font-medium text-gray-700 mb-2">نوع الاشتراك *</label>
                        <select id="subscription_type_id" name="subscription_type_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('subscription_type_id') border-red-500 @enderror" required>
                            <option value="">اختر النوع</option>
                            @foreach ($subscriptionTypes as $type)
                                <option value="{{ $type->id }}" {{ old('subscription_type_id') == $type->id ? 'selected' : '' }}>
                                    {{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('subscription_type_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="start_date" class="block text-sm font-medium text-gray-700 mb-2">تاريخ البداية *</label>
                            <input type="date" id="start_date" name="start_date" value="{{ old('start_date') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('start_date') border-red-500 @enderror" required>
                            @error('start_date')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="end_date" class="block text-sm font-medium text-gray-700 mb-2">تاريخ النهاية *</label>
                            <input type="date" id="end_date" name="end_date" value="{{ old('end_date') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('end_date') border-red-500 @enderror" required>
                            @error('end_date')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <!-- Coupon Code -->
                    <div>
                        <label for="coupon_code" class="block text-sm font-medium text-gray-700 mb-2">كوبون خصم (اختياري)</label>
                        <div class="flex gap-2">
                            <input type="text" id="coupon_code" name="coupon_code" value="{{ old('coupon_code') }}" placeholder="أدخل كود الكوبون" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg @error('coupon_code') border-red-500 @enderror" style="text-transform: uppercase;">
                            <button type="button" id="apply_coupon" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm">تطبيق</button>
                        </div>
                        <p id="coupon_message" class="mt-1 text-sm hidden"></p>
                        @error('coupon_code')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="final_price" class="block text-sm font-medium text-gray-700 mb-2">السعر النهائي *</label>
                            <input type="number" step="0.01" min="0" id="final_price" name="final_price" value="{{ old('final_price') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('final_price') border-red-500 @enderror" required>
                            <p class="mt-1 text-xs text-gray-500">يتم تعبئته تلقائيًا من سعر النوع. يتم تعديله عند تطبيق كوبون خصم.</p>
                            @error('final_price')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-2">الحالة *</label>
                            <select id="status" name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('status') border-red-500 @enderror" required>
                                <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>نشط</option>
                                <option value="expired" {{ old('status') === 'expired' ? 'selected' : '' }}>منتهي</option>
                                <option value="cancelled" {{ old('status') === 'cancelled' ? 'selected' : '' }}>ملغي</option>
                            </select>
                            @error('status')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div>
                        <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">ملاحظات</label>
                        <textarea id="notes" name="notes" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('notes') border-red-500 @enderror">{{ old('notes') }}</textarea>
                        @error('notes')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
                        <a href="{{ route('admin.subscriptions.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-semibold px-6 py-2 rounded-lg">إلغاء</a>
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-6 py-2 rounded-lg">حفظ</button>
                    </div>
                </form>
            </div>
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
</x-app-layout>
