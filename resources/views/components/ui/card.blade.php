@props(['class' => '', 'hover' => false])

<div class="bg-white rounded-card shadow-card {{ $hover ? 'hover:shadow-card-hover transition-shadow duration-200' : '' }} {{ $class }}">
    {{ $slot }}
</div>

