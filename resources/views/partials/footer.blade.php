<footer class="bg-[#0c3483] text-white px-6 py-8">
    <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
        <div>
            <p class="font-semibold uppercase tracking-widest mb-2">Institution</p>
            <p>Commission de la CEEAC</p>
            <p>Planification & suivi des actions prioritaires</p>
        </div>
        <div>
            <p class="font-semibold uppercase tracking-widest mb-2">Confidentialité & sécurité</p>
            <p>Document interne – Ne pas diffuser sans autorisation.</p>
            <p>Accès sécurisé réservé aux utilisateurs authentifiés.</p>
        </div>
        <div>
            <p class="font-semibold uppercase tracking-widest mb-2">Mentions</p>
            <p>&copy; {{ date('Y') }} Commission de la CEEAC.</p>
            <p>Source : Suivi Plan PAPA – Document institutionnel</p>
            @if(isset($source))
                <p>Ref : {{ $source }}</p>
            @endif
        </div>
    </div>
</footer>

