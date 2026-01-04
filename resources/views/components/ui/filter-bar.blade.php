@props([
    'searchPlaceholder' => 'Recherche...',
    'filters' => [],
    'showReset' => true
])

<div class="bg-white rounded-card shadow-card p-5 mb-6">
    <div class="flex flex-col md:flex-row gap-4 items-start md:items-center">
        <!-- Recherche -->
        <div class="flex-1 w-full md:w-auto">
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <input 
                    type="text" 
                    name="search" 
                    placeholder="{{ $searchPlaceholder }}"
                    class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ceeac-500 focus:border-ceeac-500"
                    value="{{ request('search') }}"
                >
            </div>
        </div>
        
        <!-- Filtres -->
        @if(count($filters) > 0)
            @foreach($filters as $filter)
                <div class="w-full md:w-auto">
                    <select 
                        name="{{ $filter['name'] ?? '' }}"
                        class="block w-full md:w-auto px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ceeac-500 focus:border-ceeac-500"
                    >
                        <option value="">{{ $filter['label'] ?? 'Tous' }}</option>
                        @if(isset($filter['options']))
                            @foreach($filter['options'] as $value => $label)
                                <option value="{{ $value }}" {{ request($filter['name']) == $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                </div>
            @endforeach
        @endif
        
        <!-- Actions -->
        <div class="flex gap-2 w-full md:w-auto">
            <button type="submit" class="inline-flex items-center px-4 py-2 bg-ceeac-500 text-white rounded-lg hover:bg-ceeac-600 transition-colors">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                </svg>
                Filtrer
            </button>
            @if($showReset)
                <a 
                    href="{{ request()->url() }}"
                    class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors"
                >
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    Réinitialiser
                </a>
            @endif
        </div>
    </div>
</div>

