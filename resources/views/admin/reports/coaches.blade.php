<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">تقرير المدربين</h2>
            <div class="flex items-center space-x-3 space-x-reverse">
                <a href="{{ route('admin.reports.members') }}" class="text-sm text-purple-600 hover:text-purple-800 font-medium">تقرير الأعضاء</a>
                <a href="{{ route('admin.reports.subscriptions') }}" class="text-sm text-purple-600 hover:text-purple-800 font-medium">تقرير الاشتراكات</a>
                <a href="{{ route('admin.reports.payments') }}" class="text-sm text-purple-600 hover:text-purple-800 font-medium">تقرير المدفوعات</a>
                <a href="{{ route('admin.reports.attendance') }}" class="text-sm text-purple-600 hover:text-purple-800 font-medium">تقرير الحضور</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Filters -->
            <div class="bg-white shadow-xl sm:rounded-lg p-6">
                <form method="GET" action="{{ route('admin.reports.coaches') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="بحث بالاسم"
                        class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500"
                    >

                    <x-primary-button type="submit">بحث</x-primary-button>

                    <a href="{{ route('admin.reports.coaches') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 text-center">إعادة تعيين</a>
                </form>
            </div>

            <!-- Table -->
            <div class="bg-white shadow-xl sm:rounded-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-right">
                        <thead class="bg-gray-50 text-gray-700 uppercase text-xs">
                            <tr>
                                <th class="px-6 py-3">#</th>
                                <th class="px-6 py-3">المدرب</th>
                                <th class="px-6 py-3">الإيميل</th>
                                <th class="px-6 py-3">التخصص</th>
                                <th class="px-6 py-3">الحالة</th>
                                <th class="px-6 py-3">عدد البرامج</th>
                                <th class="px-6 py-3">عدد الجلسات</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($coaches as $coach)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 font-medium">{{ $coach->id }}</td>
                                    <td class="px-6 py-4">{{ $coach->full_name }}</td>
                                    <td class="px-6 py-4">{{ $coach->email }}</td>
                                    <td class="px-6 py-4">{{ $coach->specialty ?? '—' }}</td>
                                    <td class="px-6 py-4">
                                        @if ($coach->status === 'active')
                                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800">نشط</span>
                                        @else
                                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-red-100 text-red-800">غير نشط</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-2 py-1 text-xs font-medium rounded-full bg-purple-100 text-purple-800">{{ $coach->training_programs_count }}</span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-2 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-800">{{ $coach->training_sessions_count }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-8 text-center text-gray-500">لا توجد نتائج</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-4">
                    {{ $coaches->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
