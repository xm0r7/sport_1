<x-coach-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">{{ __('Training Goals') }} - {{ $member->full_name }}</h2>
                <p class="text-gray-600 mt-1">{{ __('Manage member training goals') }}</p>
            </div>
            <div class="flex space-x-3 space-x-reverse">
                <a href="{{ route('coach.members.goals.create', $member) }}" class="px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition">+ {{ __('New Goal') }}</a>
                <a href="{{ route('coach.members.show', $member) }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">{{ __('Back') }}</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <x-alert type="success">{{ session('success') }}</x-alert>
            @endif

            @forelse ($goals as $goal)
            <div class="bg-white shadow-sm sm:rounded-lg p-6 border-r-4 {{ $goal->status === 'active' ? 'border-orange-500' : ($goal->status === 'achieved' ? 'border-green-500' : 'border-gray-400') }}">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <div class="flex items-center gap-3 mb-2">
                            <h3 class="text-lg font-semibold text-gray-900">{{ $goal->title }}</h3>
                            <span class="px-2 py-1 text-xs rounded-full font-medium {{ $goal->status === 'active' ? 'bg-orange-100 text-orange-800' : ($goal->status === 'achieved' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600') }}">
                                {{ $goal->status === 'active' ? __('Active') : ($goal->status === 'achieved' ? __('Achieved') : __('Cancelled')) }}
                            </span>
                        </div>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm text-gray-600">
                            <div><span class="font-medium">{{ __('Type') }}:</span> {{ match($goal->type) { 'weight_loss' => __('Weight Loss'), 'muscle_gain' => __('Muscle Gain'), 'target_weight' => __('Target Weight'), 'endurance' => __('Endurance'), 'flexibility' => __('Flexibility'), default => __('Other') } }}</div>
                            @if($goal->target_value)
                            <div><span class="font-medium">{{ __('Target') }}:</span> {{ $goal->target_value }} {{ $goal->unit }}</div>
                            @endif
                            @if($goal->current_value)
                            <div><span class="font-medium">{{ __('Current') }}:</span> {{ $goal->current_value }} {{ $goal->unit }}</div>
                            @endif
                            @if($goal->target_date)
                            <div><span class="font-medium">{{ __('Target Date') }}:</span> {{ $goal->target_date->format('Y-m-d') }}</div>
                            @endif
                        </div>
                        @if($goal->target_value && $goal->current_value)
                        <div class="mt-3">
                            <div class="flex justify-between text-xs text-gray-500 mb-1">
                                <span>{{ __('Progress') }}</span>
                                <span>{{ $goal->progress_percentage }}%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-orange-500 h-2 rounded-full" style="width: {{ min(100, $goal->progress_percentage) }}%"></div>
                            </div>
                        </div>
                        @endif
                        @if($goal->notes)
                        <p class="mt-2 text-sm text-gray-500">{{ $goal->notes }}</p>
                        @endif
                    </div>
                    <a href="{{ route('coach.goals.edit', $goal) }}" class="ml-4 px-3 py-1 text-sm bg-gray-100 text-gray-700 rounded hover:bg-gray-200 transition">{{ __('Edit') }}</a>
                </div>
            </div>
            @empty
            <div class="bg-white shadow-sm sm:rounded-lg p-8 text-center text-gray-500">
                {{ __('No training goals yet') }}
            </div>
            @endforelse

            <div class="mt-4">{{ $goals->links() }}</div>
        </div>
    </div>
</x-coach-layout>
