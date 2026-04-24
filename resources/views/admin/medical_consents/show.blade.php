<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-bold text-gray-900">الموافقة الطبية - {{ $member->full_name }}</h2>
            <div class="flex gap-2">
                @if($consent)
                <a href="{{ route('admin.members.medical-consent.create', $member) }}" class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition text-sm">تحديث</a>
                @endif
                <a href="{{ route('admin.members.show', $member) }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition text-sm">← العودة</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">{{ session('success') }}</div>
            @endif

            @if($consent)
            <div class="bg-white shadow-xl sm:rounded-lg p-6 space-y-6">
                <div class="flex items-center justify-between border-b pb-4">
                    <h3 class="text-lg font-bold text-gray-800">بيانات الموافقة</h3>
                    <div class="text-sm text-gray-500">
                        سجّلها: {{ $consent->recorder?->name ?? '—' }} |
                        تاريخ الموافقة: {{ $consent->consent_date?->format('Y-m-d') }}
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Medical Conditions --}}
                    <div class="p-4 rounded-lg {{ $consent->has_medical_conditions ? 'bg-red-50 border border-red-200' : 'bg-green-50 border border-green-200' }}">
                        <div class="font-semibold {{ $consent->has_medical_conditions ? 'text-red-700' : 'text-green-700' }}">
                            أمراض مزمنة: {{ $consent->has_medical_conditions ? 'نعم' : 'لا' }}
                        </div>
                        @if($consent->has_medical_conditions && $consent->medical_conditions_details)
                        <p class="text-sm text-gray-600 mt-1">{{ $consent->medical_conditions_details }}</p>
                        @endif
                    </div>

                    {{-- Allergies --}}
                    <div class="p-4 rounded-lg {{ $consent->has_allergies ? 'bg-red-50 border border-red-200' : 'bg-green-50 border border-green-200' }}">
                        <div class="font-semibold {{ $consent->has_allergies ? 'text-red-700' : 'text-green-700' }}">
                            حساسية: {{ $consent->has_allergies ? 'نعم' : 'لا' }}
                        </div>
                        @if($consent->has_allergies && $consent->allergies_details)
                        <p class="text-sm text-gray-600 mt-1">{{ $consent->allergies_details }}</p>
                        @endif
                    </div>

                    {{-- Injuries --}}
                    <div class="p-4 rounded-lg {{ $consent->has_injuries ? 'bg-red-50 border border-red-200' : 'bg-green-50 border border-green-200' }}">
                        <div class="font-semibold {{ $consent->has_injuries ? 'text-red-700' : 'text-green-700' }}">
                            إصابات سابقة: {{ $consent->has_injuries ? 'نعم' : 'لا' }}
                        </div>
                        @if($consent->has_injuries && $consent->injuries_details)
                        <p class="text-sm text-gray-600 mt-1">{{ $consent->injuries_details }}</p>
                        @endif
                    </div>

                    {{-- Medications --}}
                    <div class="p-4 rounded-lg {{ $consent->taking_medications ? 'bg-yellow-50 border border-yellow-200' : 'bg-green-50 border border-green-200' }}">
                        <div class="font-semibold {{ $consent->taking_medications ? 'text-yellow-700' : 'text-green-700' }}">
                            أدوية حالية: {{ $consent->taking_medications ? 'نعم' : 'لا' }}
                        </div>
                        @if($consent->taking_medications && $consent->medications_details)
                        <p class="text-sm text-gray-600 mt-1">{{ $consent->medications_details }}</p>
                        @endif
                    </div>
                </div>

                {{-- Emergency Contact --}}
                @if($consent->emergency_contact_name || $consent->emergency_contact_phone)
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <div class="font-semibold text-blue-700 mb-1">جهة اتصال طوارئ</div>
                    <p class="text-sm text-gray-700">
                        {{ $consent->emergency_contact_name ?? '—' }}
                        @if($consent->emergency_contact_phone)
                            — {{ $consent->emergency_contact_phone }}
                        @endif
                    </p>
                </div>
                @endif

                {{-- Consent Status --}}
                <div class="flex items-center gap-2 p-4 rounded-lg {{ $consent->consent_given ? 'bg-green-50 border border-green-200' : 'bg-red-50 border border-red-200' }}">
                    <span class="text-2xl">{{ $consent->consent_given ? '✓' : '✗' }}</span>
                    <span class="font-bold {{ $consent->consent_given ? 'text-green-700' : 'text-red-700' }}">
                        {{ $consent->consent_given ? 'العضو وافق على الشروط والأحكام' : 'لم يتم الحصول على الموافقة' }}
                    </span>
                </div>

                @if($consent->notes)
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="font-semibold text-gray-700 mb-1">ملاحظات</div>
                    <p class="text-sm text-gray-600">{{ $consent->notes }}</p>
                </div>
                @endif
            </div>
            @else
            <div class="bg-white shadow-xl sm:rounded-lg p-12 text-center">
                <div class="text-gray-400 text-lg mb-4">لا توجد موافقة طبية مسجّلة لهذا العضو.</div>
                <a href="{{ route('admin.members.medical-consent.create', $member) }}" class="px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition">تسجيل موافقة طبية</a>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
