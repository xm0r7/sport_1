<x-coach-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">{{ __('ui.coach_sessions.title') }}</h2>
                <p class="text-gray-600 mt-1">{{ __('ui.coach_sessions.subtitle') }}</p>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Filters -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <form method="GET" action="{{ route('coach.sessions.index') }}" class="flex items-center space-x-4">
                <select name="status" class="border-gray-300 rounded-lg shadow-sm focus:ring-orange-500 focus:border-orange-500">
                    <option value="">{{ __('ui.coach_sessions.all_statuses') }}</option>
                    <option value="scheduled" {{ request('status') === 'scheduled' ? 'selected' : '' }}>{{ __('ui.statuses.scheduled') }}</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>{{ __('ui.statuses.completed') }}</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>{{ __('ui.statuses.cancelled') }}</option>
                </select>
                <button type="submit" class="px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition-colors">{{ __('ui.actions.filter') }}</button>
                @if(request('status'))
                    <a href="{{ route('coach.sessions.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors">{{ __('ui.coach_sessions.clear') }}</a>
                @endif
            </form>
        </div>

        <!-- Sessions Table -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gradient-to-r from-orange-600 to-amber-600">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">#</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">{{ __('ui.training_sessions_page.title_label') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">{{ __('ui.common.program') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">{{ __('ui.common.date') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">{{ __('ui.training_sessions_page.time') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">{{ __('ui.common.status') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">{{ __('ui.users_page.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($sessions as $session)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $loop->iteration + ($sessions->currentPage() - 1) * $sessions->perPage() }}</td>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $session->title }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $session->trainingProgram->name ?? '-' }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $session->date->format('M d, Y') }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $session->start_time }} - {{ $session->end_time }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 text-xs rounded-full font-medium
                                        @if($session->status === 'completed') bg-green-100 text-green-800
                                        @elseif($session->status === 'cancelled') bg-red-100 text-red-800
                                        @else bg-yellow-100 text-yellow-800 @endif">
                                        {{ __('ui.statuses.' . $session->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    <a href="{{ route('coach.sessions.show', $session) }}" class="text-orange-600 hover:text-orange-800 font-medium">{{ __('ui.actions.view') }}</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-8 text-center text-gray-500">{{ __('ui.coach_sessions.no_sessions') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($sessions->hasPages())
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $sessions->links() }}
                </div>
            @endif
        </div>
    </div>
</x-coach-layout>
