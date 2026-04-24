<x-coach-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-bold text-gray-900">{{ __('Edit Goal') }} - {{ $goal->member->full_name }}</h2>
            <a href="{{ route('coach.members.goals.index', $goal->member) }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">{{ __('Back') }}</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-xl sm:rounded-lg p-6">
                <form method="POST" action="{{ route('coach.goals.update', $goal) }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Goal Title') }} *</label>
                        <input type="text" id="title" name="title" value="{{ old('title', $goal->title) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('title') border-red-500 @enderror" required>
                        @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="type" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Goal Type') }} *</label>
                        <select id="type" name="type" class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('type') border-red-500 @enderror" required>
                            <option value="">{{ __('Select type') }}</option>
                            @foreach(['weight_loss' => __('Weight Loss'), 'muscle_gain' => __('Muscle Gain'), 'target_weight' => __('Target Weight'), 'endurance' => __('Endurance'), 'flexibility' => __('Flexibility'), 'other' => __('Other')] as $val => $label)
                                <option value="{{ $val }}" {{ old('type', $goal->type) == $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('type') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label for="target_value" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Target Value') }}</label>
                            <input type="number" step="0.01" min="0" id="target_value" name="target_value" value="{{ old('target_value', $goal->target_value) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('target_value') border-red-500 @enderror">
                            @error('target_value') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="current_value" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Current Value') }}</label>
                            <input type="number" step="0.01" min="0" id="current_value" name="current_value" value="{{ old('current_value', $goal->current_value) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('current_value') border-red-500 @enderror">
                            @error('current_value') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="unit" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Unit') }}</label>
                            <input type="text" id="unit" name="unit" value="{{ old('unit', $goal->unit) }}" placeholder="{{ __('e.g. kg, %, cm') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('unit') border-red-500 @enderror">
                            @error('unit') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="target_date" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Target Date') }}</label>
                            <input type="date" id="target_date" name="target_date" value="{{ old('target_date', $goal->target_date?->format('Y-m-d')) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('target_date') border-red-500 @enderror">
                            @error('target_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Status') }} *</label>
                            <select id="status" name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('status') border-red-500 @enderror" required>
                                <option value="active" {{ old('status', $goal->status) == 'active' ? 'selected' : '' }}>{{ __('Active') }}</option>
                                <option value="achieved" {{ old('status', $goal->status) == 'achieved' ? 'selected' : '' }}>{{ __('Achieved') }}</option>
                                <option value="cancelled" {{ old('status', $goal->status) == 'cancelled' ? 'selected' : '' }}>{{ __('Cancelled') }}</option>
                            </select>
                            @error('status') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Notes') }}</label>
                        <textarea id="notes" name="notes" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('notes') border-red-500 @enderror">{{ old('notes', $goal->notes) }}</textarea>
                        @error('notes') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="px-6 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition">{{ __('Update Goal') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-coach-layout>
