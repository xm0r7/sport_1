<x-coach-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">{{ __('ui.nav.my_members') }}</h2>
                <p class="text-gray-600 mt-1">{{ __('ui.coach_members.subtitle') }}</p>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Search -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <form method="GET" action="{{ route('coach.members.index') }}" class="flex items-center space-x-4">
                <div class="flex-1">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('ui.coach_members.search_placeholder') }}" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-orange-500 focus:border-orange-500">
                </div>
                <button type="submit" class="px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition-colors">{{ __('ui.actions.search') }}</button>
                @if(request('search'))
                    <a href="{{ route('coach.members.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors">{{ __('ui.coach_sessions.clear') }}</a>
                @endif
            </form>
        </div>

        <!-- Members Table -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gradient-to-r from-orange-600 to-amber-600">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">#</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">{{ __('ui.users_page.name') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">{{ __('ui.users_page.email') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">{{ __('ui.employee_page.phone') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">{{ __('ui.common.status') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">{{ __('ui.users_page.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($members as $member)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $loop->iteration + ($members->currentPage() - 1) * $members->perPage() }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-8 h-8 bg-gradient-to-r from-orange-500 to-amber-500 rounded-full flex items-center justify-center">
                                            <span class="text-white text-xs font-semibold">{{ substr($member->first_name, 0, 1) }}{{ substr($member->last_name, 0, 1) }}</span>
                                        </div>
                                        <div class="ml-3">
                                            <p class="text-sm font-medium text-gray-900">{{ $member->full_name }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $member->email }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $member->phone ?? '-' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs rounded-full font-medium {{ $member->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ __('ui.statuses.' . $member->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <a href="{{ route('coach.members.show', $member) }}" class="text-orange-600 hover:text-orange-800 font-medium">{{ __('ui.actions.view') }}</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500">{{ __('ui.coach_members.no_members') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($members->hasPages())
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $members->links() }}
                </div>
            @endif
        </div>
    </div>
</x-coach-layout>
