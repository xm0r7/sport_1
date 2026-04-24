<x-employee-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">{{ __('Member Details') }}</h2>
                <p class="text-gray-600 mt-1">{{ $member->first_name }} {{ $member->last_name }}</p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('employee.members.edit', $member->id) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors duration-200">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    {{ __('Edit') }}
                </a>
                <a href="{{ route('employee.members.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors duration-200">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    {{ __('Back to List') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto space-y-6">
        <!-- Personal Information -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-6 flex items-center">
                <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                {{ __('Personal Information') }}
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <span class="text-sm font-medium text-gray-500">{{ __('Full Name') }}</span>
                    <p class="mt-1 text-gray-900">{{ $member->first_name }} {{ $member->last_name }}</p>
                </div>
                <div>
                    <span class="text-sm font-medium text-gray-500">{{ __('Email') }}</span>
                    <p class="mt-1 text-gray-900">{{ $member->email }}</p>
                </div>
                <div>
                    <span class="text-sm font-medium text-gray-500">{{ __('Phone') }}</span>
                    <p class="mt-1 text-gray-900">{{ $member->phone ?? '—' }}</p>
                </div>
                <div>
                    <span class="text-sm font-medium text-gray-500">{{ __('Gender') }}</span>
                    <p class="mt-1 text-gray-900">{{ $member->gender === 'male' ? __('ui.admin_members.male') : ($member->gender === 'female' ? __('ui.admin_members.female') : '—') }}</p>
                </div>
                <div>
                    <span class="text-sm font-medium text-gray-500">{{ __('Date of Birth') }}</span>
                    <p class="mt-1 text-gray-900">{{ $member->date_of_birth?->format('Y-m-d') ?? '—' }}</p>
                </div>
                <div>
                    <span class="text-sm font-medium text-gray-500">{{ __('Status') }}</span>
                    <p class="mt-1">
                        <x-badge :variant="$member->status === 'active' ? 'success' : 'error'">{{ $member->status === 'active' ? __('ui.statuses.active') : __('ui.statuses.inactive') }}</x-badge>
                    </p>
                </div>
                <div class="md:col-span-2">
                    <span class="text-sm font-medium text-gray-500">{{ __('Address') }}</span>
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
                {{ __('Emergency Contact') }}
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <span class="text-sm font-medium text-gray-500">{{ __('Contact Name') }}</span>
                    <p class="mt-1 text-gray-900">{{ $member->emergency_contact ?? '—' }}</p>
                </div>
                <div>
                    <span class="text-sm font-medium text-gray-500">{{ __('Contact Phone') }}</span>
                    <p class="mt-1 text-gray-900">{{ $member->emergency_phone ?? '—' }}</p>
                </div>
            </div>
        </div>

        <!-- System Info -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-6">{{ __('System Information') }}</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <span class="text-sm font-medium text-gray-500">{{ __('Member ID') }}</span>
                    <p class="mt-1 text-gray-900">{{ $member->id }}</p>
                </div>
                <div>
                    <span class="text-sm font-medium text-gray-500">{{ __('User Account') }}</span>
                    <p class="mt-1 text-gray-900">{{ $member->user?->name ?? __('No linked account') }}</p>
                </div>
                <div>
                    <span class="text-sm font-medium text-gray-500">{{ __('Created At') }}</span>
                    <p class="mt-1 text-gray-900">{{ $member->created_at->format('Y-m-d h:i A') }}</p>
                </div>
                <div>
                    <span class="text-sm font-medium text-gray-500">{{ __('Last Updated') }}</span>
                    <p class="mt-1 text-gray-900">{{ $member->updated_at->format('Y-m-d h:i A') }}</p>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('Quick Actions') }}</h3>
            <div class="flex gap-3">
                <a href="{{ route('employee.members.documents.index', $member) }}" class="flex items-center gap-2 px-4 py-2 bg-green-50 text-green-700 rounded-lg hover:bg-green-100 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    {{ __('Documents') }}
                </a>
            </div>
        </div>
    </div>
</x-employee-layout>
