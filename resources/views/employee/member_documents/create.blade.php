<x-employee-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-bold text-gray-900">{{ __('Upload Document') }} - {{ $member->full_name }}</h2>
            <a href="{{ route('employee.members.documents.index', $member) }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">{{ __('Back') }}</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-xl sm:rounded-lg p-6">
                <form method="POST" action="{{ route('employee.members.documents.store', $member) }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <div>
                        <label for="document_type" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Document Type') }} *</label>
                        <select id="document_type" name="document_type" class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('document_type') border-red-500 @enderror" required>
                            <option value="">{{ __('Select type') }}</option>
                            <option value="id_card" {{ old('document_type') == 'id_card' ? 'selected' : '' }}>{{ __('ID Card') }}</option>
                            <option value="photo" {{ old('document_type') == 'photo' ? 'selected' : '' }}>{{ __('Personal Photo') }}</option>
                            <option value="medical_certificate" {{ old('document_type') == 'medical_certificate' ? 'selected' : '' }}>{{ __('Medical Certificate') }}</option>
                            <option value="contract" {{ old('document_type') == 'contract' ? 'selected' : '' }}>{{ __('Subscription Contract') }}</option>
                            <option value="other" {{ old('document_type') == 'other' ? 'selected' : '' }}>{{ __('Other') }}</option>
                        </select>
                        @error('document_type') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="file" class="block text-sm font-medium text-gray-700 mb-2">{{ __('File') }} * (PDF, JPG, PNG, DOC - {{ __('max 10MB') }})</label>
                        <input type="file" id="file" name="file" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('file') border-red-500 @enderror" required>
                        @error('file') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Notes') }}</label>
                        <textarea id="notes" name="notes" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('notes') border-red-500 @enderror">{{ old('notes') }}</textarea>
                        @error('notes') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">{{ __('Upload Document') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-employee-layout>
