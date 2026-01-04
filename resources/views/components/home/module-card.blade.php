@props(['title', 'description', 'href' => '#', 'tag' => null])

<article class="bg-white/90 text-[#0c3483] rounded-2xl border border-gray-200 p-5 flex flex-col justify-between shadow-lg transition ring-0 hover:ring-2 hover:ring-[#0c3483] focus-visible:outline-ceeac">
    <div>
        @if($tag)
            <span class="text-[11px] uppercase tracking-[0.2em] text-[#0c3483]/70">{{ $tag }}</span>
        @endif
        <h3 class="text-lg font-semibold mt-2">{{ $title }}</h3>
        <p class="mt-1 text-sm text-[#0c3483]/70">{{ $description }}</p>
    </div>
    <a href="{{ $href }}" class="mt-4 text-sm font-semibold text-[#0c3483] inline-flex items-center gap-1">
        Explorer
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
        </svg>
    </a>
</article>
