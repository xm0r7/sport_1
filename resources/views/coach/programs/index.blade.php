<x-coach-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">{{ __('My Training Programs') }}</h2>
                <p class="text-gray-600 mt-1">{{ __('Programs assigned to you') }}</p>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Filters -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <form method="GET" action="{{ route('coach.programs.index') }}" class="flex items-center space-x-4">
                <select name="status" class="border-gray-300 rounded-lg shadow-sm focus:ring-orange-500 focus:border-orange-500">
                    <option value="">{{ __('All Statuses') }}</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>{{ __('ui.statuses.active') }}</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>{{ __('ui.statuses.completed') }}</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>{{ __('ui.statuses.cancelled') }}</option>
                </select>
                <button type="submit" class="px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition-colors">{{ __('Filter') }}</button>
                @if(request('status'))
                    <a href="{{ route('coach.programs.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors">{{ __('Clear') }}</a>
                @endif
            </form>
        </div>

        <!-- Programs Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($programs as $program)
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow">
                    <div class="bg-gradient-to-r from-orange-600 to-amber-600 px-6 py-4">
                        <h3 class="text-lg font-semibold text-white truncate">{{ $program->name }}</h3>
                        <span class="inline-block mt-1 px-2 py-0.5 text-xs rounded-full font-medium
                            @if($program->status === 'active') bg-white/20 text-white
                            @elseif($program->status === 'completed') bg-green-200 text-green-800
                            @else bg-red-200 text-red-800 @endif">
                            {{ __('ui.statuses.' . $program->status) }}
                        </span>
                    </div>
                    <div class="p-6 space-y-3">
                        <p class="text-sm text-gray-600 line-clamp-2">{{ $program->description ?? __('No description') }}</p>
                        <div class="flex items-center justify-between text-sm text-gray-500">
                            <span>📅 {{ $program->start_date->format('M d') }} - {{ $program->end_date->format('M d, Y') }}</span>
                        </div>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-500">👥 {{ $program->members_count }} {{ __('members') }}</span>
                            <span class="text-gray-500">📋 {{ $program->sessions_count }} {{ __('sessions') }}</span>
                        </div>
                        <div class="pt-3 border-t border-gray-100">
                            <a href="{{ route('coach.programs.show', $program) }}" class="w-full inline-flex justify-center px-4 py-2 bg-orange-50 text-orange-700 rounded-lg hover:bg-orange-100 transition-colors text-sm font-medium">
                                {{ __('View Details') }}
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 text-center">
                        <p class="text-gray-500">{{ __('No training programs found') }}</p>
                    </div>
                </div>
            @endforelse
        </div>

        @if($programs->hasPages())
            <div class="mt-4">
                {{ $programs->links() }}
            </div>
        @endif
    </div>
</x-coach-layout>
