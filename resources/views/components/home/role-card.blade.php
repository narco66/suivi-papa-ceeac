@props(['title', 'description', 'dashboard', 'cta' => 'Voir le tableau', 'href' => '#'])

<article class="bg-white/10 border border-white/20 rounded-2xl p-6 flex flex-col h-full shadow-[0_20px_40px_rgba(0,0,0,0.25)] text-white">
    <span class="text-xs uppercase tracking-[0.3em] text-white/60 mb-2">{{ $dashboard }}</span>
    <h3 class="text-xl font-semibold tracking-wide">{{ $title }}</h3>
    <p class="mt-2 text-sm text-white/70 leading-relaxed flex-1">{{ $description }}</p>
    <a href="{{ $href }}" class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-white underline hover:text-gray-100" aria-label="Voir le tableau de {{ $title }}">
        {{ $cta }}
        <span aria-hidden="true">→</span>
    </a>
</article>
