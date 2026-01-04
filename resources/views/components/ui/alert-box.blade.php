@props([
    'title' => 'Alertes prioritaires',
    'count' => 0,
    'type' => 'default, // default, critical, warning
    'items' => []
])

@php
    $typeClasses = [
        'default' => 'border-l-4 border-status-info bg-blue-50',
        'critical' => 'border-l-4 border-status-danger bg-red-50',
        'warning' => 'border-l-4 border-status-warning bg-yellow-50',
    ];
    $typeClass = $typeClasses[$type] ?? $typeClasses['default'];
@endphp

<div class="bg-white rounded-card shadow-card p-5">
    <div class="flex items-center justify-between mb-4">
        <h3 class="text-lg font-semibold text-gray-900">{{ $title }}</h3>
        @if($count > 0)
            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-status-danger text-white">
                {{ $count }}
            </span>
        @endif
    </div>
    
    @if(count($items) > 0)
        <ul class="space-y-2">
            @foreach($items as $item)
                <li class="flex items-start {{ $typeClass }} p-3 rounded">
                    <svg class="w-5 h-5 {{ $type === 'critical' ? 'text-status-danger' : ($type === 'warning' ? 'text-status-warning' : 'text-status-info') }} mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-900">{{ $item['title'] ?? '' }}</p>
                        @if(isset($item['description']))
                            <p class="text-xs text-gray-600 mt-1">{{ $item['description'] }}</p>
                        @endif
                    </div>
                </li>
            @endforeach
        </ul>
    @else
        <p class="text-sm text-gray-500 text-center py-4">Aucune alerte</p>
    @endif
</div>

