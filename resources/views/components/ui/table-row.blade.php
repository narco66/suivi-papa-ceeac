@props(['class' => '', 'hover' => true])

<tr class="{{ $hover ? 'hover:bg-gray-50 transition-colors' : '' }} {{ $class }}">
    {{ $slot }}
</tr>

