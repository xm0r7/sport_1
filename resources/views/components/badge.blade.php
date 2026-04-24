@props(['variant' => 'default', 'size' => 'sm'])

@php
$sizeClasses = match($size) {
    'xs' => 'px-2 py-1 text-xs',
    'sm' => 'px-2.5 py-0.5 text-xs',
    'md' => 'px-3 py-1 text-sm',
    'lg' => 'px-4 py-1 text-base',
    default => 'px-2.5 py-0.5 text-xs'
};

$variantClasses = match($variant) {
    'success' => 'bg-green-100 text-green-800 border-green-200',
    'error' => 'bg-red-100 text-red-800 border-red-200',
    'warning' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
    'info' => 'bg-blue-100 text-blue-800 border-blue-200',
    'purple' => 'bg-purple-100 text-purple-800 border-purple-200',
    'gray' => 'bg-gray-100 text-gray-800 border-gray-200',
    default => 'bg-gray-100 text-gray-800 border-gray-200'
};
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center font-medium rounded-full border $sizeClasses $variantClasses"]) }}>
    {{ $slot }}
</span>