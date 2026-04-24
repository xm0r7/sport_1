<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-bold text-gray-900">تسجيل موافقة طبية - {{ $member->full_name }}</h2>
            <a href="{{ route('admin.members.medical-consent.show', $member) }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">← العودة</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-xl sm:rounded-lg p-6">
                <form method="POST" action="{{ route('admin.members.medical-consent.store', $member) }}" class="space-y-6" x-data="{
                    hasMedical: {{ old('has_medical_conditions', $existing->has_medical_conditions ?? 0) ? 'true' : 'false' }},
                    hasAllergies: {{ old('has_allergies', $existing->has_allergies ?? 0) ? 'true' : 'false' }},
                    hasInjuries: {{ old('has_injuries', $existing->has_injuries ?? 0) ? 'true' : 'false' }},
                    hasMedications: {{ old('taking_medications', $existing->taking_medications ?? 0) ? 'true' : 'false' }}
                }">
                    @csrf

                    {{-- Medical Conditions --}}
                    <div class="border rounded-lg p-4">
                        <label class="flex items-center gap-2 font-semibold text-gray-700 mb-2">
                            <input type="hidden" name="has_medical_conditions" value="0">
                            <input type="checkbox" name="has_medical_conditions" value="1" x-model="hasMedical" class="rounded">
                            هل يعاني من أمراض مزمنة؟
                        </label>
                        <div x-show="hasMedical" x-cloak>
                            <textarea name="medical_conditions_details" rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-lg mt-2" placeholder="تفاصيل الأمراض...">{{ old('medical_conditions_details', $existing->medical_conditions_details ?? '') }}</textarea>
                        </div>
                    </div>

                    {{-- Allergies --}}
                    <div class="border rounded-lg p-4">
                        <label class="flex items-center gap-2 font-semibold text-gray-700 mb-2">
                            <input type="hidden" name="has_allergies" value="0">
                            <input type="checkbox" name="has_allergies" value="1" x-model="hasAllergies" class="rounded">
                            هل يعاني من حساسية؟
                        </label>
                        <div x-show="hasAllergies" x-cloak>
                            <textarea name="allergies_details" rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-lg mt-2" placeholder="تفاصيل الحساسية...">{{ old('allergies_details', $existing->allergies_details ?? '') }}</textarea>
                        </div>
                    </div>

                    {{-- Injuries --}}
                    <div class="border rounded-lg p-4">
                        <label class="flex items-center gap-2 font-semibold text-gray-700 mb-2">
                            <input type="hidden" name="has_injuries" value="0">
                            <input type="checkbox" name="has_injuries" value="1" x-model="hasInjuries" class="rounded">
                            هل لديه إصابات سابقة؟
                        </label>
                        <div x-show="hasInjuries" x-cloak>
                            <textarea name="injuries_details" rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-lg mt-2" placeholder="تفاصيل الإصابات...">{{ old('injuries_details', $existing->injuries_details ?? '') }}</textarea>
                        </div>
                    </div>

                    {{-- Medications --}}
                    <div class="border rounded-lg p-4">
                        <label class="flex items-center gap-2 font-semibold text-gray-700 mb-2">
                            <input type="hidden" name="taking_medications" value="0">
                            <input type="checkbox" name="taking_medications" value="1" x-model="hasMedications" class="rounded">
                            هل يتناول أدوية حالياً؟
                        </label>
                        <div x-show="hasMedications" x-cloak>
                            <textarea name="medications_details" rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-lg mt-2" placeholder="تفاصيل الأدوية...">{{ old('medications_details', $existing->medications_details ?? '') }}</textarea>
                        </div>
                    </div>

                    {{-- Emergency Contact --}}
                    <div class="border rounded-lg p-4">
                        <h4 class="font-semibold text-gray-700 mb-3">جهة اتصال طوارئ</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm text-gray-600 mb-1">الاسم</label>
                                <input type="text" name="emergency_contact_name" value="{{ old('emergency_contact_name', $existing->emergency_contact_name ?? '') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                            </div>
                            <div>
                                <label class="block text-sm text-gray-600 mb-1">رقم الهاتف</label>
                                <input type="text" name="emergency_contact_phone" value="{{ old('emergency_contact_phone', $existing->emergency_contact_phone ?? '') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                            </div>
                        </div>
                    </div>

                    {{-- Consent --}}
                    <div class="border rounded-lg p-4 bg-yellow-50">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-center">
                            <label class="flex items-center gap-2 font-semibold text-gray-700">
                                <input type="hidden" name="consent_given" value="0">
                                <input type="checkbox" name="consent_given" value="1" class="rounded" {{ old('consent_given', $existing->consent_given ?? false) ? 'checked' : '' }}>
                                العضو يوافق على الشروط والأحكام
                            </label>
                            <div>
                                <label class="block text-sm text-gray-600 mb-1">تاريخ الموافقة *</label>
                                <input type="date" name="consent_date" value="{{ old('consent_date', ($existing->consent_date ?? now())->format('Y-m-d')) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">ملاحظات</label>
                        <textarea id="notes" name="notes" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg">{{ old('notes', $existing->notes ?? '') }}</textarea>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition">حفظ الموافقة الطبية</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
