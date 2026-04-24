<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">لوحة الإيرادات المالية</h2>
            <div class="flex items-center space-x-3 space-x-reverse">
                <a href="{{ route('admin.reports.overdue') }}" class="text-sm text-purple-600 hover:text-purple-800 font-medium">المستحقات المتأخرة</a>
                <a href="{{ route('admin.reports.payments') }}" class="text-sm text-purple-600 hover:text-purple-800 font-medium">تقرير المدفوعات</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Year Filter -->
            <div class="bg-white shadow-xl sm:rounded-lg p-6">
                <form method="GET" action="{{ route('admin.finance.dashboard') }}" class="flex gap-4 items-end">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">السنة</label>
                        <select name="year" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                            @foreach ($availableYears as $y)
                                <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="bg-gray-700 hover:bg-gray-800 text-white px-4 py-2 rounded-lg">عرض</button>
                </form>
            </div>

            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="bg-white shadow sm:rounded-lg p-5 text-center border-t-4 border-green-500">
                    <p class="text-sm text-gray-500">إجمالي الإيرادات</p>
                    <p class="text-2xl font-bold text-green-600">{{ number_format($totalRevenue, 2) }}</p>
                </div>
                <div class="bg-white shadow sm:rounded-lg p-5 text-center border-t-4 border-red-500">
                    <p class="text-sm text-gray-500">إجمالي المستردات</p>
                    <p class="text-2xl font-bold text-red-600">{{ number_format($totalRefunds, 2) }}</p>
                </div>
                <div class="bg-white shadow sm:rounded-lg p-5 text-center border-t-4 border-blue-500">
                    <p class="text-sm text-gray-500">صافي الإيرادات</p>
                    <p class="text-2xl font-bold text-blue-600">{{ number_format($netRevenue, 2) }}</p>
                </div>
                <div class="bg-white shadow sm:rounded-lg p-5 text-center border-t-4 border-purple-500">
                    <p class="text-sm text-gray-500">الاشتراكات النشطة</p>
                    <p class="text-2xl font-bold text-purple-600">{{ $activeSubscriptions }}</p>
                    @if($growthPercentage !== null)
                        <p class="text-xs mt-1 {{ $growthPercentage >= 0 ? 'text-green-600' : 'text-red-600' }}">
                            {{ $growthPercentage >= 0 ? '+' : '' }}{{ $growthPercentage }}% مقارنة بالعام السابق
                        </p>
                    @endif
                </div>
            </div>

            <!-- Monthly Revenue Chart -->
            <div class="bg-white shadow-xl sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">الإيرادات الشهرية — {{ $year }}</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                @php
                                    $months = ['يناير','فبراير','مارس','أبريل','مايو','يونيو','يوليو','أغسطس','سبتمبر','أكتوبر','نوفمبر','ديسمبر'];
                                @endphp
                                <th class="px-4 py-2 text-right text-xs font-medium text-gray-500">الشهر</th>
                                <th class="px-4 py-2 text-right text-xs font-medium text-gray-500">الإيرادات</th>
                                <th class="px-4 py-2 text-right text-xs font-medium text-gray-500">المستردات</th>
                                <th class="px-4 py-2 text-right text-xs font-medium text-gray-500">الصافي</th>
                                <th class="px-4 py-2 text-right text-xs font-medium text-gray-500">الرسم البياني</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @php $maxRevenue = max(array_values($revenueByMonth)) ?: 1; @endphp
                            @for ($m = 1; $m <= 12; $m++)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 font-medium">{{ $months[$m - 1] }}</td>
                                    <td class="px-4 py-3 text-green-600">{{ number_format($revenueByMonth[$m], 2) }}</td>
                                    <td class="px-4 py-3 text-red-600">{{ number_format($refundsByMonth[$m], 2) }}</td>
                                    <td class="px-4 py-3 font-semibold">{{ number_format($revenueByMonth[$m] - $refundsByMonth[$m], 2) }}</td>
                                    <td class="px-4 py-3">
                                        <div class="w-full bg-gray-200 rounded-full h-4">
                                            <div class="bg-green-500 h-4 rounded-full" style="width: {{ ($revenueByMonth[$m] / $maxRevenue) * 100 }}%"></div>
                                        </div>
                                    </td>
                                </tr>
                            @endfor
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Revenue Breakdowns -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- By Payment Method -->
                <div class="bg-white shadow-xl sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">الإيرادات حسب طريقة الدفع</h3>
                    @forelse($revenueByMethod as $method => $total)
                        <div class="flex justify-between items-center py-2 border-b border-gray-100">
                            <span class="text-sm text-gray-700">
                                @if($method === 'cash') نقدي
                                @elseif($method === 'card') بطاقة
                                @elseif($method === 'transfer') تحويل
                                @else {{ $method }}
                                @endif
                            </span>
                            <span class="font-semibold text-sm">{{ number_format($total, 2) }}</span>
                        </div>
                    @empty
                        <p class="text-gray-500 text-sm">لا توجد بيانات</p>
                    @endforelse
                </div>

                <!-- By Subscription Type -->
                <div class="bg-white shadow-xl sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">الإيرادات حسب نوع الاشتراك</h3>
                    @forelse($revenueByType as $typeName => $total)
                        <div class="flex justify-between items-center py-2 border-b border-gray-100">
                            <span class="text-sm text-gray-700">{{ $typeName }}</span>
                            <span class="font-semibold text-sm">{{ number_format($total, 2) }}</span>
                        </div>
                    @empty
                        <p class="text-gray-500 text-sm">لا توجد بيانات</p>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
