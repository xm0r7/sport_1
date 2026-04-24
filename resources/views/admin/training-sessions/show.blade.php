<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">تفاصيل الجلسة التدريبية</h2>
            <div class="flex gap-2">
                <a href="{{ route('admin.training-sessions.edit', $trainingSession) }}" class="bg-indigo-500 hover:bg-indigo-600 text-white px-4 py-2 rounded-lg">تعديل</a>
                <a href="{{ route('admin.training-sessions.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">العودة</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-xl sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">معلومات الجلسة</h3>
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">
                    <div>
                        <dt class="font-semibold text-gray-700">عنوان الجلسة</dt>
                        <dd class="mt-1 text-gray-900">{{ $trainingSession->title }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-gray-700">البرنامج التدريبي</dt>
                        <dd class="mt-1 text-gray-900">
                            <a href="{{ route('admin.training-programs.show', $trainingSession->trainingProgram) }}" class="text-purple-600 hover:underline">
                                {{ $trainingSession->trainingProgram?->name ?? '—' }}
                            </a>
                        </dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-gray-700">المدرب</dt>
                        <dd class="mt-1 text-gray-900">{{ $trainingSession->coach?->full_name ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-gray-700">التاريخ</dt>
                        <dd class="mt-1 text-gray-900">{{ optional($trainingSession->date)->format('Y-m-d') }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-gray-700">وقت البداية</dt>
                        <dd class="mt-1 text-gray-900">{{ $trainingSession->start_time }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-gray-700">وقت النهاية</dt>
                        <dd class="mt-1 text-gray-900">{{ $trainingSession->end_time }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-gray-700">الحالة</dt>
                        <dd class="mt-1">
                            @if($trainingSession->status === 'scheduled')
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">مجدولة</span>
                            @elseif($trainingSession->status === 'completed')
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">مكتملة</span>
                            @else
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">ملغية</span>
                            @endif
                        </dd>
                    </div>
                    @if($trainingSession->notes)
                    <div class="md:col-span-2">
                        <dt class="font-semibold text-gray-700">ملاحظات</dt>
                        <dd class="mt-1 text-gray-900">{{ $trainingSession->notes }}</dd>
                    </div>
                    @endif
                </dl>
            </div>

            <!-- Session Members -->
            <div class="bg-white shadow-xl sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">أعضاء الجلسة ({{ $trainingSession->members->count() }})</h3>
                @if($trainingSession->members->count())
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                        @foreach($trainingSession->members as $member)
                            <div class="flex items-center justify-between p-2 bg-gray-50 rounded-lg">
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                                        <span class="text-purple-600 text-xs font-bold">{{ mb_substr($member->first_name, 0, 1) }}</span>
                                    </div>
                                    <span class="text-sm text-gray-700">{{ $member->full_name }}</span>
                                </div>
                                @if($member->pivot->attended === 'yes')
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">حضر</span>
                                @elseif($member->pivot->attended === 'no')
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">غائب</span>
                                @else
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-600">معلّق</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-sm">لا يوجد أعضاء مسجّلون في هذه الجلسة</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
