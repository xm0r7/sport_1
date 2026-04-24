<x-coach-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">{{ __('Add Training Note') }}</h2>
                <p class="text-gray-600 mt-1">{{ __('Add a note about a member') }}</p>
            </div>
            <a href="{{ route('coach.notes.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors">
                {{ __('Back to Notes') }}
            </a>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-gradient-to-r from-orange-600 to-amber-600 px-6 py-4">
                <h3 class="text-lg font-semibold text-white">{{ __('New Training Note') }}</h3>
            </div>
            <div class="p-6">
                <form method="POST" action="{{ route('coach.notes.store') }}" class="space-y-6">
                    @csrf

                    <div>
                        <label for="member_id" class="block text-sm font-medium text-gray-700">{{ __('Member') }} *</label>
                        <select name="member_id" id="member_id" required class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-orange-500 focus:border-orange-500">
                            <option value="">{{ __('Select a member') }}</option>
                            @foreach($members as $member)
                                <option value="{{ $member->id }}" {{ old('member_id') == $member->id ? 'selected' : '' }}>{{ $member->full_name }}</option>
                            @endforeach
                        </select>
                        @error('member_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="training_session_id" class="block text-sm font-medium text-gray-700">{{ __('Session (optional)') }}</label>
                        <select name="training_session_id" id="training_session_id" class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-orange-500 focus:border-orange-500">
                            <option value="">{{ __('No specific session') }}</option>
                            @foreach($sessions as $session)
                                <option value="{{ $session->id }}" {{ old('training_session_id') == $session->id ? 'selected' : '' }}>
                                    {{ $session->title }} ({{ $session->date->format('M d, Y') }})
                                </option>
                            @endforeach
                        </select>
                        @error('training_session_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="note" class="block text-sm font-medium text-gray-700">{{ __('Note') }} *</label>
                        <textarea name="note" id="note" rows="5" required maxlength="2000" class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-orange-500 focus:border-orange-500" placeholder="{{ __('Write your training note here...') }}">{{ old('note') }}</textarea>
                        @error('note')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end space-x-3">
                        <a href="{{ route('coach.notes.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors">{{ __('Cancel') }}</a>
                        <button type="submit" class="px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition-colors">{{ __('Save Note') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-coach-layout>
