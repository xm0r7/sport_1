<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ __('Login Attempts Log') }}</h1>
                <p class="text-sm text-gray-600 mt-1">{{ __('View all login attempts in the system') }}</p>
            </div>
            <span class="text-sm text-gray-600">{{ $attempts->total() }} {{ __('attempt') }}</span>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <x-stats-card title="{{ __('Total Attempts') }}" :value="$stats['total']" icon="chart-bar" color="purple" />
            <x-stats-card title="{{ __('Successful Login') }}" :value="$stats['success']" icon="check-circle" color="green" />
            <x-stats-card title="{{ __('Failed Attempts') }}" :value="$stats['failed']" icon="x-circle" color="yellow" />
            <x-stats-card title="{{ __('Locked Accounts') }}" :value="$stats['locked']" icon="lock-closed" color="red" />
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <form method="GET" action="{{ route('admin.login-attempts.index') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Email') }}</label>
                    <input type="text" name="email" value="{{ request('email') }}" placeholder="{{ __('Search by email...') }}"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Status') }}</label>
                    <select name="status" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500 text-sm">
                        <option value="">{{ __('All') }}</option>
                        <option value="success" {{ request('status') === 'success' ? 'selected' : '' }}>{{ __('Successful') }}</option>
                        <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>{{ __('Failed') }}</option>
                        <option value="locked" {{ request('status') === 'locked' ? 'selected' : '' }}>{{ __('Locked') }}</option>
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
                    <a href="{{ route('admin.login-attempts.index') }}" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg transition-colors duration-200 text-sm">
                        {{ __('Reset') }}
                    </a>
                </div>
            </form>
        </div>

        <!-- Table -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-gradient-to-r from-red-600 to-orange-600 px-6 py-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-white">{{ __('Attempts Log') }}</h2>
                    <div class="flex items-center space-x-2 space-x-reverse text-red-100">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        <span class="text-sm">{{ __('Security') }}</span>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <x-table>
                    <x-slot name="header">
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Email') }}</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Status') }}</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">IP</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Browser') }}</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Date & Time') }}</th>
                    </x-slot>

                    @forelse ($attempts as $attempt)
                        <tr class="hover:bg-gray-50 transition-colors duration-200">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $attempt->email }}</div>
                                @if($attempt->user)
                                    <div class="text-xs text-gray-500">{{ $attempt->user->name }}</div>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($attempt->status === 'success')
                                    <x-badge type="success">{{ __('Successful') }}</x-badge>
                                @elseif($attempt->status === 'failed')
                                    <x-badge type="warning">{{ __('Failed') }}</x-badge>
                                @else
                                    <x-badge type="danger">{{ __('Locked') }}</x-badge>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                {{ $attempt->ip_address }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-600 max-w-xs truncate" title="{{ $attempt->user_agent }}">
                                    {{ Str::limit($attempt->user_agent, 40) }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $attempt->attempted_at->format('d/m/Y') }}</div>
                                <div class="text-sm text-gray-500">{{ $attempt->attempted_at->format('h:i:s A') }}</div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <svg class="w-12 h-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                    </svg>
                                    <p class="text-gray-500 text-lg font-medium">{{ __('No login attempts found') }}</p>
                                    <p class="text-gray-400 text-sm mt-1">{{ __('No login attempts have been recorded yet') }}</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </x-table>
            </div>

            @if($attempts->hasPages())
                <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
                    {{ $attempts->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
