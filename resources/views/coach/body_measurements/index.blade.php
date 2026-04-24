<x-coach-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">{{ __('Body Measurements') }} - {{ $member->full_name }}</h2>
                <p class="text-gray-600 mt-1">{{ __('Periodic body measurements log') }}</p>
            </div>
            <div class="flex space-x-3 space-x-reverse">
                <a href="{{ route('coach.members.measurements.create', $member) }}" class="px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition">+ {{ __('New Measurement') }}</a>
                <a href="{{ route('coach.members.progress', $member) }}" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition">{{ __('Progress Report') }}</a>
                <a href="{{ route('coach.members.show', $member) }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">← {{ __('ui.actions.back') }}</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <x-alert type="success">{{ session('success') }}</x-alert>
            @endif

            <div class="bg-white shadow-xl sm:rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gradient-to-r from-orange-500 to-amber-600 text-white">
                        <tr>
                            <th class="px-6 py-3 text-right text-xs font-medium uppercase">{{ __('Date') }}</th>
                            <th class="px-6 py-3 text-right text-xs font-medium uppercase">{{ __('Weight (kg)') }}</th>
                            <th class="px-6 py-3 text-right text-xs font-medium uppercase">{{ __('Height (cm)') }}</th>
                            <th class="px-6 py-3 text-right text-xs font-medium uppercase">{{ __('Muscle Mass (kg)') }}</th>
                            <th class="px-6 py-3 text-right text-xs font-medium uppercase">{{ __('Body Fat Percentage (%)') }}</th>
                            <th class="px-6 py-3 text-right text-xs font-medium uppercase">{{ __('Notes') }}</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($measurements as $m)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $m->measured_at->format('Y-m-d') }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $m->weight ?? '-' }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $m->height ?? '-' }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $m->muscle_mass ?? '-' }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $m->body_fat_percentage ?? '-' }}{{ $m->body_fat_percentage ? '%' : '' }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ Str::limit($m->notes, 50) ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500">{{ __('No measurements recorded yet') }}</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $measurements->links() }}</div>
        </div>
    </div>
</x-coach-layout>
