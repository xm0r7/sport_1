<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">تعديل الجلسة التدريبية</h2>
            <a href="{{ route('admin.training-sessions.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">العودة</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if (session('error'))
                <div class="mb-4"><x-alert type="error">{{ session('error') }}</x-alert></div>
            @endif

            <div class="bg-white shadow-xl sm:rounded-lg p-6">
                <form method="POST" action="{{ route('admin.training-sessions.update', $trainingSession) }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-2">عنوان الجلسة *</label>
                        <input type="text" id="title" name="title" value="{{ old('title', $trainingSession->title) }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('title') border-red-500 @enderror" required>
                        @error('title')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="training_program_id" class="block text-sm font-medium text-gray-700 mb-2">البرنامج التدريبي *</label>
                            <select id="training_program_id" name="training_program_id"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('training_program_id') border-red-500 @enderror" required>
                                <option value="">اختر البرنامج</option>
                                @foreach ($programs as $program)
                                    <option value="{{ $program->id }}" {{ old('training_program_id', $trainingSession->training_program_id) == $program->id ? 'selected' : '' }}>
                                        {{ $program->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('training_program_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="coach_id" class="block text-sm font-medium text-gray-700 mb-2">المدرب *</label>
                            <select id="coach_id" name="coach_id"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('coach_id') border-red-500 @enderror" required>
                                <option value="">اختر المدرب</option>
                                @foreach ($coaches as $coach)
                                    <option value="{{ $coach->id }}" {{ old('coach_id', $trainingSession->coach_id) == $coach->id ? 'selected' : '' }}>
                                        {{ $coach->full_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('coach_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div>
                        <label for="date" class="block text-sm font-medium text-gray-700 mb-2">التاريخ *</label>
                        <input type="date" id="date" name="date" value="{{ old('date', $trainingSession->date?->format('Y-m-d')) }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('date') border-red-500 @enderror" required>
                        @error('date')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="start_time" class="block text-sm font-medium text-gray-700 mb-2">وقت البداية *</label>
                            <input type="time" id="start_time" name="start_time" value="{{ old('start_time', $trainingSession->start_time) }}"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('start_time') border-red-500 @enderror" required>
                            @error('start_time')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="end_time" class="block text-sm font-medium text-gray-700 mb-2">وقت النهاية *</label>
                            <input type="time" id="end_time" name="end_time" value="{{ old('end_time', $trainingSession->end_time) }}"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('end_time') border-red-500 @enderror" required>
                            @error('end_time')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-2">الحالة *</label>
                        <select id="status" name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
                            <option value="scheduled" {{ old('status', $trainingSession->status) === 'scheduled' ? 'selected' : '' }}>مجدولة</option>
                            <option value="completed" {{ old('status', $trainingSession->status) === 'completed' ? 'selected' : '' }}>مكتملة</option>
                            <option value="cancelled" {{ old('status', $trainingSession->status) === 'cancelled' ? 'selected' : '' }}>ملغية</option>
                        </select>
                    </div>

                    @if($trainingSession->recurrence_pattern && $trainingSession->recurrence_pattern !== 'none')
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-3">
                        <span class="text-sm font-medium text-blue-700">نمط التكرار:</span>
                        <span class="text-sm text-blue-600">
                            {{ ['daily' => 'يومي', 'weekly' => 'أسبوعي', 'monthly' => 'شهري'][$trainingSession->recurrence_pattern] ?? $trainingSession->recurrence_pattern }}
                        </span>
                        @if($trainingSession->childSessions()->count() > 0)
                            <span class="text-xs text-blue-500 mr-2">({{ $trainingSession->childSessions()->count() }} جلسة متكررة)</span>
                        @endif
                    </div>
                    @elseif($trainingSession->parent_session_id)
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-3">
                        <span class="text-sm text-gray-600">جلسة متكررة من:
                            <a href="{{ route('admin.training-sessions.show', $trainingSession->parent_session_id) }}" class="text-purple-600 hover:underline">الجلسة الأصلية</a>
                        </span>
                    </div>
                    @endif

                    <div>
                        <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">ملاحظات</label>
                        <textarea id="notes" name="notes" rows="3"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg">{{ old('notes', $trainingSession->notes) }}</textarea>
                        @error('notes')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <!-- Members -->
                    <div id="members-section">
                        <label class="block text-sm font-medium text-gray-700 mb-2">أعضاء الجلسة</label>
                        <p class="text-xs text-gray-500 mb-2">يتم تحميل أعضاء البرنامج. يمكنك تعديل الاختيار يدويًا.</p>
                        <div id="members-list" class="border border-gray-300 rounded-lg p-4 max-h-60 overflow-y-auto space-y-2">
                        </div>
                        @error('members')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex justify-end">
                        <x-primary-button type="submit">تحديث الجلسة</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @php
        $programMembers = [];
        foreach ($programs as $program) {
            $programMembers[$program->id] = $program->members->map(fn($m) => ['id' => $m->id, 'name' => $m->full_name])->toArray();
        }
        $selectedMembers = old('members', $trainingSession->members->pluck('id')->map(fn($id) => (string)$id)->toArray());
    @endphp

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const programSelect = document.getElementById('training_program_id');
            const membersList = document.getElementById('members-list');
            const programMembers = @json($programMembers);
            const selectedMembers = @json($selectedMembers);

            function loadMembers(programId) {
                if (!programId || !programMembers[programId] || programMembers[programId].length === 0) {
                    membersList.innerHTML = '<p class="text-gray-400 text-sm">لا يوجد أعضاء في هذا البرنامج</p>';
                    return;
                }

                const members = programMembers[programId];
                membersList.innerHTML = '';

                members.forEach(function (member) {
                    const checked = selectedMembers.includes(String(member.id));
                    const label = document.createElement('label');
                    label.className = 'flex items-center gap-2 cursor-pointer hover:bg-gray-50 p-1 rounded';
                    label.innerHTML = '<input type="checkbox" name="members[]" value="' + member.id + '" ' +
                        (checked ? 'checked' : '') +
                        ' class="rounded border-gray-300 text-purple-600 focus:ring-purple-500">' +
                        '<span class="text-sm text-gray-700">' + member.name + '</span>';
                    membersList.appendChild(label);
                });
            }

            programSelect.addEventListener('change', function () {
                loadMembers(this.value);
            });

            loadMembers(programSelect.value);
        });
    </script>
</x-app-layout>
