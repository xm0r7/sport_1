<x-coach-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">{{ __('ui.admin_members.details_title') }}</h2>
                <p class="text-gray-600 mt-1">{{ $member->full_name }}</p>
            </div>
            <a href="{{ route('coach.members.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors">
                {{ __('ui.coach_members.back_to_members') }}
            </a>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Member Info -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-gradient-to-r from-orange-600 to-amber-600 px-6 py-4">
                <h3 class="text-lg font-semibold text-white">{{ __('ui.coach_members.member_information') }}</h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <p class="text-sm text-gray-500">{{ __('ui.admin_members.full_name') }}</p>
                        <p class="text-sm font-medium text-gray-900">{{ $member->full_name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">{{ __('ui.users_page.email') }}</p>
                        <p class="text-sm font-medium text-gray-900">{{ $member->email }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">{{ __('ui.employee_page.phone') }}</p>
                        <p class="text-sm font-medium text-gray-900">{{ $member->phone ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">{{ __('ui.admin_members.gender') }}</p>
                        <p class="text-sm font-medium text-gray-900">{{ $member->gender === 'male' ? __('ui.admin_members.male') : ($member->gender === 'female' ? __('ui.admin_members.female') : '-') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">{{ __('ui.common.status') }}</p>
                        <span class="px-2 py-1 text-xs rounded-full font-medium {{ $member->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ __('ui.statuses.' . $member->status) }}
                        </span>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">{{ __('ui.admin_members.date_of_birth') }}</p>
                        <p class="text-sm font-medium text-gray-900">{{ $member->date_of_birth ? $member->date_of_birth->format('M d, Y') : '-' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Programs -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-gradient-to-r from-orange-600 to-amber-600 px-6 py-4">
                <h3 class="text-lg font-semibold text-white">{{ __('ui.coach_members.enrolled_programs') }}</h3>
            </div>
            <div class="p-6">
                @forelse($programs as $program)
                    <div class="flex items-center justify-between p-3 {{ !$loop->last ? 'border-b border-gray-100' : '' }}">
                        <div>
                            <p class="text-sm font-medium text-gray-900">{{ $program->name }}</p>
                            <p class="text-xs text-gray-500">{{ $program->start_date->format('M d, Y') }} - {{ $program->end_date->format('M d, Y') }}</p>
                        </div>
                        <span class="px-2 py-1 text-xs rounded-full font-medium
                            @if($program->status === 'active') bg-green-100 text-green-800
                            @elseif($program->status === 'completed') bg-blue-100 text-blue-800
                            @else bg-gray-100 text-gray-800 @endif">
                            {{ __('ui.statuses.' . $program->status) }}
                        </span>
                    </div>
                @empty
                    <p class="text-sm text-gray-500 text-center py-4">{{ __('ui.coach_members.no_programs') }}</p>
                @endforelse
            </div>
        </div>

        <!-- Sessions -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-gradient-to-r from-orange-600 to-amber-600 px-6 py-4">
                <h3 class="text-lg font-semibold text-white">{{ __('ui.coach_members.session_history') }}</h3>
            </div>
            <div class="p-6">
                @forelse($sessions as $session)
                    <div class="flex items-center justify-between p-3 {{ !$loop->last ? 'border-b border-gray-100' : '' }}">
                        <div>
                            <p class="text-sm font-medium text-gray-900">{{ $session->title }}</p>
                            <p class="text-xs text-gray-500">{{ $session->date->format('M d, Y') }} • {{ $session->start_time }} - {{ $session->end_time }}</p>
                        </div>
                        <div class="flex items-center space-x-2">
                            <span class="px-2 py-1 text-xs rounded-full font-medium
                                @if($session->pivot->attended === 'yes') bg-green-100 text-green-800
                                @elseif($session->pivot->attended === 'no') bg-red-100 text-red-800
                                @else bg-yellow-100 text-yellow-800 @endif">
                                {{ $session->pivot->attended === 'yes' ? __('ui.coach_sessions.present') : ($session->pivot->attended === 'no' ? __('ui.coach_sessions.absent') : __('ui.statuses.pending')) }}
                            </span>
                            <span class="px-2 py-1 text-xs rounded-full font-medium
                                @if($session->status === 'completed') bg-blue-100 text-blue-800
                                @elseif($session->status === 'cancelled') bg-red-100 text-red-800
                                @else bg-yellow-100 text-yellow-800 @endif">
                                {{ __('ui.statuses.' . $session->status) }}
                            </span>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-500 text-center py-4">{{ __('ui.coach_members.no_sessions') }}</p>
                @endforelse
            </div>
        </div>
        <!-- Quick Actions -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-gradient-to-r from-orange-600 to-amber-600 px-6 py-4">
                <h3 class="text-lg font-semibold text-white">{{ __('ui.coach_members.performance_tracking') }}</h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <a href="{{ route('coach.members.measurements.index', $member) }}" class="flex flex-col items-center p-4 bg-orange-50 rounded-lg hover:bg-orange-100 transition text-center">
                        <svg class="w-6 h-6 text-orange-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        <span class="text-sm font-medium text-orange-700">{{ __('ui.coach_members.body_measurements') }}</span>
                    </a>
                    <a href="{{ route('coach.members.goals.index', $member) }}" class="flex flex-col items-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition text-center">
                        <svg class="w-6 h-6 text-blue-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span class="text-sm font-medium text-blue-700">{{ __('ui.coach_members.training_goals') }}</span>
                    </a>
                    <a href="{{ route('coach.members.progress', $member) }}" class="flex flex-col items-center p-4 bg-green-50 rounded-lg hover:bg-green-100 transition text-center">
                        <svg class="w-6 h-6 text-green-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                        <span class="text-sm font-medium text-green-700">{{ __('ui.admin_members.progress_report') }}</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-coach-layout>
