<x-coach-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-bold text-gray-900">{{ __('Add Training Goal') }} - {{ $member->full_name }}</h2>
            <a href="{{ route('coach.members.goals.index', $member) }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">{{ __('Back') }}</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-xl sm:rounded-lg p-6">
                <form method="POST" action="{{ route('coach.members.goals.store', $member) }}" class="space-y-6">
                    @csrf

                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Goal Title') }} *</label>
                        <input type="text" id="title" name="title" value="{{ old('title') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('title') border-red-500 @enderror" required>
                        @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="type" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Goal Type') }} *</label>
                        <select id="type" name="type" class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('type') border-red-500 @enderror" required>
                            <option value="">{{ __('Select type') }}</option>
                            <option value="weight_loss" {{ old('type') == 'weight_loss' ? 'selected' : '' }}>{{ __('Weight Loss') }}</option>
                            <option value="muscle_gain" {{ old('type') == 'muscle_gain' ? 'selected' : '' }}>{{ __('Muscle Gain') }}</option>
                            <option value="target_weight" {{ old('type') == 'target_weight' ? 'selected' : '' }}>{{ __('Target Weight') }}</option>
                            <option value="endurance" {{ old('type') == 'endurance' ? 'selected' : '' }}>{{ __('Endurance') }}</option>
                            <option value="flexibility" {{ old('type') == 'flexibility' ? 'selected' : '' }}>{{ __('Flexibility') }}</option>
                            <option value="other" {{ old('type') == 'other' ? 'selected' : '' }}>{{ __('Other') }}</option>
                        </select>
                        @error('type') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label for="target_value" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Target Value') }}</label>
                            <input type="number" step="0.01" min="0" id="target_value" name="target_value" value="{{ old('target_value') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('target_value') border-red-500 @enderror">
                            @error('target_value') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="current_value" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Current Value') }}</label>
                            <input type="number" step="0.01" min="0" id="current_value" name="current_value" value="{{ old('current_value') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('current_value') border-red-500 @enderror">
                            @error('current_value') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="unit" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Unit') }}</label>
                            <input type="text" id="unit" name="unit" value="{{ old('unit') }}" placeholder="{{ __('e.g. kg, %, cm') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('unit') border-red-500 @enderror">
                            @error('unit') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label for="target_date" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Target Date') }}</label>
                        <input type="date" id="target_date" name="target_date" value="{{ old('target_date') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('target_date') border-red-500 @enderror">
                        @error('target_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Notes') }}</label>
                        <textarea id="notes" name="notes" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('notes') border-red-500 @enderror">{{ old('notes') }}</textarea>
                        @error('notes') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="px-6 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition">{{ __('Save Goal') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-coach-layout>
