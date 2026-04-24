<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">تعديل البرنامج التدريبي</h2>
            <a href="{{ route('admin.training-programs.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">العودة</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if (session('error'))
                <div class="mb-4"><x-alert type="error">{{ session('error') }}</x-alert></div>
            @endif

            <div class="bg-white shadow-xl sm:rounded-lg p-6">
                <form method="POST" action="{{ route('admin.training-programs.update', $trainingProgram) }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">اسم البرنامج *</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $trainingProgram->name) }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('name') border-red-500 @enderror" required>
                        @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">الوصف</label>
                        <textarea id="description" name="description" rows="3"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg">{{ old('description', $trainingProgram->description) }}</textarea>
                        @error('description')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="coach_id" class="block text-sm font-medium text-gray-700 mb-2">المدرب *</label>
                        <select id="coach_id" name="coach_id"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('coach_id') border-red-500 @enderror" required>
                            <option value="">اختر المدرب</option>
                            @foreach ($coaches as $coach)
                                <option value="{{ $coach->id }}" {{ old('coach_id', $trainingProgram->coach_id) == $coach->id ? 'selected' : '' }}>
                                    {{ $coach->full_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('coach_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="start_date" class="block text-sm font-medium text-gray-700 mb-2">تاريخ البداية *</label>
                            <input type="date" id="start_date" name="start_date" value="{{ old('start_date', $trainingProgram->start_date?->format('Y-m-d')) }}"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('start_date') border-red-500 @enderror" required>
                            @error('start_date')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="end_date" class="block text-sm font-medium text-gray-700 mb-2">تاريخ النهاية *</label>
                            <input type="date" id="end_date" name="end_date" value="{{ old('end_date', $trainingProgram->end_date?->format('Y-m-d')) }}"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('end_date') border-red-500 @enderror" required>
                            @error('end_date')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="max_members" class="block text-sm font-medium text-gray-700 mb-2">السعة القصوى</label>
                            <input type="number" id="max_members" name="max_members" value="{{ old('max_members', $trainingProgram->max_members) }}" min="1"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                            @error('max_members')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-2">الحالة *</label>
                            <select id="status" name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
                                <option value="active" {{ old('status', $trainingProgram->status) === 'active' ? 'selected' : '' }}>نشط</option>
                                <option value="completed" {{ old('status', $trainingProgram->status) === 'completed' ? 'selected' : '' }}>مكتمل</option>
                                <option value="cancelled" {{ old('status', $trainingProgram->status) === 'cancelled' ? 'selected' : '' }}>ملغي</option>
                            </select>
                        </div>
                    </div>

                    @php $selectedMembers = old('members', $trainingProgram->members->pluck('id')->toArray()); @endphp
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">الأعضاء المشتركون</label>
                        <div class="border border-gray-300 rounded-lg p-4 max-h-60 overflow-y-auto space-y-2">
                            @foreach ($members as $member)
                                <label class="flex items-center gap-2 cursor-pointer hover:bg-gray-50 p-1 rounded">
                                    <input type="checkbox" name="members[]" value="{{ $member->id }}"
                                        {{ in_array($member->id, $selectedMembers) ? 'checked' : '' }}
                                        class="rounded border-gray-300 text-purple-600 focus:ring-purple-500">
                                    <span class="text-sm text-gray-700">{{ $member->full_name }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('members')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex justify-end">
                        <x-primary-button type="submit">تحديث البرنامج</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
