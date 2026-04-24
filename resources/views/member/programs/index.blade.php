<x-member-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">{{ __('My Programs') }}</h2>
                <p class="text-gray-600 mt-1">{{ __('View your enrolled training programs') }}</p>
            </div>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($programs as $program)
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow duration-200">
                <div class="bg-gradient-to-r from-cyan-600 to-blue-600 px-6 py-4">
                    <h3 class="text-lg font-semibold text-white">{{ $program->name }}</h3>
                </div>
                <div class="p-6 space-y-3">
                    <div>
                        <p class="text-xs text-gray-500">{{ __('Coach') }}</p>
                        <p class="text-sm font-medium text-gray-900">{{ $program->coach->full_name ?? '-' }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <p class="text-xs text-gray-500">{{ __('Start') }}</p>
                            <p class="text-sm font-medium text-gray-900">{{ $program->start_date->format('M d, Y') }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">{{ __('End') }}</p>
                            <p class="text-sm font-medium text-gray-900">{{ $program->end_date->format('M d, Y') }}</p>
                        </div>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">{{ __('Sessions') }}</p>
                        <p class="text-sm font-medium text-gray-900">{{ $program->sessions->count() }}</p>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="px-2 py-1 text-xs rounded-full font-medium
                            @if($program->status === 'active') bg-green-100 text-green-800
                            @elseif($program->status === 'completed') bg-blue-100 text-blue-800
                            @else bg-gray-100 text-gray-800 @endif">
                            {{ __('ui.statuses.' . $program->status) }}
                        </span>
                        <a href="{{ route('member.programs.show', $program) }}" class="text-cyan-600 hover:text-cyan-800 text-sm font-medium">{{ __('View Details') }}</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-12 text-center">
                    <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                    <p class="text-gray-500">{{ __('No training programs found') }}</p>
                </div>
            </div>
        @endforelse
    </div>

    @if($programs->hasPages())
        <div class="mt-6">
            {{ $programs->links() }}
        </div>
    @endif
</x-member-layout>
