<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">طلبات الاسترداد</h2>
            <x-primary-button onclick="window.location.href='{{ route('admin.refunds.create') }}'">
                إنشاء طلب استرداد
            </x-primary-button>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <x-alert type="success">{{ session('success') }}</x-alert>
            @endif
            @if (session('error'))
                <x-alert type="error">{{ session('error') }}</x-alert>
            @endif

            <!-- Filters -->
            <div class="bg-white shadow-xl sm:rounded-lg p-6">
                <form method="GET" action="{{ route('admin.refunds.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <input type="text" name="keyword" value="{{ $filters['keyword'] ?? '' }}" placeholder="بحث بالعضو" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                    <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                        <option value="">جميع الحالات</option>
                        <option value="pending" {{ ($filters['status'] ?? '') === 'pending' ? 'selected' : '' }}>قيد الانتظار</option>
                        <option value="approved" {{ ($filters['status'] ?? '') === 'approved' ? 'selected' : '' }}>موافق عليه</option>
                        <option value="rejected" {{ ($filters['status'] ?? '') === 'rejected' ? 'selected' : '' }}>مرفوض</option>
                    </select>
                    <div class="flex gap-2">
                        <button type="submit" class="bg-gray-700 hover:bg-gray-800 text-white px-4 py-2 rounded-lg">بحث</button>
                        <a href="{{ route('admin.refunds.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-lg">إعادة</a>
                    </div>
                </form>
            </div>

            <!-- Table -->
            <div class="bg-white shadow-xl sm:rounded-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">#</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">العضو</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">الدفعة</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">المبلغ</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">السبب</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">الحالة</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($refunds as $refund)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $refund->id }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-900">{{ $refund->subscription->member->full_name ?? '—' }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-900">
                                        #{{ $refund->payment_id }} ({{ number_format($refund->payment->amount ?? 0, 2) }})
                                    </td>
                                    <td class="px-6 py-4 text-sm font-semibold text-red-600">{{ number_format($refund->amount, 2) }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-900 max-w-xs truncate">{{ $refund->reason }}</td>
                                    <td class="px-6 py-4 text-sm">
                                        @if($refund->status === 'pending')
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">قيد الانتظار</span>
                                        @elseif($refund->status === 'approved')
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">موافق عليه</span>
                                        @else
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">مرفوض</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-sm">
                                        @if($refund->status === 'pending')
                                            <div class="flex gap-2">
                                                <form method="POST" action="{{ route('admin.refunds.approve', $refund) }}" onsubmit="return confirm('هل تريد الموافقة على هذا الاسترداد؟')">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="text-green-600 hover:text-green-800 font-medium">موافقة</button>
                                                </form>
                                                <form method="POST" action="{{ route('admin.refunds.reject', $refund) }}" onsubmit="return confirm('هل تريد رفض هذا الاسترداد؟')" x-data>
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="text-red-600 hover:text-red-800 font-medium">رفض</button>
                                                </form>
                                            </div>
                                        @else
                                            <span class="text-gray-400 text-xs">
                                                {{ $refund->processedBy->name ?? '' }}
                                                @if($refund->processed_at)
                                                    - {{ $refund->processed_at->format('Y-m-d') }}
                                                @endif
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-8 text-center text-gray-500">لا توجد طلبات استرداد</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-6">
                    {{ $refunds->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
