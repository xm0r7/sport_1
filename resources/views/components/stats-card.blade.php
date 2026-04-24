@props(['title', 'value', 'icon', 'color' => 'purple', 'trend' => null])

@php
$colorClasses = match($color) {
    'purple' => 'from-purple-500 to-indigo-600',
    'blue' => 'from-blue-500 to-cyan-600',
    'green' => 'from-green-500 to-emerald-600',
    'red' => 'from-red-500 to-pink-600',
    'yellow' => 'from-yellow-500 to-orange-600',
    default => 'from-purple-500 to-indigo-600'
};
@endphp

<div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden hover:shadow-xl transition-shadow duration-300">
    <div class="p-6">
        <div class="flex items-center justify-between">
            <div class="flex-1">
                <p class="text-sm font-medium text-gray-600 uppercase tracking-wide">{{ $title }}</p>
                <p class="text-3xl font-bold text-gray-900 mt-2">{{ $value }}</p>
                @if($trend)
                    <div class="flex items-center mt-2">
                        <span class="text-sm text-gray-500">{{ $trend }}</span>
                    </div>
                @endif
            </div>
            <div class="flex-shrink-0">
                <div class="w-12 h-12 bg-gradient-to-r {{ $colorClasses }} rounded-lg flex items-center justify-center">
                    {!! $icon !!}
                </div>
            </div>
        </div>
    </div>
    <div class="bg-gradient-to-r {{ $colorClasses }} h-1"></div>
</div>