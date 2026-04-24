<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">تفاصيل الخطأ #{{ $systemErrorLog->id }}</h1>
                <p class="text-sm text-gray-600 mt-1">{{ $systemErrorLog->occurred_at->format('d/m/Y h:i:s A') }}</p>
            </div>
            <a href="{{ route('admin.system-errors.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg transition-colors duration-200 text-sm">
                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                رجوع
            </a>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Error Info -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-gradient-to-r from-red-600 to-orange-600 px-6 py-4">
                <h2 class="text-lg font-semibold text-white">معلومات الخطأ</h2>
            </div>
            <div class="p-6 space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <span class="text-sm font-medium text-gray-500">المستوى:</span>
                        <span class="mr-2 text-sm text-gray-900">{{ $systemErrorLog->level }}</span>
                    </div>
                    <div>
                        <span class="text-sm font-medium text-gray-500">التاريخ:</span>
                        <span class="mr-2 text-sm text-gray-900">{{ $systemErrorLog->occurred_at->format('d/m/Y h:i:s A') }}</span>
                    </div>
                    <div>
                        <span class="text-sm font-medium text-gray-500">الملف:</span>
                        <span class="mr-2 text-sm text-gray-900">{{ $systemErrorLog->file ?? '—' }}</span>
                    </div>
                    <div>
                        <span class="text-sm font-medium text-gray-500">السطر:</span>
                        <span class="mr-2 text-sm text-gray-900">{{ $systemErrorLog->line ?? '—' }}</span>
                    </div>
                    <div>
                        <span class="text-sm font-medium text-gray-500">URL:</span>
                        <span class="mr-2 text-sm text-gray-900">{{ $systemErrorLog->url ?? '—' }}</span>
                    </div>
                    <div>
                        <span class="text-sm font-medium text-gray-500">Method:</span>
                        <span class="mr-2 text-sm text-gray-900">{{ $systemErrorLog->method ?? '—' }}</span>
                    </div>
                    <div>
                        <span class="text-sm font-medium text-gray-500">IP:</span>
                        <span class="mr-2 text-sm text-gray-900">{{ $systemErrorLog->ip_address ?? '—' }}</span>
                    </div>
                    <div>
                        <span class="text-sm font-medium text-gray-500">المستخدم:</span>
                        <span class="mr-2 text-sm text-gray-900">{{ $systemErrorLog->user?->name ?? 'غير مسجل' }}</span>
                    </div>
                </div>

                <div>
                    <span class="text-sm font-medium text-gray-500">رسالة الخطأ:</span>
                    <div class="mt-1 p-4 bg-red-50 rounded-lg border border-red-200">
                        <p class="text-sm text-red-800 break-words">{{ $systemErrorLog->message }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stack Trace -->
        @if($systemErrorLog->trace)
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-gradient-to-r from-gray-700 to-gray-900 px-6 py-4">
                <h2 class="text-lg font-semibold text-white">Stack Trace</h2>
            </div>
            <div class="p-6">
                <pre class="p-4 bg-gray-900 text-green-400 rounded-lg text-xs overflow-x-auto max-h-96 overflow-y-auto" dir="ltr">{{ $systemErrorLog->trace }}</pre>
            </div>
        </div>
        @endif
    </div>
</x-app-layout>
