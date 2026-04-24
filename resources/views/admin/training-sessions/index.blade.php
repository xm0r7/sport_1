<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('ui.training_sessions_page.title') }}</h2>
            <x-primary-button onclick="window.location.href='{{ route('admin.training-sessions.create') }}'">
                {{ __('ui.training_sessions_page.add') }}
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
                <form method="GET" action="{{ route('admin.training-sessions.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <input type="text" name="keyword" value="{{ $filters['keyword'] ?? '' }}" placeholder="{{ __('ui.training_sessions_page.search_placeholder') }}"
                        class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">

                    <select name="training_program_id" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                        <option value="">{{ __('ui.training_sessions_page.all_programs') }}</option>
                        @foreach ($programs as $program)
                            <option value="{{ $program->id }}" {{ (string)($filters['training_program_id'] ?? '') === (string)$program->id ? 'selected' : '' }}>
                                {{ $program->name }}
                            </option>
                        @endforeach
                    </select>

                    <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                        <option value="">{{ __('ui.training_sessions_page.all_statuses') }}</option>
                        <option value="scheduled" {{ ($filters['status'] ?? '') === 'scheduled' ? 'selected' : '' }}>{{ __('ui.statuses.scheduled') }}</option>
                        <option value="completed" {{ ($filters['status'] ?? '') === 'completed' ? 'selected' : '' }}>{{ __('ui.statuses.completed') }}</option>
                        <option value="cancelled" {{ ($filters['status'] ?? '') === 'cancelled' ? 'selected' : '' }}>{{ __('ui.statuses.cancelled') }}</option>
                    </select>

                    <div class="flex gap-2">
                        <button type="submit" class="bg-gray-700 hover:bg-gray-800 text-white px-4 py-2 rounded-lg">{{ __('ui.actions.search') }}</button>
                        <a href="{{ route('admin.training-sessions.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-lg">{{ __('ui.actions.reset') }}</a>
                    </div>
                </form>
            </div>

            <div class="bg-white shadow-xl sm:rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('ui.training_sessions_page.title_label') }}</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('ui.training_sessions_page.program') }}</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('ui.training_sessions_page.coach') }}</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('ui.training_sessions_page.date') }}</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('ui.training_sessions_page.time') }}</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('ui.training_sessions_page.status') }}</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('ui.training_sessions_page.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($sessions as $session)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm text-gray-900">{{ $session->title }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ $session->trainingProgram?->name ?? '—' }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ $session->coach?->full_name ?? '—' }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ optional($session->date)->format('Y-m-d') }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ $session->start_time }} - {{ $session->end_time }}</td>
                                <td class="px-6 py-4 text-sm">
                                    @if($session->status === 'scheduled')
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">{{ __('ui.statuses.scheduled') }}</span>
                                    @elseif($session->status === 'completed')
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">{{ __('ui.statuses.completed') }}</span>
                                    @else
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">{{ __('ui.statuses.cancelled') }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    <div class="flex gap-3">
                                        <a href="{{ route('admin.training-sessions.show', $session) }}" class="text-blue-600 hover:text-blue-800">{{ __('ui.actions.view') }}</a>
                                        <a href="{{ route('admin.training-sessions.edit', $session) }}" class="text-indigo-600 hover:text-indigo-800">{{ __('ui.actions.edit') }}</a>
                                        <form method="POST" action="{{ route('admin.training-sessions.destroy', $session) }}" onsubmit="return confirm(@js(__('ui.training_sessions_page.delete_confirm')))">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800">{{ __('ui.actions.delete') }}</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-8 text-center text-gray-500">{{ __('ui.training_sessions_page.no_data') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="p-4">
                    {{ $sessions->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
