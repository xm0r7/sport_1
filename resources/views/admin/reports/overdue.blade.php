<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">تقرير المستحقات المتأخرة</h2>
            <div class="flex items-center space-x-3 space-x-reverse">
                <a href="{{ route('admin.reports.payments') }}" class="text-sm text-purple-600 hover:text-purple-800 font-medium">تقرير المدفوعات</a>
                <a href="{{ route('admin.finance.dashboard') }}" class="text-sm text-purple-600 hover:text-purple-800 font-medium">لوحة الإيرادات</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="bg-white shadow sm:rounded-lg p-4 text-center">
                    <p class="text-sm text-gray-500">إجمالي المستحقات</p>
                    <p class="text-2xl font-bold text-red-600">{{ number_format($totalOverdue, 2) }}</p>
                </div>
                <div class="bg-white shadow sm:rounded-lg p-4 text-center">
                    <p class="text-sm text-gray-500">عدد الاشتراكات المتأخرة</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $overdueCount }}</p>
                </div>
                <div class="bg-white shadow sm:rounded-lg p-4 text-center">
                    <p class="text-sm text-gray-500">0-30 يوم</p>
                    <p class="text-2xl font-bold text-yellow-600">{{ $aging['0-30'] }}</p>
                </div>
                <div class="bg-white shadow sm:rounded-lg p-4 text-center">
                    <p class="text-sm text-gray-500">أكثر من 60 يوم</p>
                    <p class="text-2xl font-bold text-red-800">{{ $aging['60+'] }}</p>
                </div>
            </div>

            <!-- Filters -->
            <div class="bg-white shadow-xl sm:rounded-lg p-6">
                <form method="GET" action="{{ route('admin.reports.overdue') }}" class="flex gap-4 items-end">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">فترة التأخير</label>
                        <select name="aging" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                            <option value="">الكل</option>
                            <option value="0-30" {{ ($filters['aging'] ?? '') === '0-30' ? 'selected' : '' }}>0-30 يوم</option>
                            <option value="31-60" {{ ($filters['aging'] ?? '') === '31-60' ? 'selected' : '' }}>31-60 يوم</option>
                            <option value="60+" {{ ($filters['aging'] ?? '') === '60+' ? 'selected' : '' }}>أكثر من 60 يوم</option>
                        </select>
                    </div>
                    <button type="submit" class="bg-gray-700 hover:bg-gray-800 text-white px-4 py-2 rounded-lg">تصفية</button>
                    <a href="{{ route('admin.reports.overdue') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-lg">إعادة</a>
                </form>
            </div>

            <!-- Table -->
            <div class="bg-white shadow-xl sm:rounded-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">العضو</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">نوع الاشتراك</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">السعر النهائي</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">المدفوع</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">المتبقي</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">تاريخ الانتهاء</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">أيام التأخير</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($subscriptions as $sub)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 text-sm text-gray-900">{{ $sub->member->full_name ?? '—' }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-900">{{ $sub->subscriptionType->name ?? '—' }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-900">{{ number_format($sub->final_price, 2) }}</td>
                                    <td class="px-6 py-4 text-sm text-green-600 font-medium">{{ number_format($sub->total_paid, 2) }}</td>
                                    <td class="px-6 py-4 text-sm text-red-600 font-semibold">{{ number_format($sub->remaining, 2) }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-900">{{ optional($sub->end_date)->format('Y-m-d') }}</td>
                                    <td class="px-6 py-4 text-sm">
                                        @if($sub->overdue_days > 60)
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">{{ $sub->overdue_days }} يوم</span>
                                        @elseif($sub->overdue_days > 30)
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">{{ $sub->overdue_days }} يوم</span>
                                        @elseif($sub->overdue_days > 0)
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">{{ $sub->overdue_days }} يوم</span>
                                        @else
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">جاري</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-8 text-center text-gray-500">لا توجد مستحقات متأخرة</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
