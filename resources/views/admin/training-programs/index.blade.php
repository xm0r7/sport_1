<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('ui.training_programs_page.title') }}</h2>
            <x-primary-button onclick="window.location.href='{{ route('admin.training-programs.create') }}'">
                {{ __('ui.training_programs_page.add') }}
            </x-primary-button>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <x-alert type="success">{{ session('success') }}</x-alert>
            @endif
            @if (session('error'))
                <x-alert type="error">{{ session('error') }}</x-alert>
            @endif

            <div class="bg-white shadow-xl sm:rounded-lg p-6">
                <form method="GET" action="{{ route('admin.training-programs.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <input type="text" name="keyword" value="{{ $filters['keyword'] ?? '' }}" placeholder="{{ __('ui.training_programs_page.search_placeholder') }}"
                        class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">

                    <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                        <option value="">{{ __('ui.training_programs_page.all_statuses') }}</option>
                        <option value="active" {{ ($filters['status'] ?? '') === 'active' ? 'selected' : '' }}>{{ __('ui.statuses.active') }}</option>
                        <option value="completed" {{ ($filters['status'] ?? '') === 'completed' ? 'selected' : '' }}>{{ __('ui.statuses.completed') }}</option>
                        <option value="cancelled" {{ ($filters['status'] ?? '') === 'cancelled' ? 'selected' : '' }}>{{ __('ui.statuses.cancelled') }}</option>
                    </select>

                    <div class="flex gap-2">
                        <button type="submit" class="bg-gray-700 hover:bg-gray-800 text-white px-4 py-2 rounded-lg">{{ __('ui.actions.search') }}</button>
                        <a href="{{ route('admin.training-programs.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-lg">{{ __('ui.actions.reset') }}</a>
                    </div>
                </form>
            </div>

            <div class="bg-white shadow-xl sm:rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('ui.training_programs_page.program_name') }}</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('ui.training_sessions_page.coach') }}</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('ui.training_programs_page.duration') }}</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('ui.training_programs_page.members') }}</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('ui.training_sessions_page.status') }}</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('ui.training_programs_page.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($programs as $program)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm text-gray-900">{{ $program->name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ $program->coach?->full_name ?? '—' }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900">
                                    {{ optional($program->start_date)->format('Y-m-d') }} - {{ optional($program->end_date)->format('Y-m-d') }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-900">
                                    {{ $program->members_count }}{{ $program->max_members ? ' / ' . $program->max_members : '' }}
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    @if($program->status === 'active')
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">{{ __('ui.statuses.active') }}</span>
                                    @elseif($program->status === 'completed')
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">{{ __('ui.statuses.completed') }}</span>
                                    @else
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">{{ __('ui.statuses.cancelled') }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    <div class="flex gap-3">
                                        <a href="{{ route('admin.training-programs.show', $program) }}" class="text-blue-600 hover:text-blue-800">{{ __('ui.actions.view') }}</a>
                                        <a href="{{ route('admin.training-programs.edit', $program) }}" class="text-indigo-600 hover:text-indigo-800">{{ __('ui.actions.edit') }}</a>
                                        <form method="POST" action="{{ route('admin.training-programs.destroy', $program) }}" onsubmit="return confirm(@js(__('ui.training_programs_page.delete_confirm')))">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800">{{ __('ui.actions.delete') }}</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500">{{ __('ui.training_programs_page.no_data') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="p-4">
                    {{ $programs->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
