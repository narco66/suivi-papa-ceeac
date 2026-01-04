@props([
    'title' => null,
    'class' => '',
    'actions' => null
])

<div class="bg-white rounded-card shadow-card p-6 {{ $class }}">
    @if($title || $actions)
        <div class="flex items-center justify-between mb-4">
            @if($title)
                <h3 class="text-lg font-semibold text-gray-900">{{ $title }}</h3>
            @endif
            @if($actions)
                <div class="flex items-center gap-2">
                    {{ $actions }}
                </div>
            @endif
        </div>
    @endif
    <div>
        {{ $slot }}
    </div>
</div>

