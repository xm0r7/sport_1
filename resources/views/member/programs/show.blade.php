<x-member-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">{{ $program->name }}</h2>
                <p class="text-gray-600 mt-1">{{ __('Program Details') }}</p>
            </div>
            <a href="{{ route('member.programs.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm font-medium transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                {{ __('Back') }}
            </a>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Program Info -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-gradient-to-r from-cyan-600 to-blue-600 px-6 py-4">
                <h3 class="text-lg font-semibold text-white">{{ __('Program Information') }}</h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div>
                        <p class="text-xs text-gray-500 mb-1">{{ __('Program Name') }}</p>
                        <p class="text-sm font-semibold text-gray-900">{{ $program->name }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 mb-1">{{ __('Coach') }}</p>
                        <p class="text-sm font-semibold text-gray-900">{{ $program->coach->full_name ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 mb-1">{{ __('Status') }}</p>
                        <span class="px-2 py-1 text-xs rounded-full font-medium
                            @if($program->status === 'active') bg-green-100 text-green-800
                            @elseif($program->status === 'completed') bg-blue-100 text-blue-800
                            @else bg-gray-100 text-gray-800 @endif">
                            {{ __('ui.statuses.' . $program->status) }}
                        </span>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 mb-1">{{ __('Start Date') }}</p>
                        <p class="text-sm font-semibold text-gray-900">{{ $program->start_date->format('M d, Y') }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 mb-1">{{ __('End Date') }}</p>
                        <p class="text-sm font-semibold text-gray-900">{{ $program->end_date->format('M d, Y') }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 mb-1">{{ __('Total Sessions') }}</p>
                        <p class="text-sm font-semibold text-gray-900">{{ $program->sessions->count() }}</p>
                    </div>
                    @if($program->description)
                    <div class="md:col-span-3">
                        <p class="text-xs text-gray-500 mb-1">{{ __('Description') }}</p>
                        <p class="text-sm text-gray-700">{{ $program->description }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Program Sessions -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-4">
                <h3 class="text-lg font-semibold text-white">{{ __('Sessions') }}</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Title') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Date') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Time') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Status') }}</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($program->sessions as $session)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $loop->iteration }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $session->title }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $session->date->format('M d, Y') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $session->start_time }} - {{ $session->end_time }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs rounded-full font-medium
                                        @if($session->status === 'completed') bg-green-100 text-green-800
                                        @elseif($session->status === 'cancelled') bg-red-100 text-red-800
                                        @else bg-yellow-100 text-yellow-800 @endif">
                                        {{ __('ui.statuses.' . $session->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-gray-500">{{ __('No sessions scheduled') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-member-layout>
