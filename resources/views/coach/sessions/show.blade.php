<x-coach-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">{{ $session->title }}</h2>
                <p class="text-gray-600 mt-1">{{ __('ui.coach_sessions.details_subtitle') }}</p>
            </div>
            <a href="{{ route('coach.sessions.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors">
                {{ __('ui.coach_sessions.back_to_sessions') }}
            </a>
        </div>
    </x-slot>

    <div class="space-y-6">
        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        <!-- Session Info -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-gradient-to-r from-orange-600 to-amber-600 px-6 py-4">
                <h3 class="text-lg font-semibold text-white">{{ __('ui.coach_sessions.session_information') }}</h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <p class="text-sm text-gray-500">{{ __('ui.training_sessions_page.title_label') }}</p>
                        <p class="text-sm font-medium text-gray-900">{{ $session->title }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">{{ __('ui.common.program') }}</p>
                        <p class="text-sm font-medium text-gray-900">
                            <a href="{{ route('coach.programs.show', $session->trainingProgram) }}" class="text-orange-600 hover:text-orange-800">
                                {{ $session->trainingProgram->name }}
                            </a>
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">{{ __('ui.common.date') }}</p>
                        <p class="text-sm font-medium text-gray-900">{{ $session->date->format('M d, Y') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">{{ __('ui.training_sessions_page.time') }}</p>
                        <p class="text-sm font-medium text-gray-900">{{ $session->start_time }} - {{ $session->end_time }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">{{ __('ui.common.status') }}</p>
                        <span class="px-2 py-1 text-xs rounded-full font-medium
                            @if($session->status === 'completed') bg-green-100 text-green-800
                            @elseif($session->status === 'cancelled') bg-red-100 text-red-800
                            @else bg-yellow-100 text-yellow-800 @endif">
                            {{ __('ui.statuses.' . $session->status) }}
                        </span>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">{{ __('ui.nav.members') }}</p>
                        <p class="text-sm font-medium text-gray-900">{{ $session->members->count() }}</p>
                    </div>
                </div>
                @if($session->notes)
                    <div class="mt-4 pt-4 border-t border-gray-100">
                        <p class="text-sm text-gray-500">{{ __('ui.coach_sessions.notes') }}</p>
                        <p class="text-sm text-gray-900 mt-1">{{ $session->notes }}</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Update Status -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-gradient-to-r from-orange-600 to-amber-600 px-6 py-4">
                <h3 class="text-lg font-semibold text-white">{{ __('ui.coach_sessions.update_status') }}</h3>
            </div>
            <div class="p-6">
                <form method="POST" action="{{ route('coach.sessions.update', $session) }}" class="flex items-center space-x-4">
                    @csrf
                    @method('PATCH')
                    <select name="status" class="border-gray-300 rounded-lg shadow-sm focus:ring-orange-500 focus:border-orange-500">
                        <option value="scheduled" {{ $session->status === 'scheduled' ? 'selected' : '' }}>{{ __('ui.statuses.scheduled') }}</option>
                        <option value="completed" {{ $session->status === 'completed' ? 'selected' : '' }}>{{ __('ui.statuses.completed') }}</option>
                        <option value="cancelled" {{ $session->status === 'cancelled' ? 'selected' : '' }}>{{ __('ui.statuses.cancelled') }}</option>
                    </select>
                    <button type="submit" class="px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition-colors">{{ __('ui.coach_sessions.update_status_button') }}</button>
                </form>
            </div>
        </div>

        <!-- Session Members -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-gradient-to-r from-orange-600 to-amber-600 px-6 py-4">
                <h3 class="text-lg font-semibold text-white">{{ __('ui.coach_sessions.session_members') }} ({{ $session->members->count() }})</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('ui.users_page.name') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('ui.users_page.email') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('ui.nav.attendance') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('ui.users_page.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($session->members as $member)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $loop->iteration }}</td>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $member->full_name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $member->email }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 text-xs rounded-full font-medium
                                        @if($member->pivot->attended === 'yes') bg-green-100 text-green-800
                                        @elseif($member->pivot->attended === 'no') bg-red-100 text-red-800
                                        @else bg-yellow-100 text-yellow-800 @endif">
                                        {{ $member->pivot->attended === 'yes' ? __('ui.coach_sessions.present') : ($member->pivot->attended === 'no' ? __('ui.coach_sessions.absent') : __('ui.statuses.pending')) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    <a href="{{ route('coach.members.show', $member) }}" class="text-orange-600 hover:text-orange-800 font-medium">{{ __('ui.actions.view') }}</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-gray-500">{{ __('ui.coach_sessions.no_members_in_session') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-coach-layout>
