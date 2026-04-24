<x-coach-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-bold text-gray-900">{{ __('Progress Report') }} - {{ $member->full_name }}</h2>
            <div class="flex gap-2">
                <a href="{{ route('coach.members.measurements.index', $member) }}" class="px-4 py-2 bg-orange-100 text-orange-700 rounded-lg hover:bg-orange-200 transition text-sm">{{ __('Measurements') }}</a>
                <a href="{{ route('coach.members.goals.index', $member) }}" class="px-4 py-2 bg-orange-100 text-orange-700 rounded-lg hover:bg-orange-200 transition text-sm">{{ __('Goals') }}</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Summary Cards --}}
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="bg-white rounded-lg shadow p-5 text-center">
                    <div class="text-3xl font-bold text-orange-600">{{ $measurements->count() }}</div>
                    <div class="text-sm text-gray-500 mt-1">{{ __('Recorded Measurements') }}</div>
                </div>
                <div class="bg-white rounded-lg shadow p-5 text-center">
                    <div class="text-3xl font-bold text-blue-600">{{ $goals->where('status', 'active')->count() }}</div>
                    <div class="text-sm text-gray-500 mt-1">{{ __('Active Goals') }}</div>
                </div>
                <div class="bg-white rounded-lg shadow p-5 text-center">
                    <div class="text-3xl font-bold text-green-600">{{ $attendanceRate }}%</div>
                    <div class="text-sm text-gray-500 mt-1">{{ __('Attendance Rate') }}</div>
                </div>
                <div class="bg-white rounded-lg shadow p-5 text-center">
                    <div class="text-3xl font-bold text-purple-600">{{ $attendedSessions }}/{{ $totalSessions }}</div>
                    <div class="text-sm text-gray-500 mt-1">{{ __('Attended Sessions/Total') }}</div>
                </div>
            </div>

            {{-- Latest Measurement --}}
            @if($latestMeasurement)
            <div class="bg-white shadow-xl sm:rounded-lg p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">{{ __('Latest Measurement') }} ({{ $latestMeasurement->measured_at->format('Y-m-d') }})</h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @if($latestMeasurement->weight)
                    <div class="bg-orange-50 rounded-lg p-4 text-center">
                        <div class="text-2xl font-bold text-orange-700">{{ $latestMeasurement->weight }}</div>
                        <div class="text-xs text-gray-500">{{ __('Weight (kg)') }}</div>
                    </div>
                    @endif
                    @if($latestMeasurement->height)
                    <div class="bg-blue-50 rounded-lg p-4 text-center">
                        <div class="text-2xl font-bold text-blue-700">{{ $latestMeasurement->height }}</div>
                        <div class="text-xs text-gray-500">{{ __('Height (cm)') }}</div>
                    </div>
                    @endif
                    @if($latestMeasurement->muscle_mass)
                    <div class="bg-green-50 rounded-lg p-4 text-center">
                        <div class="text-2xl font-bold text-green-700">{{ $latestMeasurement->muscle_mass }}</div>
                        <div class="text-xs text-gray-500">{{ __('Muscle Mass (kg)') }}</div>
                    </div>
                    @endif
                    @if($latestMeasurement->body_fat_percentage)
                    <div class="bg-red-50 rounded-lg p-4 text-center">
                        <div class="text-2xl font-bold text-red-700">{{ $latestMeasurement->body_fat_percentage }}%</div>
                        <div class="text-xs text-gray-500">{{ __('Body Fat Percentage') }}</div>
                    </div>
                    @endif
                </div>
            </div>
            @endif

            {{-- Charts --}}
            @if($measurements->count() >= 2)
            <div class="bg-white shadow-xl sm:rounded-lg p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">{{ __('Progress Charts') }}</h3>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div>
                        <canvas id="weightChart" height="200"></canvas>
                    </div>
                    <div>
                        <canvas id="compositionChart" height="200"></canvas>
                    </div>
                </div>
            </div>
            @else
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 text-center text-yellow-700">
                {{ __('At least two measurements are required to display charts.') }}
                <a href="{{ route('coach.members.measurements.create', $member) }}" class="underline font-bold">{{ __('Add Measurement Now') }}</a>
            </div>
            @endif

            {{-- Goals --}}
            <div class="bg-white shadow-xl sm:rounded-lg p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-gray-800">{{ __('Training Goals') }}</h3>
                    <a href="{{ route('coach.members.goals.create', $member) }}" class="text-sm text-orange-600 hover:underline">+ {{ __('Add Goal') }}</a>
                </div>
                @forelse($goals as $goal)
                <div class="border-b last:border-b-0 py-3">
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="font-semibold">{{ $goal->title }}</span>
                            <span class="text-xs px-2 py-0.5 rounded-full ml-2
                                {{ $goal->status == 'active' ? 'bg-orange-100 text-orange-700' : ($goal->status == 'achieved' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600') }}">
                                {{ $goal->status == 'active' ? __('Active') : ($goal->status == 'achieved' ? __('Achieved') : __('Cancelled')) }}
                            </span>
                        </div>
                        @if($goal->target_value && $goal->current_value)
                        <span class="text-sm text-gray-600">{{ $goal->current_value }}/{{ $goal->target_value }} {{ $goal->unit }}</span>
                        @endif
                    </div>
                    @if($goal->target_value && $goal->current_value)
                    <div class="mt-2 w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-orange-500 h-2 rounded-full" style="width: {{ min($goal->progress_percentage, 100) }}%"></div>
                    </div>
                    @endif
                </div>
                @empty
                <p class="text-gray-400 text-center py-4">{{ __('No goals yet.') }}</p>
                @endforelse
            </div>

            {{-- Coaching Notes --}}
            @if($notes->count() > 0)
            <div class="bg-white shadow-xl sm:rounded-lg p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">{{ __('Latest Coaching Notes') }}</h3>
                <div class="space-y-3">
                    @foreach($notes as $note)
                    <div class="bg-gray-50 rounded-lg p-3">
                        <div class="text-sm text-gray-800">{{ $note->note }}</div>
                        <div class="text-xs text-gray-400 mt-1">{{ $note->created_at->format('Y-m-d H:i') }}</div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

        </div>
    </div>

    @if($measurements->count() >= 2)
    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script>
        const labels = @json($chartLabels);
        // Weight chart
        new Chart(document.getElementById('weightChart'), {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: @json(__('Weight (kg)')),
                    data: @json($chartWeight),
                    borderColor: '#ea580c',
                    backgroundColor: 'rgba(234,88,12,0.1)',
                    fill: true,
                    tension: 0.3
                }]
            },
            options: { responsive: true, plugins: { legend: { position: 'top' } } }
        });
        // Body composition chart
        new Chart(document.getElementById('compositionChart'), {
            type: 'line',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: @json(__('Muscle Mass (kg)')),
                        data: @json($chartMuscleMass),
                        borderColor: '#16a34a',
                        tension: 0.3
                    },
                    {
                        label: @json(__('Body Fat Percentage (%)')),
                        data: @json($chartBodyFat),
                        borderColor: '#dc2626',
                        tension: 0.3
                    }
                ]
            },
            options: { responsive: true, plugins: { legend: { position: 'top' } } }
        });
    </script>
    @endpush
    @endif
</x-coach-layout>
