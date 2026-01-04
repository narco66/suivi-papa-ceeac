<header class="bg-gradient-to-r from-[#08409a] to-[#0e2b66] text-white">
    <div class="max-w-6xl mx-auto px-6 py-6 flex items-center justify-between gap-6">
        <div class="flex items-center gap-3">
            <img src="{{ asset('images/ceeac-logo.png') }}" alt="Logo CEEAC" class="w-16 h-16 rounded-full border-2 border-white/70 drop-shadow">
            <div>
                <p class="text-sm font-semibold tracking-[0.2em]">CEEAC</p>
                <p class="text-2xl font-bold">SUIVI-PAPA-CEEAC</p>
            </div>
        </div>
        <nav class="hidden md:flex items-center gap-6 text-sm font-medium">
            <a href="#hero" class="hover:text-gray-200 transition">Accueil</a>
            <a href="#roles" class="hover:text-gray-200 transition">Rôles & gouvernance</a>
            <a href="#modules" class="hover:text-gray-200 transition">Fonctionnalités</a>
            <a href="#valeur" class="hover:text-gray-200 transition">Valeur ajoutée</a>
            <a href="#contact" class="hover:text-gray-200 transition">Contact & assistance</a>
        </nav>
        <div class="flex items-center gap-3">
            <a href="{{ route('login') }}" class="px-4 py-2 border border-white/50 rounded-full text-sm font-semibold hover:bg-white/20 transition">Connexion</a>
            <a href="{{ route('dashboard') }}" class="px-5 py-2 bg-white text-[#0c3483] rounded-full text-sm font-semibold hover:bg-gray-100 transition">Accès sécurisé</a>
        </div>
    </div>
</header>
