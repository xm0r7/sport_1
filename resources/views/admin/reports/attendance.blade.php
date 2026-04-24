<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">تقرير الحضور</h2>
            <div class="flex items-center space-x-3 space-x-reverse">
                <a href="{{ route('admin.reports.members') }}" class="text-sm text-purple-600 hover:text-purple-800 font-medium">تقرير الأعضاء</a>
                <a href="{{ route('admin.reports.subscriptions') }}" class="text-sm text-purple-600 hover:text-purple-800 font-medium">تقرير الاشتراكات</a>
                <a href="{{ route('admin.reports.payments') }}" class="text-sm text-purple-600 hover:text-purple-800 font-medium">تقرير المدفوعات</a>
                <a href="{{ route('admin.reports.coaches') }}" class="text-sm text-purple-600 hover:text-purple-800 font-medium">تقرير المدربين</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Filters -->
            <div class="bg-white shadow-xl sm:rounded-lg p-6">
                <form method="GET" action="{{ route('admin.reports.attendance') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="بحث بالعضو"
                        class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500"
                    >

                    <input
                        type="date"
                        name="date_from"
                        value="{{ request('date_from') }}"
                        class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500"
                    >

                    <input
                        type="date"
                        name="date_to"
                        value="{{ request('date_to') }}"
                        class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500"
                    >

                    <div class="flex gap-2">
                        <x-primary-button type="submit">بحث</x-primary-button>
                        <a href="{{ route('admin.reports.attendance') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 text-center">إعادة تعيين</a>
                    </div>
                </form>
            </div>

            <!-- Table -->
            <div class="bg-white shadow-xl sm:rounded-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-right">
                        <thead class="bg-gray-50 text-gray-700 uppercase text-xs">
                            <tr>
                                <th class="px-6 py-3">#</th>
                                <th class="px-6 py-3">العضو</th>
                                <th class="px-6 py-3">التاريخ</th>
                                <th class="px-6 py-3">وقت الدخول</th>
                                <th class="px-6 py-3">وقت الخروج</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($attendances as $att)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 font-medium">{{ $att->id }}</td>
                                    <td class="px-6 py-4">{{ $att->member->full_name ?? '—' }}</td>
                                    <td class="px-6 py-4">{{ $att->date->format('Y-m-d') }}</td>
                                    <td class="px-6 py-4">{{ $att->check_in ? $att->check_in->format('H:i:s') : '—' }}</td>
                                    <td class="px-6 py-4">{{ $att->check_out ? $att->check_out->format('H:i:s') : '—' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">لا توجد نتائج</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-4">
                    {{ $attendances->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
