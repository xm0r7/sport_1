<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">تعديل الاشتراك #{{ $subscription->id }}</h2>
            <a href="{{ route('admin.subscriptions.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">العودة</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-xl sm:rounded-lg p-6">
                <form method="POST" action="{{ route('admin.subscriptions.update', $subscription) }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="member_id" class="block text-sm font-medium text-gray-700 mb-2">العضو *</label>
                        <select id="member_id" name="member_id" class="w-full px-4 py-2 border rounded-lg {{ $errors->has('member_id') ? 'border-red-500' : 'border-gray-300' }}" required>
                            @foreach ($members as $member)
                                <option value="{{ $member->id }}" {{ (string)old('member_id', $subscription->member_id) === (string)$member->id ? 'selected' : '' }}>
                                    {{ $member->full_name }} ({{ $member->email }})
                                </option>
                            @endforeach
                        </select>
                        @error('member_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="subscription_type_id" class="block text-sm font-medium text-gray-700 mb-2">نوع الاشتراك *</label>
                        <select id="subscription_type_id" name="subscription_type_id" class="w-full px-4 py-2 border rounded-lg {{ $errors->has('subscription_type_id') ? 'border-red-500' : 'border-gray-300' }}" required>
                            @foreach ($subscriptionTypes as $type)
                                <option value="{{ $type->id }}" {{ (string)old('subscription_type_id', $subscription->subscription_type_id) === (string)$type->id ? 'selected' : '' }}>
                                    {{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('subscription_type_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="start_date" class="block text-sm font-medium text-gray-700 mb-2">تاريخ البداية *</label>
                            <input type="date" id="start_date" name="start_date" value="{{ old('start_date', optional($subscription->start_date)->format('Y-m-d')) }}" class="w-full px-4 py-2 border rounded-lg {{ $errors->has('start_date') ? 'border-red-500' : 'border-gray-300' }}" required>
                            @error('start_date')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="end_date" class="block text-sm font-medium text-gray-700 mb-2">تاريخ النهاية *</label>
                            <input type="date" id="end_date" name="end_date" value="{{ old('end_date', optional($subscription->end_date)->format('Y-m-d')) }}" class="w-full px-4 py-2 border rounded-lg {{ $errors->has('end_date') ? 'border-red-500' : 'border-gray-300' }}" required>
                            @error('end_date')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="final_price" class="block text-sm font-medium text-gray-700 mb-2">السعر النهائي *</label>
                            <input type="number" step="0.01" min="0" id="final_price" name="final_price" value="{{ old('final_price', $subscription->final_price) }}" class="w-full px-4 py-2 border rounded-lg {{ $errors->has('final_price') ? 'border-red-500' : 'border-gray-300' }}" required>
                            @error('final_price')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-2">الحالة *</label>
                            <select id="status" name="status" class="w-full px-4 py-2 border rounded-lg {{ $errors->has('status') ? 'border-red-500' : 'border-gray-300' }}" required>
                                <option value="active" {{ old('status', $subscription->status) === 'active' ? 'selected' : '' }}>نشط</option>
                                <option value="expired" {{ old('status', $subscription->status) === 'expired' ? 'selected' : '' }}>منتهي</option>
                                <option value="cancelled" {{ old('status', $subscription->status) === 'cancelled' ? 'selected' : '' }}>ملغي</option>
                            </select>
                            @error('status')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div>
                        <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">ملاحظات</label>
                        <textarea id="notes" name="notes" rows="4" class="w-full px-4 py-2 border rounded-lg {{ $errors->has('notes') ? 'border-red-500' : 'border-gray-300' }}">{{ old('notes', $subscription->notes) }}</textarea>
                        @error('notes')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
                        <a href="{{ route('admin.subscriptions.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-semibold px-6 py-2 rounded-lg">إلغاء</a>
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-6 py-2 rounded-lg">تحديث</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
