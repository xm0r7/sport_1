<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">تقرير المدفوعات</h2>
            <div class="flex items-center space-x-3 space-x-reverse">
                <a href="{{ route('admin.reports.members') }}" class="text-sm text-purple-600 hover:text-purple-800 font-medium">تقرير الأعضاء</a>
                <a href="{{ route('admin.reports.subscriptions') }}" class="text-sm text-purple-600 hover:text-purple-800 font-medium">تقرير الاشتراكات</a>
                <a href="{{ route('admin.reports.attendance') }}" class="text-sm text-purple-600 hover:text-purple-800 font-medium">تقرير الحضور</a>
                <a href="{{ route('admin.reports.coaches') }}" class="text-sm text-purple-600 hover:text-purple-800 font-medium">تقرير المدربين</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Filters -->
            <div class="bg-white shadow-xl sm:rounded-lg p-6">
                <form method="GET" action="{{ route('admin.reports.payments') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="بحث بالعضو"
                        class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500"
                    >

                    <select name="payment_method" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                        <option value="">جميع طرق الدفع</option>
                        <option value="cash" {{ request('payment_method') === 'cash' ? 'selected' : '' }}>نقدي</option>
                        <option value="card" {{ request('payment_method') === 'card' ? 'selected' : '' }}>بطاقة</option>
                        <option value="transfer" {{ request('payment_method') === 'transfer' ? 'selected' : '' }}>تحويل</option>
                    </select>

                    <input
                        type="date"
                        name="date_from"
                        value="{{ request('date_from') }}"
                        class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500"
                        placeholder="من تاريخ"
                    >

                    <input
                        type="date"
                        name="date_to"
                        value="{{ request('date_to') }}"
                        class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500"
                        placeholder="إلى تاريخ"
                    >

                    <div class="flex gap-2">
                        <x-primary-button type="submit">بحث</x-primary-button>
                        <a href="{{ route('admin.reports.payments') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 text-center">إعادة تعيين</a>
                    </div>
                </form>
            </div>

            <!-- Summary -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="bg-white shadow sm:rounded-lg p-4 text-center">
                    <p class="text-sm text-gray-500">عدد المدفوعات</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $payments->total() }}</p>
                </div>
                <div class="bg-white shadow sm:rounded-lg p-4 text-center">
                    <p class="text-sm text-gray-500">إجمالي المبالغ</p>
                    <p class="text-2xl font-bold text-green-600">{{ number_format($totalAmount, 2) }}</p>
                </div>
            </div>

            <!-- Table -->
            <div class="bg-white shadow-xl sm:rounded-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-right">
                        <thead class="bg-gray-50 text-gray-700 uppercase text-xs">
                            <tr>
                                <th class="px-6 py-3">#</th>
                                <th class="px-6 py-3">العضو</th>
                                <th class="px-6 py-3">الاشتراك</th>
                                <th class="px-6 py-3">المبلغ</th>
                                <th class="px-6 py-3">طريقة الدفع</th>
                                <th class="px-6 py-3">تاريخ الدفع</th>
                                <th class="px-6 py-3">رقم الإيصال</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($payments as $payment)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 font-medium">{{ $payment->id }}</td>
                                    <td class="px-6 py-4">{{ $payment->subscription->member->full_name ?? '—' }}</td>
                                    <td class="px-6 py-4">{{ $payment->subscription->subscriptionType->name ?? '—' }}</td>
                                    <td class="px-6 py-4 font-semibold">{{ number_format($payment->amount, 2) }}</td>
                                    <td class="px-6 py-4">
                                        @if ($payment->payment_method === 'cash')
                                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800">نقدي</span>
                                        @elseif ($payment->payment_method === 'card')
                                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-800">بطاقة</span>
                                        @else
                                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-yellow-100 text-yellow-800">تحويل</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">{{ $payment->payment_date->format('Y-m-d') }}</td>
                                    <td class="px-6 py-4">{{ $payment->receipt_number ?? '—' }}</td>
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
                    {{ $payments->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
