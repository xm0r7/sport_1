<x-employee-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">{{ __('ui.notifications.title') }}</h2>
                <p class="text-gray-600 mt-1">{{ __('ui.notifications.subtitle') }}</p>
            </div>
            <div class="flex items-center space-x-3 space-x-reverse">
                @if($notifications->where('read_at', null)->count() > 0)
                    <form method="POST" action="{{ route('employee.notifications.markAllRead') }}">
                        @csrf
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition-colors duration-200 text-sm">
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            {{ __('ui.notifications.mark_all_read') }}
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <x-alert type="success">{{ session('success') }}</x-alert>
            @endif

            <div class="bg-white shadow-xl sm:rounded-lg p-6">
                @include('components.notifications-list', ['routePrefix' => 'employee'])
            </div>
        </div>
    </div>
</x-employee-layout>
