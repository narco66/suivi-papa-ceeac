@props([
    'name' => '',
    'image' => null,
    'size' => 'default' // small, default, large
])

@php
    $sizeClasses = [
        'small' => 'w-8 h-8 text-xs',
        'default' => 'w-10 h-10 text-sm',
        'large' => 'w-12 h-12 text-base',
    ];
    $sizeClass = $sizeClasses[$size] ?? $sizeClasses['default'];
    $initials = strtoupper(collect(explode(' ', $name))->map(fn($n) => mb_substr($n, 0, 1))->take(2)->join(''));
@endphp

<div class="inline-flex items-center justify-center {{ $sizeClass }} rounded-full bg-ceeac-500 text-white font-medium">
    @if($image)
        <img src="{{ $image }}" alt="{{ $name }}" class="{{ $sizeClass }} rounded-full object-cover">
    @else
        {{ $initials }}
    @endif
</div>

