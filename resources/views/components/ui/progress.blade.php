@props([
    'value' => 0,
    'max' => 100,
    'color' => 'ceeac', // ceeac, success, warning, danger
    'showLabel' => true,
    'size' => 'default' // default, small, large
])

@php
    $percentage = min(100, max(0, ($value / $max) * 100));
    $colorClasses = [
        'ceeac' => 'bg-ceeac-500',
        'success' => 'bg-status-success',
        'warning' => 'bg-status-warning',
        'danger' => 'bg-status-danger',
    ];
    $bgColor = $colorClasses[$color] ?? $colorClasses['ceeac'];
    $heightClasses = [
        'small' => 'h-2',
        'default' => 'h-3',
        'large' => 'h-4',
    ];
    $height = $heightClasses[$size] ?? $heightClasses['default'];
@endphp

<div class="w-full">
    @if($showLabel)
        <div class="flex justify-between items-center mb-1">
            <span class="text-sm font-medium text-gray-700">{{ $value }}%</span>
            @if($max != 100)
                <span class="text-xs text-gray-500">/ {{ $max }}%</span>
            @endif
        </div>
    @endif
    <div class="w-full bg-gray-200 rounded-full overflow-hidden {{ $height }}">
        <div class="{{ $bgColor }} h-full rounded-full transition-all duration-500 ease-out" style="width: {{ $percentage }}%"></div>
    </div>
</div>

