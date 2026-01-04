@props([
    'status' => 'normal', // normal, vigilance, critique
    'text' => null,
    'size' => 'default' // default, small, large
])

@php
    $statusConfig = [
        'normal' => [
            'bg' => 'bg-status-success',
            'text' => 'text-white',
            'label' => 'Normal',
        ],
        'vigilance' => [
            'bg' => 'bg-status-warning',
            'text' => 'text-white',
            'label' => 'Vigilance',
        ],
        'critique' => [
            'bg' => 'bg-status-danger',
            'text' => 'text-white',
            'label' => 'Critique',
        ],
    ];
    
    $config = $statusConfig[$status] ?? $statusConfig['normal'];
    $sizeClasses = [
        'small' => 'px-2 py-1 text-xs',
        'default' => 'px-3 py-1.5 text-sm',
        'large' => 'px-4 py-2 text-base',
    ];
    $sizeClass = $sizeClasses[$size] ?? $sizeClasses['default'];
    $displayText = $text ?? $config['label'];
@endphp

<span class="inline-flex items-center {{ $config['bg'] }} {{ $config['text'] }} {{ $sizeClass }} rounded-badge font-medium">
    {{ $displayText }}
</span>

