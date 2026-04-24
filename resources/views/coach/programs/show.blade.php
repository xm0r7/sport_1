<x-coach-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">{{ $program->name }}</h2>
                <p class="text-gray-600 mt-1">{{ __('Program Details') }}</p>
            </div>
            <a href="{{ route('coach.programs.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors">
                {{ __('Back to Programs') }}
            </a>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Program Info -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-gradient-to-r from-orange-600 to-amber-600 px-6 py-4">
                <h3 class="text-lg font-semibold text-white">{{ __('Program Information') }}</h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <p class="text-sm text-gray-500">{{ __('Program Name') }}</p>
                        <p class="text-sm font-medium text-gray-900">{{ $program->name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">{{ __('Status') }}</p>
                        <span class="px-2 py-1 text-xs rounded-full font-medium
                            @if($program->status === 'active') bg-green-100 text-green-800
                            @elseif($program->status === 'completed') bg-blue-100 text-blue-800
                            @else bg-red-100 text-red-800 @endif">
                            {{ __('ui.statuses.' . $program->status) }}
                        </span>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">{{ __('Start Date') }}</p>
                        <p class="text-sm font-medium text-gray-900">{{ $program->start_date->format('M d, Y') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">{{ __('End Date') }}</p>
                        <p class="text-sm font-medium text-gray-900">{{ $program->end_date->format('M d, Y') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">{{ __('Max Members') }}</p>
                        <p class="text-sm font-medium text-gray-900">{{ $program->max_members ?? __('Unlimited') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">{{ __('Current Members') }}</p>
                        <p class="text-sm font-medium text-gray-900">{{ $program->members->count() }}</p>
                    </div>
                </div>
                @if($program->description)
                    <div class="mt-4 pt-4 border-t border-gray-100">
                        <p class="text-sm text-gray-500">{{ __('Description') }}</p>
                        <p class="text-sm text-gray-900 mt-1">{{ $program->description }}</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Members List -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-gradient-to-r from-orange-600 to-amber-600 px-6 py-4">
                <h3 class="text-lg font-semibold text-white">{{ __('Enrolled Members') }} ({{ $program->members->count() }})</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Name') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Email') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Status') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($program->members as $member)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $loop->iteration }}</td>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $member->full_name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $member->email }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 text-xs rounded-full font-medium {{ $member->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $member->status === 'active' ? __('ui.statuses.active') : __('ui.statuses.inactive') }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    <a href="{{ route('coach.members.show', $member) }}" class="text-orange-600 hover:text-orange-800 font-medium">{{ __('View') }}</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-gray-500">{{ __('No members enrolled') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Sessions List -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-gradient-to-r from-orange-600 to-amber-600 px-6 py-4">
                <h3 class="text-lg font-semibold text-white">{{ __('Sessions') }} ({{ $program->sessions->count() }})</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Title') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Date') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Time') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Status') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($program->sessions as $session)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $loop->iteration }}</td>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $session->title }}</td>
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
                                    <a href="{{ route('coach.sessions.show', $session) }}" class="text-orange-600 hover:text-orange-800 font-medium">{{ __('View') }}</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500">{{ __('No sessions') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-coach-layout>
