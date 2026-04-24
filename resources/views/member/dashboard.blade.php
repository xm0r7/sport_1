<x-member-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">{{ __('dashboard.member.title') }}</h2>
                <p class="text-gray-600 mt-1">{{ __('dashboard.member.welcome_back', ['name' => $member?->full_name ?? __('dashboard.member.default_name')]) }}</p>
            </div>
            <div class="flex items-center space-x-3">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-cyan-100 text-cyan-800">{{ __('dashboard.member.panel_badge') }}</span>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Current Subscription -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">{{ __('dashboard.member.current_subscription') }}</p>
                        <p class="text-xl font-bold text-gray-900 mt-1">
                            {{ $currentSubscription ? $currentSubscription->subscriptionType->name : __('ui.statuses.none') }}
                        </p>
                    </div>
                    <div class="w-12 h-12 bg-gradient-to-r from-cyan-500 to-blue-500 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                    </div>
                </div>
                @if($currentSubscription)
                    <div class="mt-3">
                        <span class="px-2 py-1 text-xs rounded-full font-medium bg-green-100 text-green-800">{{ __('ui.statuses.active') }}</span>
                        <span class="text-xs text-gray-500 ml-2">{{ __('ui.common.ends') }}: {{ $currentSubscription->end_date->format('M d, Y') }}</span>
                    </div>
                @endif
            </div>

            <!-- Total Subscriptions -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">{{ __('dashboard.member.total_subscriptions') }}</p>
                        <p class="text-2xl font-bold text-gray-900 mt-1">{{ $totalSubscriptions }}</p>
                    </div>
                    <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Total Paid -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">{{ __('dashboard.member.total_paid') }}</p>
                        <p class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($totalPaid, 2) }}</p>
                    </div>
                    <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-emerald-500 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Attendance Count -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">{{ __('dashboard.member.attendance_records') }}</p>
                        <p class="text-2xl font-bold text-gray-900 mt-1">{{ $attendanceCount }}</p>
                    </div>
                    <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-pink-500 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions & Upcoming Sessions -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Active Programs -->
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">{{ __('dashboard.member.active_programs') }}</h3>
                    <div class="w-10 h-10 bg-gradient-to-r from-cyan-500 to-blue-600 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                        </svg>
                    </div>
                </div>
                <div class="space-y-3">
                    @forelse($activePrograms as $program)
                        <a href="{{ route('member.programs.show', $program) }}" class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors duration-200">
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $program->name }}</p>
                                <p class="text-xs text-gray-500">{{ __('ui.common.coach') }}: {{ $program->coach->full_name ?? '-' }}</p>
                            </div>
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    @empty
                        <p class="text-sm text-gray-500 text-center py-4">{{ __('ui.empty.no_active_programs') }}</p>
                    @endforelse
                </div>
            </div>

            <!-- Upcoming Sessions -->
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">{{ __('dashboard.member.upcoming_sessions') }}</h3>
                    <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                </div>
                <div class="space-y-3">
                    @forelse($upcomingSessions as $session)
                        <a href="{{ route('member.sessions.show', $session) }}" class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors duration-200">
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $session->title }}</p>
                                <p class="text-xs text-gray-500">{{ $session->date->format('M d, Y') }} • {{ $session->start_time }} - {{ $session->end_time }}</p>
                            </div>
                            <span class="px-2 py-1 text-xs rounded-full font-medium bg-yellow-100 text-yellow-800">
                                {{ __('ui.statuses.scheduled') }}
                            </span>
                        </a>
                    @empty
                        <p class="text-sm text-gray-500 text-center py-4">{{ __('ui.empty.no_upcoming_sessions') }}</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Current Subscription Details -->
        @if($currentSubscription)
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900">{{ __('dashboard.member.current_subscription_details') }}</h3>
                <a href="{{ route('member.subscriptions.show', $currentSubscription) }}" class="text-cyan-600 hover:text-cyan-800 text-sm font-medium">{{ __('dashboard.member.view_details') }} →</a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="text-xs text-gray-500 mb-1">{{ __('ui.common.type') }}</p>
                    <p class="text-sm font-semibold text-gray-900">{{ $currentSubscription->subscriptionType->name }}</p>
                </div>
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="text-xs text-gray-500 mb-1">{{ __('ui.common.final_price') }}</p>
                    <p class="text-sm font-semibold text-gray-900">{{ number_format($currentSubscription->final_price, 2) }}</p>
                </div>
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="text-xs text-gray-500 mb-1">{{ __('ui.common.total_paid') }}</p>
                    <p class="text-sm font-semibold text-green-600">{{ number_format($currentSubscription->total_paid, 2) }}</p>
                </div>
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="text-xs text-gray-500 mb-1">{{ __('ui.common.remaining') }}</p>
                    <p class="text-sm font-semibold {{ $currentSubscription->remaining > 0 ? 'text-red-600' : 'text-green-600' }}">{{ number_format($currentSubscription->remaining, 2) }}</p>
                </div>
            </div>
        </div>
        @endif
    </div>
</x-member-layout>
