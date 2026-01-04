@props([
    'title' => '',
    'value' => '',
    'icon' => null,
    'trend' => null, // 'up', 'down', null
    'trendValue' => null,
    'subtitle' => null,
    'color' => 'ceeac', // ceeac, success, warning, danger
    'size' => 'default' // default, large
])

@php
    $colorClasses = [
        'ceeac' => 'text-ceeac-500',
        'success' => 'text-status-success',
        'warning' => 'text-status-warning',
        'danger' => 'text-status-danger',
    ];
    $iconColor = $colorClasses[$color] ?? $colorClasses['ceeac'];
    $sizeClasses = $size === 'large' ? 'p-6' : 'p-5';
@endphp

<div class="bg-white rounded-card shadow-card {{ $sizeClasses }}">
    <div class="flex items-start justify-between">
        <div class="flex-1">
            <p class="kpi-label">{{ $title }}</p>
            <p class="kpi-value mt-2">{{ $value }}</p>
            @if($subtitle)
                <p class="text-sm text-gray-500 mt-1">{{ $subtitle }}</p>
            @endif
            @if($trend && $trendValue)
                <div class="flex items-center mt-2">
                    @if($trend === 'up')
                        <svg class="w-4 h-4 text-status-success mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                        </svg>
                        <span class="text-sm text-status-success font-medium">{{ $trendValue }}</span>
                    @else
                        <svg class="w-4 h-4 text-status-danger mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M14.707 10.293a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 111.414-1.414L9 12.586V5a1 1 0 012 0v7.586l2.293-2.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        <span class="text-sm text-status-danger font-medium">{{ $trendValue }}</span>
                    @endif
                </div>
            @endif
        </div>
        @if($icon)
            <div class="{{ $iconColor }} opacity-80">
                {!! $icon !!}
            </div>
        @endif
    </div>
</div>

