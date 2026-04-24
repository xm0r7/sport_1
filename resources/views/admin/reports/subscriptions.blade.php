<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">تقرير الاشتراكات</h2>
            <div class="flex items-center space-x-3 space-x-reverse">
                <a href="{{ route('admin.reports.members') }}" class="text-sm text-purple-600 hover:text-purple-800 font-medium">تقرير الأعضاء</a>
                <a href="{{ route('admin.reports.payments') }}" class="text-sm text-purple-600 hover:text-purple-800 font-medium">تقرير المدفوعات</a>
                <a href="{{ route('admin.reports.attendance') }}" class="text-sm text-purple-600 hover:text-purple-800 font-medium">تقرير الحضور</a>
                <a href="{{ route('admin.reports.coaches') }}" class="text-sm text-purple-600 hover:text-purple-800 font-medium">تقرير المدربين</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Filters -->
            <div class="bg-white shadow-xl sm:rounded-lg p-6">
                <form method="GET" action="{{ route('admin.reports.subscriptions') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="بحث بالعضو"
                        class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500"
                    >

                    <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                        <option value="">جميع الحالات</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>نشط</option>
                        <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>منتهي</option>
                        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>ملغي</option>
                    </select>

                    <x-primary-button type="submit">بحث</x-primary-button>

                    <a href="{{ route('admin.reports.subscriptions') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 text-center">إعادة تعيين</a>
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
                                <th class="px-6 py-3">نوع الاشتراك</th>
                                <th class="px-6 py-3">السعر النهائي</th>
                                <th class="px-6 py-3">المدفوع</th>
                                <th class="px-6 py-3">المتبقي</th>
                                <th class="px-6 py-3">تاريخ البدء</th>
                                <th class="px-6 py-3">تاريخ الانتهاء</th>
                                <th class="px-6 py-3">الحالة الفعلية</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($subscriptions as $sub)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 font-medium">{{ $sub->id }}</td>
                                    <td class="px-6 py-4">{{ $sub->member->full_name ?? '—' }}</td>
                                    <td class="px-6 py-4">{{ $sub->subscriptionType->name ?? '—' }}</td>
                                    <td class="px-6 py-4">{{ number_format($sub->final_price, 2) }}</td>
                                    <td class="px-6 py-4">{{ number_format($sub->total_paid, 2) }}</td>
                                    <td class="px-6 py-4">
                                        @if ($sub->remaining > 0)
                                            <span class="text-red-600 font-semibold">{{ number_format($sub->remaining, 2) }}</span>
                                        @else
                                            <span class="text-green-600 font-semibold">0.00</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">{{ $sub->start_date->format('Y-m-d') }}</td>
                                    <td class="px-6 py-4">{{ $sub->end_date->format('Y-m-d') }}</td>
                                    <td class="px-6 py-4">
                                        @php $effStatus = $sub->effective_status; @endphp
                                        @if ($effStatus === 'active')
                                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800">نشط</span>
                                        @elseif ($effStatus === 'expired')
                                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-red-100 text-red-800">منتهي</span>
                                        @elseif ($effStatus === 'cancelled')
                                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-800">ملغي</span>
                                        @else
                                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-yellow-100 text-yellow-800">{{ $effStatus }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="px-6 py-8 text-center text-gray-500">لا توجد نتائج</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-4">
                    {{ $subscriptions->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
