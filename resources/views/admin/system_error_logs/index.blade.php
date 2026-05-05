<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ __('System Error Logs') }}</h1>
                <p class="text-sm text-gray-600 mt-1">{{ __('Review technical system errors and exceptions in the system') }}</p>
            </div>
            <span class="text-sm text-gray-600">{{ __('Count') }}: {{ $errors->total() }}</span>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <x-stats-card title="{{ __('Total Errors') }}" :value="$stats['total']" icon="chart-bar" color="red" />
            <x-stats-card title="{{ __('Today\'s Errors') }}" :value="$stats['today']" icon="calendar" color="yellow" />
            <x-stats-card title="{{ __('This Week') }}" :value="$stats['this_week']" icon="clock" color="blue" />
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <form method="GET" action="{{ route('admin.system-errors.index') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Error Message') }}</label>
                    <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="{{ __('Search') }}..."
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Error Level') }}</label>
                    <select name="level" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500 text-sm">
                        <option value="">{{ __('All') }}</option>
                        <option value="error" {{ request('level') === 'error' ? 'selected' : '' }}>{{ __('Error') }}</option>
                        <option value="critical" {{ request('level') === 'critical' ? 'selected' : '' }}>{{ __('Critical') }}</option>
                        <option value="warning" {{ request('level') === 'warning' ? 'selected' : '' }}>{{ __('Warning') }}</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('From Date') }}</label>
                    <input type="date" name="date_from" value="{{ request('date_from') }}"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('To Date') }}</label>
                    <input type="date" name="date_to" value="{{ request('date_to') }}"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500 text-sm">
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg transition-colors duration-200 text-sm">
                        {{ __('Search') }}
                    </button>
                    <a href="{{ route('admin.system-errors.index') }}" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg transition-colors duration-200 text-sm">
                        {{ __('Clear Filters') }}
                    </a>
                </div>
            </form>
        </div>

        <!-- Table -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-gradient-to-r from-yellow-600 to-red-600 px-6 py-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-white">{{ __('System Error Logs') }}</h2>
                    <div class="flex items-center space-x-2 space-x-reverse text-yellow-100">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4.5c-.77-.833-2.694-.833-3.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                        </svg>
                        <span class="text-sm">{{ __('System Error Logs') }}</span>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <x-table>
                    <x-slot name="header">
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Error Level') }}</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Error Message') }}</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('File') }}</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('URL') }}</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Date') }}</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('View') }}</th>
                    </x-slot>

                    @forelse ($errors as $error)
                        <tr class="hover:bg-gray-50 transition-colors duration-200">
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($error->level === 'critical')
                                    <x-badge type="danger">{{ __('Critical') }}</x-badge>
                                @elseif($error->level === 'error')
                                    <x-badge type="warning">{{ __('Error') }}</x-badge>
                                @else
                                    <x-badge type="info">{{ __('Warning') }}</x-badge>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900 max-w-xs truncate" title="{{ $error->message }}">
                                    {{ Str::limit($error->message, 60) }}
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-600 max-w-xs truncate" title="{{ $error->file }}">
                                    {{ $error->file ? basename($error->file) . ':' . $error->line : '—' }}
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-600 max-w-xs truncate" title="{{ $error->url }}">
                                    {{ $error->url ? Str::limit($error->url, 30) : '—' }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $error->occurred_at->format('d/m/Y') }}</div>
                                <div class="text-sm text-gray-500">{{ $error->occurred_at->format('h:i:s A') }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <a href="{{ route('admin.system-errors.show', $error) }}" class="text-purple-600 hover:text-purple-800 text-sm font-medium">
                                    {{ __('View') }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <svg class="w-12 h-12 text-green-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <p class="text-gray-500 text-lg font-medium">{{ __('No errors found') }}</p>
                                    <p class="text-gray-400 text-sm mt-1">{{ __('The system is operating normally') }}</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </x-table>
            </div>

            @if($errors->hasPages())
                <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
                    {{ $errors->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
