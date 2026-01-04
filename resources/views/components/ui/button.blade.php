@props([
    'variant' => 'primary', // primary, secondary, ghost, danger
    'size' => 'default', // small, default, large
    'type' => 'button',
    'icon' => null,
    'href' => null,
])

@php
    $variantClasses = [
        'primary' => 'bg-ceeac-500 text-white hover:bg-ceeac-600',
        'secondary' => 'bg-gray-100 text-gray-700 hover:bg-gray-200',
        'ghost' => 'bg-transparent text-gray-700 hover:bg-gray-100',
        'danger' => 'bg-status-danger text-white hover:bg-red-600',
    ];
    $sizeClasses = [
        'small' => 'px-3 py-1.5 text-sm',
        'default' => 'px-4 py-2 text-base',
        'large' => 'px-6 py-3 text-lg',
    ];
    $baseClasses = 'inline-flex items-center justify-center rounded-lg font-medium transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-ceeac-500';
    $classes = $baseClasses . ' ' . ($variantClasses[$variant] ?? $variantClasses['primary']) . ' ' . ($sizeClasses[$size] ?? $sizeClasses['default']);
@endphp

@if($href)
    <a href="{{ $href }}" class="{{ $classes }}" {{ $attributes }}>
        @if($icon)
            <span class="mr-2">{!! $icon !!}</span>
        @endif
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" class="{{ $classes }}" {{ $attributes }}>
        @if($icon)
            <span class="mr-2">{!! $icon !!}</span>
        @endif
        {{ $slot }}
    </button>
@endif

