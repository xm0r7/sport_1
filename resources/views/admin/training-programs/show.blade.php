<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">تفاصيل البرنامج التدريبي</h2>
            <div class="flex gap-2">
                <a href="{{ route('admin.training-programs.edit', $trainingProgram) }}" class="bg-indigo-500 hover:bg-indigo-600 text-white px-4 py-2 rounded-lg">تعديل</a>
                <a href="{{ route('admin.training-programs.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">العودة</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Program Details -->
            <div class="bg-white shadow-xl sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">معلومات البرنامج</h3>
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">
                    <div>
                        <dt class="font-semibold text-gray-700">اسم البرنامج</dt>
                        <dd class="mt-1 text-gray-900">{{ $trainingProgram->name }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-gray-700">المدرب</dt>
                        <dd class="mt-1 text-gray-900">{{ $trainingProgram->coach?->full_name ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-gray-700">تاريخ البداية</dt>
                        <dd class="mt-1 text-gray-900">{{ optional($trainingProgram->start_date)->format('Y-m-d') }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-gray-700">تاريخ النهاية</dt>
                        <dd class="mt-1 text-gray-900">{{ optional($trainingProgram->end_date)->format('Y-m-d') }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-gray-700">السعة القصوى</dt>
                        <dd class="mt-1 text-gray-900">{{ $trainingProgram->max_members ?? 'غير محدد' }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-gray-700">الحالة</dt>
                        <dd class="mt-1">
                            @if($trainingProgram->status === 'active')
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">نشط</span>
                            @elseif($trainingProgram->status === 'completed')
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">مكتمل</span>
                            @else
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">ملغي</span>
                            @endif
                        </dd>
                    </div>
                    @if($trainingProgram->description)
                    <div class="md:col-span-2">
                        <dt class="font-semibold text-gray-700">الوصف</dt>
                        <dd class="mt-1 text-gray-900">{{ $trainingProgram->description }}</dd>
                    </div>
                    @endif
                </dl>
            </div>

            <!-- Members -->
            <div class="bg-white shadow-xl sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">الأعضاء المشتركون ({{ $trainingProgram->members->count() }})</h3>
                @if($trainingProgram->members->count())
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                        @foreach($trainingProgram->members as $member)
                            <div class="flex items-center gap-2 p-2 bg-gray-50 rounded-lg">
                                <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                                    <span class="text-purple-600 text-xs font-bold">{{ mb_substr($member->first_name, 0, 1) }}</span>
                                </div>
                                <span class="text-sm text-gray-700">{{ $member->full_name }}</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-sm">لا يوجد أعضاء مشتركون في هذا البرنامج</p>
                @endif
            </div>

            <!-- Sessions -->
            <div class="bg-white shadow-xl sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">الجلسات التدريبية ({{ $trainingProgram->sessions->count() }})</h3>
                @if($trainingProgram->sessions->count())
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-right text-xs font-medium text-gray-500">العنوان</th>
                                <th class="px-4 py-2 text-right text-xs font-medium text-gray-500">المدرب</th>
                                <th class="px-4 py-2 text-right text-xs font-medium text-gray-500">التاريخ</th>
                                <th class="px-4 py-2 text-right text-xs font-medium text-gray-500">الوقت</th>
                                <th class="px-4 py-2 text-right text-xs font-medium text-gray-500">الحالة</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($trainingProgram->sessions as $session)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-2 text-sm text-gray-900">{{ $session->title }}</td>
                                    <td class="px-4 py-2 text-sm text-gray-900">{{ $session->coach?->full_name ?? '—' }}</td>
                                    <td class="px-4 py-2 text-sm text-gray-900">{{ optional($session->date)->format('Y-m-d') }}</td>
                                    <td class="px-4 py-2 text-sm text-gray-900">{{ $session->start_time }} - {{ $session->end_time }}</td>
                                    <td class="px-4 py-2 text-sm">
                                        @if($session->status === 'scheduled')
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">مجدولة</span>
                                        @elseif($session->status === 'completed')
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">مكتملة</span>
                                        @else
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">ملغية</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="text-gray-500 text-sm">لا توجد جلسات تدريبية لهذا البرنامج</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
