<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">{{ __('ui.admin_members.details_title') }}</h2>
                <p class="text-gray-600 mt-1">{{ $member->first_name }} {{ $member->last_name }}</p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('admin.members.edit', $member->id) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors duration-200">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    {{ __('ui.actions.edit') }}
                </a>
                <a href="{{ route('admin.members.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors duration-200">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    {{ __('ui.admin_members.back_to_list') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto space-y-6">
        <!-- Personal Information -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-6 flex items-center">
                <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                {{ __('ui.admin_members.personal_info') }}
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <span class="text-sm font-medium text-gray-500">{{ __('ui.admin_members.full_name') }}</span>
                    <p class="mt-1 text-gray-900">{{ $member->first_name }} {{ $member->last_name }}</p>
                </div>

                <div>
                    <span class="text-sm font-medium text-gray-500">{{ __('ui.users_page.email') }}</span>
                    <p class="mt-1 text-gray-900">{{ $member->email }}</p>
                </div>

                <div>
                    <span class="text-sm font-medium text-gray-500">{{ __('ui.employee_page.phone') }}</span>
                    <p class="mt-1 text-gray-900">{{ $member->phone ?? '—' }}</p>
                </div>

                <div>
                    <span class="text-sm font-medium text-gray-500">{{ __('ui.admin_members.gender') }}</span>
                    <p class="mt-1 text-gray-900">{{ $member->gender === 'male' ? __('ui.admin_members.male') : ($member->gender === 'female' ? __('ui.admin_members.female') : '—') }}</p>
                </div>

                <div>
                    <span class="text-sm font-medium text-gray-500">{{ __('ui.admin_members.date_of_birth') }}</span>
                    <p class="mt-1 text-gray-900">{{ $member->date_of_birth?->format('Y-m-d') ?? '—' }}</p>
                </div>

                <div>
                    <span class="text-sm font-medium text-gray-500">{{ __('ui.common.status') }}</span>
                    <p class="mt-1">
                        @php
                            $variant = match($member->status) {
                                'active' => 'success',
                                'suspended' => 'warning',
                                default => 'error',
                            };
                        @endphp
                        <x-badge :variant="$variant">{{ __('ui.statuses.' . $member->status) }}</x-badge>
                    </p>
                </div>

                <div class="md:col-span-2">
                    <span class="text-sm font-medium text-gray-500">{{ __('ui.admin_members.address') }}</span>
                    <p class="mt-1 text-gray-900">{{ $member->address ?? '—' }}</p>
                </div>
            </div>
        </div>

        <!-- Emergency Contact -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-6 flex items-center">
                <svg class="w-5 h-5 mr-2 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                </svg>
                {{ __('ui.admin_members.emergency_contact') }}
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <span class="text-sm font-medium text-gray-500">{{ __('ui.admin_members.contact_name') }}</span>
                    <p class="mt-1 text-gray-900">{{ $member->emergency_contact ?? '—' }}</p>
                </div>

                <div>
                    <span class="text-sm font-medium text-gray-500">{{ __('ui.admin_members.contact_phone') }}</span>
                    <p class="mt-1 text-gray-900">{{ $member->emergency_phone ?? '—' }}</p>
                </div>
            </div>
        </div>

        <!-- System Info -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-6">{{ __('ui.admin_members.system_info') }}</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <span class="text-sm font-medium text-gray-500">{{ __('ui.admin_members.member_id') }}</span>
                    <p class="mt-1 text-gray-900">{{ $member->id }}</p>
                </div>

                <div>
                    <span class="text-sm font-medium text-gray-500">{{ __('ui.admin_members.user_account') }}</span>
                    <p class="mt-1 text-gray-900">{{ $member->user?->name ?? __('ui.admin_members.no_linked_account') }}</p>
                </div>

                <div>
                    <span class="text-sm font-medium text-gray-500">{{ __('ui.employee_page.created_at') }}</span>
                    <p class="mt-1 text-gray-900">{{ $member->created_at->format('Y-m-d h:i A') }}</p>
                </div>

                <div>
                    <span class="text-sm font-medium text-gray-500">{{ __('ui.employee_page.updated_at') }}</span>
                    <p class="mt-1 text-gray-900">{{ $member->updated_at->format('Y-m-d h:i A') }}</p>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
                {{ __('ui.admin_members.quick_actions') }}
            </h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                <a href="{{ route('admin.members.documents.index', $member) }}" class="flex flex-col items-center p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition text-center">
                    <svg class="w-6 h-6 text-purple-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span class="text-sm font-medium text-purple-700">{{ __('ui.admin_members.documents') }}</span>
                </a>
                <a href="{{ route('admin.members.medical-consent.show', $member) }}" class="flex flex-col items-center p-4 bg-red-50 rounded-lg hover:bg-red-100 transition text-center">
                    <svg class="w-6 h-6 text-red-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    <span class="text-sm font-medium text-red-700">{{ __('ui.admin_members.medical_consent') }}</span>
                </a>
                <a href="{{ route('admin.members.progress', $member) }}" class="flex flex-col items-center p-4 bg-green-50 rounded-lg hover:bg-green-100 transition text-center">
                    <svg class="w-6 h-6 text-green-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                    <span class="text-sm font-medium text-green-700">{{ __('ui.admin_members.progress_report') }}</span>
                </a>
                <a href="{{ route('admin.members.edit', $member) }}" class="flex flex-col items-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition text-center">
                    <svg class="w-6 h-6 text-blue-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    <span class="text-sm font-medium text-blue-700">{{ __('ui.admin_members.edit_member') }}</span>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
