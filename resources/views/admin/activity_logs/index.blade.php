<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ __('ui.activity_logs.title') }}</h1>
                <p class="text-sm text-gray-600 mt-1">{{ __('ui.activity_logs.subtitle') }}</p>
            </div>
            <div class="flex items-center space-x-3 space-x-reverse">
                <a href="{{ route('admin.activity-logs.export.excel') }}" class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition-colors duration-200">
                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Export Excel
                </a>
                <a href="{{ route('admin.activity-logs.export.pdf') }}" class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition-colors duration-200">
                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Export PDF
                </a>
                <span class="text-sm text-gray-600">{{ __('ui.common.count_activities', ['count' => $logs->total()]) }}</span>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Activity Logs Table -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-gradient-to-r from-purple-600 to-indigo-600 px-6 py-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-white">{{ __('ui.activity_logs.table_title') }}</h2>
                    <div class="flex items-center space-x-2 space-x-reverse text-purple-100">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span class="text-sm">{{ __('ui.activity_logs.latest') }}</span>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <x-table>
                    <x-slot name="header">
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('ui.activity_logs.user') }}</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('ui.activity_logs.action') }}</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('ui.activity_logs.description') }}</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('ui.activity_logs.date_time') }}</th>
                    </x-slot>

                    @forelse ($logs as $log)
                        <tr class="hover:bg-gray-50 transition-colors duration-200">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    @if($log->user)
                                        <div class="w-10 h-10 bg-gradient-to-r from-purple-500 to-indigo-500 rounded-full flex items-center justify-center mr-3">
                                            <span class="text-white font-semibold text-sm">{{ substr($log->user->name, 0, 2) }}</span>
                                        </div>
                                        <div>
                                            <div class="text-sm font-medium text-gray-900">{{ $log->user->name }}</div>
                                            <div class="text-sm text-gray-500">{{ $log->user->email }}</div>
                                        </div>
                                    @else
                                        <div class="w-10 h-10 bg-gray-400 rounded-full flex items-center justify-center mr-3">
                                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <div class="text-sm font-medium text-gray-500">{{ __('ui.activity_logs.deleted_account') }}</div>
                                            <div class="text-sm text-gray-400">{{ __('ui.activity_logs.user_not_found') }}</div>
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <x-badge type="info">
                                    {{ $log->action }}
                                </x-badge>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900 max-w-xs truncate" title="{{ $log->description }}">
                                    {{ $log->description }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $log->created_at->format('d/m/Y') }}</div>
                                <div class="text-sm text-gray-500">{{ $log->created_at->format('h:i A') }}</div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <svg class="w-12 h-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    <p class="text-gray-500 text-lg font-medium">{{ __('ui.activity_logs.no_activities') }}</p>
                                    <p class="text-gray-400 text-sm mt-1">{{ __('ui.activity_logs.no_activities_subtitle') }}</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </x-table>
            </div>

            <!-- Pagination -->
            @if($logs->hasPages())
                <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
                    {{ $logs->links() }}
                </div>
            @endif
        </div>

        <!-- Activity Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <x-stats-card 
                :title="__('ui.activity_logs.total_activities')" 
                :value="$logs->total()" 
                icon="chart-bar"
                color="purple"
            />
            
            <x-stats-card 
                :title="__('ui.activity_logs.today_activities')" 
                :value="$logs->where('created_at', '>=', now()->startOfDay())->count()" 
                icon="calendar"
                color="blue"
            />
            
            <x-stats-card 
                :title="__('ui.activity_logs.active_users')" 
                :value="$logs->pluck('user_id')->unique()->count()" 
                icon="users"
                color="green"
            />
        </div>
    </div>
</x-app-layout>
