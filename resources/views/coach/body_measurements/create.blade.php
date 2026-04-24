<x-coach-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-bold text-gray-900">{{ __('New Measurement Record') }} - {{ $member->full_name }}</h2>
            <a href="{{ route('coach.members.measurements.index', $member) }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">← {{ __('ui.actions.back') }}</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-xl sm:rounded-lg p-6">
                <form method="POST" action="{{ route('coach.members.measurements.store', $member) }}" class="space-y-6">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="weight" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Weight (kg)') }}</label>
                            <input type="number" step="0.01" min="20" max="300" id="weight" name="weight" value="{{ old('weight') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('weight') border-red-500 @enderror">
                            @error('weight') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="height" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Height (cm)') }}</label>
                            <input type="number" step="0.01" min="50" max="250" id="height" name="height" value="{{ old('height') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('height') border-red-500 @enderror">
                            @error('height') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="muscle_mass" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Muscle Mass (kg)') }}</label>
                            <input type="number" step="0.01" min="0" max="200" id="muscle_mass" name="muscle_mass" value="{{ old('muscle_mass') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('muscle_mass') border-red-500 @enderror">
                            @error('muscle_mass') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="body_fat_percentage" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Body Fat Percentage (%)') }}</label>
                            <input type="number" step="0.01" min="0" max="70" id="body_fat_percentage" name="body_fat_percentage" value="{{ old('body_fat_percentage') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('body_fat_percentage') border-red-500 @enderror">
                            @error('body_fat_percentage') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label for="measured_at" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Measurement Date') }} *</label>
                        <input type="date" id="measured_at" name="measured_at" value="{{ old('measured_at', date('Y-m-d')) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('measured_at') border-red-500 @enderror" required>
                        @error('measured_at') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Notes') }}</label>
                        <textarea id="notes" name="notes" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('notes') border-red-500 @enderror">{{ old('notes') }}</textarea>
                        @error('notes') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="px-6 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition">{{ __('Save Measurements') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-coach-layout>
