@props(['class' => ''])

<div class="bg-white rounded-card shadow-card overflow-hidden {{ $class }}">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            {{ $slot }}
        </table>
    </div>
</div>

