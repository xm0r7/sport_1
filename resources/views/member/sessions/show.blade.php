<x-member-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">{{ $session->title }}</h2>
                <p class="text-gray-600 mt-1">{{ __('ui.coach_sessions.details_subtitle') }}</p>
            </div>
            <a href="{{ route('member.sessions.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm font-medium transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                {{ __('ui.actions.back') }}
            </a>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto space-y-6">
        <!-- Session Info -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-gradient-to-r from-cyan-600 to-blue-600 px-6 py-4">
                <h3 class="text-lg font-semibold text-white">{{ __('ui.coach_sessions.session_information') }}</h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div>
                        <p class="text-xs text-gray-500 mb-1">{{ __('ui.training_sessions_page.title_label') }}</p>
                        <p class="text-sm font-semibold text-gray-900">{{ $session->title }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 mb-1">{{ __('ui.common.program') }}</p>
                        <p class="text-sm font-semibold text-gray-900">{{ $session->trainingProgram->name ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 mb-1">{{ __('ui.common.coach') }}</p>
                        <p class="text-sm font-semibold text-gray-900">{{ $session->coach->full_name ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 mb-1">{{ __('ui.common.date') }}</p>
                        <p class="text-sm font-semibold text-gray-900">{{ $session->date->format('M d, Y') }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 mb-1">{{ __('ui.training_sessions_page.time') }}</p>
                        <p class="text-sm font-semibold text-gray-900">{{ $session->start_time }} - {{ $session->end_time }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 mb-1">{{ __('ui.common.status') }}</p>
                        <span class="px-2 py-1 text-xs rounded-full font-medium
                            @if($session->status === 'completed') bg-green-100 text-green-800
                            @elseif($session->status === 'cancelled') bg-red-100 text-red-800
                            @else bg-yellow-100 text-yellow-800 @endif">
                            {{ __('ui.statuses.' . $session->status) }}
                        </span>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 mb-1">{{ __('ui.member_sessions.your_attendance') }}</p>
                        <span class="px-2 py-1 text-xs rounded-full font-medium
                            @if($attendanceStatus === 'yes') bg-green-100 text-green-800
                            @elseif($attendanceStatus === 'no') bg-red-100 text-red-800
                            @else bg-gray-100 text-gray-800 @endif">
                            {{ $attendanceStatus === 'yes' ? __('ui.coach_sessions.present') : ($attendanceStatus === 'no' ? __('ui.coach_sessions.absent') : __('ui.statuses.pending')) }}
                        </span>
                    </div>
                    @if($session->notes)
                    <div class="md:col-span-3">
                        <p class="text-xs text-gray-500 mb-1">{{ __('ui.coach_sessions.notes') }}</p>
                        <p class="text-sm text-gray-700">{{ $session->notes }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-member-layout>
