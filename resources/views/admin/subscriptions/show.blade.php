<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">تفاصيل الاشتراك #{{ $subscription->id }}</h2>
            <div class="flex gap-2">
                <a href="{{ route('admin.subscriptions.contract', $subscription) }}" target="_blank" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">🖨️ عقد</a>
                <a href="{{ route('admin.subscriptions.edit', $subscription) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">تعديل</a>
                <a href="{{ route('admin.subscriptions.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">العودة</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-xl sm:rounded-lg p-6">
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
                    <div>
                        <dt class="font-semibold text-gray-700">العضو</dt>
                        <dd class="mt-1 text-gray-900">{{ $subscription->member?->full_name ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-gray-700">البريد</dt>
                        <dd class="mt-1 text-gray-900">{{ $subscription->member?->email ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-gray-700">نوع الاشتراك</dt>
                        <dd class="mt-1 text-gray-900">{{ $subscription->subscriptionType?->name ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-gray-700">الحالة</dt>
                        <dd class="mt-1">
                            @if($subscription->effective_status === 'active')
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">نشط</span>
                            @elseif($subscription->effective_status === 'expired')
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">منتهي</span>
                            @else
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">ملغي</span>
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-gray-700">تاريخ البداية</dt>
                        <dd class="mt-1 text-gray-900">{{ optional($subscription->start_date)->format('Y-m-d') }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-gray-700">تاريخ النهاية</dt>
                        <dd class="mt-1 text-gray-900">{{ optional($subscription->end_date)->format('Y-m-d') }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-gray-700">السعر النهائي</dt>
                        <dd class="mt-1 text-gray-900">{{ number_format((float)$subscription->final_price, 2) }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-gray-700">مجموع المدفوع</dt>
                        <dd class="mt-1 text-gray-900">{{ number_format($subscription->total_paid, 2) }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-gray-700">المتبقي</dt>
                        <dd class="mt-1 {{ $subscription->remaining > 0 ? 'text-red-600 font-bold' : 'text-green-600 font-bold' }}">{{ number_format($subscription->remaining, 2) }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-gray-700">تاريخ الإنشاء</dt>
                        <dd class="mt-1 text-gray-900">{{ $subscription->created_at?->format('Y-m-d H:i') }}</dd>
                    </div>
                </dl>

                <div class="mt-6 border-t border-gray-200 pt-4">
                    <h3 class="font-semibold text-gray-700 mb-2">ملاحظات</h3>
                    <p class="text-gray-900 whitespace-pre-line">{{ $subscription->notes ?: 'لا توجد ملاحظات' }}</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
