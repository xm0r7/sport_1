<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __("Edit Coupon") }}</h2>
            <a href="{{ route('admin.discount-coupons.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">{{ __("Back") }}</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-xl sm:rounded-lg p-6">
                <form method="POST" action="{{ route('admin.discount-coupons.update', $coupon) }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="code" class="block text-sm font-medium text-gray-700 mb-2">{{ __("Coupon Code") }} *</label>
                            <input type="text" id="code" name="code" value="{{ old('code', $coupon->code) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('code') border-red-500 @enderror" required maxlength="50" style="text-transform: uppercase;">
                            @error('code')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="type" class="block text-sm font-medium text-gray-700 mb-2">{{ __("Discount Type") }} *</label>
                            <select id="type" name="type" class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('type') border-red-500 @enderror" required>
                                <option value="percentage" {{ old('type', $coupon->type) === 'percentage' ? 'selected' : '' }}>{{ __("Percentage") }} (%)</option>
                                <option value="fixed" {{ old('type', $coupon->type) === 'fixed' ? 'selected' : '' }}>{{ __("Fixed Amount") }}</option>
                            </select>
                            @error('type')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="value" class="block text-sm font-medium text-gray-700 mb-2">{{ __("Discount Value") }} *</label>
                            <input type="number" step="0.01" min="0.01" id="value" name="value" value="{{ old('value', $coupon->value) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('value') border-red-500 @enderror" required>
                            @error('value')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="max_uses" class="block text-sm font-medium text-gray-700 mb-2">{{ __("Max Uses") }}</label>
                            <input type="number" min="1" id="max_uses" name="max_uses" value="{{ old('max_uses', $coupon->max_uses) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('max_uses') border-red-500 @enderror" placeholder="{{ __("Leave empty if unchanged") }}">
                            @error('max_uses')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="start_date" class="block text-sm font-medium text-gray-700 mb-2">{{ __("Start Date") }} *</label>
                            <input type="date" id="start_date" name="start_date" value="{{ old('start_date', $coupon->start_date->format('Y-m-d')) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('start_date') border-red-500 @enderror" required>
                            @error('start_date')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="end_date" class="block text-sm font-medium text-gray-700 mb-2">{{ __("End Date") }} *</label>
                            <input type="date" id="end_date" name="end_date" value="{{ old('end_date', $coupon->end_date->format('Y-m-d')) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('end_date') border-red-500 @enderror" required>
                            @error('end_date')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-2">{{ __("Status") }} *</label>
                        <select id="status" name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('status') border-red-500 @enderror" required>
                            <option value="active" {{ old('status', $coupon->status) === 'active' ? 'selected' : '' }}>{{ __("Active") }}</option>
                            <option value="inactive" {{ old('status', $coupon->status) === 'inactive' ? 'selected' : '' }}>{{ __("Inactive") }}</option>
                        </select>
                        @error('status')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">{{ __("Description") }}</label>
                        <textarea id="description" name="description" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('description') border-red-500 @enderror">{{ old('description', $coupon->description) }}</textarea>
                        @error('description')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="bg-gray-50 rounded-lg p-4">
                        <p class="text-sm text-gray-600">{{ __("Used Count") }}: <span class="font-semibold">{{ $coupon->used_count }}</span></p>
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
                        <a href="{{ route('admin.discount-coupons.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-semibold px-6 py-2 rounded-lg">{{ __("Cancel") }}</a>
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-6 py-2 rounded-lg">{{ __("Update") }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
