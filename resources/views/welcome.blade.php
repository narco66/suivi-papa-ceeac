<x-layouts.guest>
    @php
        $roles = [
            [
                'title' => 'Présidence de la Commission',
                'dashboard' => 'Tableau de bord stratégique',
                'description' => 'Vision consolidée, alertes majeures et suivi transversal des plans nationaux et régionaux.',
                'href' => route('dashboard'),
            ],
            [
                'title' => 'Vice-Présidence',
                'dashboard' => 'Pilotage transversal',
                'description' => 'Comparatifs inter-départements, reporting opérationnel et notifications de validation.',
                'href' => route('dashboard'),
            ],
            [
                'title' => 'Commissaires sectoriels',
                'dashboard' => 'Pilotes sectoriels',
                'description' => 'Suivi des objectifs globaux, actions prioritaires et programmes du secteur.',
                'href' => route('dashboard'),
            ],
            [
                'title' => 'Secrétariat Général',
                'dashboard' => 'Stratégie & orchestration',
                'description' => 'Budget, planification transverse et arbitrages de gouvernance opérationnelle.',
                'href' => route('dashboard'),
            ],
            [
                'title' => 'Directions et structures rattachées',
                'dashboard' => 'Operational dashboards',
                'description' => 'Actions détaillées, responsables identifiés et progression des tâches critiques.',
                'href' => route('dashboard'),
            ],
            [
                'title' => 'Contrôle & Audit',
                'dashboard' => 'Tableaux de contrôle',
                'description' => 'Anomalies, correctifs et traçabilité financière renforcée.',
                'href' => route('dashboard'),
            ],
        ];

        $modules = [
            ['title' => 'Planification PAPA', 'description' => 'Créer et versionner les plans annuels institutionnels.', 'tag' => 'Planification'],
            ['title' => 'Objectifs / Axes / Actions', 'description' => 'Structuration hiérarchique et responsabilisation par axe.', 'tag' => 'Structure'],
            ['title' => 'Activités & Tâches', 'description' => 'Agenda opérationnel et échéances critiques.', 'tag' => 'Opérations'],
            ['title' => 'Diagramme de Gantt', 'description' => 'Visualisation temporelle consolidée des objectifs clés.', 'tag' => 'Gantt'],
            ['title' => 'Suivi & Avancement', 'description' => 'Indicateurs physiques et financiers mis à jour en continu.', 'tag' => 'Suivi'],
            ['title' => 'Indicateurs KPI', 'description' => 'Tableaux contre-objectifs, alertes de dérive et tendances.', 'tag' => 'KPI'],
            ['title' => 'Alertes & Risques', 'description' => 'Sévérité codée, escalades et workflows de résolution.', 'tag' => 'Risques'],
            ['title' => 'Gestion documentaire', 'description' => 'Preuves, documents stratégiques et GED intégrée.', 'tag' => 'Preuves'],
            ['title' => 'Reporting institutionnel', 'description' => 'Exports PDF, synthèses exécutives et data stories.', 'tag' => 'Reporting'],
            ['title' => 'Import / Export', 'description' => 'Chargements massifs et interconnexions sécurisées.', 'tag' => 'Interop'],
            ['title' => 'Audit & Traçabilité', 'description' => 'Historique temps réel et conformité réglementaire.', 'tag' => 'Audit'],
        ];

        $values = [
            'Pilotage stratégique par les résultats',
            'Traçabilité et redevabilité sur chaque action',
            'Vision consolidée et sectorielle multi-niveaux',
            'Décision éclairée et documentation institutionnelle',
            'Transparence totale et conformité avec les partenaires',
        ];
    @endphp

    @include('partials.header')

    <main class="relative bg-[#051f48] text-white">
        <section id="hero" class="max-w-6xl mx-auto px-6 py-16 lg:py-24 space-y-10">
            <div class="bg-white/10 rounded-3xl border border-white/30 p-10 shadow-[0_30px_60px_rgba(0,0,0,0.4)]">
                <p class="text-sm uppercase tracking-[0.4em] text-white/70">Plateforme institutionnelle</p>
                <h1 class="text-4xl lg:text-5xl font-bold mt-4 leading-tight">
                    Plateforme institutionnelle de suivi et d’évaluation des Plans d’Action Prioritaires
                </h1>
                <p class="mt-4 text-lg text-white/70 max-w-3xl">
                    Gouvernance stratégique, coordination multi-niveaux et reporting transversal pour la Commission de la CEEAC.
                    SUIVI-PAPA-CEEAC est votre hub de pilotage, d’alertes et de redevabilité.
                </p>
                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center px-6 py-3 bg-white text-[#0c3483] font-semibold rounded-full shadow-lg hover:bg-gray-100 transition">
                        Accéder au tableau de bord
                    </a>
                    <a href="#modules" class="inline-flex items-center justify-center px-6 py-3 border border-white/60 rounded-full text-sm tracking-wide hover:border-white transition">
                        Découvrir les fonctionnalités
                    </a>
                </div>
            </div>
        </section>

        <section id="roles" class="max-w-6xl mx-auto px-6 py-14 space-y-8">
            <div class="flex flex-col sm:flex-row items-start justify-between gap-4">
                <div>
                    <p class="text-sm uppercase tracking-[0.4em] text-[#98bdfc]">Rôles & gouvernance</p>
                    <h2 class="text-3xl font-bold">Orientation par profil décisionnel</h2>
                </div>
                <p class="text-sm text-white/70 max-w-xl">
                    Chaque profil accède à son cockpit stratégique, avec droits, alertes et reporting adaptés à son mandat.
                </p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($roles as $role)
                    <x-home.role-card
                        :title="$role['title']"
                        :dashboard="$role['dashboard']"
                        :description="$role['description']"
                        :href="$role['href']"
                    />
                @endforeach
            </div>
        </section>

        <section id="modules" class="max-w-6xl mx-auto px-6 py-14 space-y-8 bg-white/5">
            <div>
                <p class="text-sm uppercase tracking-[0.4em] text-[#98bdfc]">Modules clés</p>
                <h2 class="text-3xl font-bold text-white">Un hub modulaire pour couvrir tout le cycle PAPA</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($modules as $module)
                    <x-home.module-card
                        :title="$module['title']"
                        :description="$module['description']"
                        :tag="$module['tag']"
                        href="{{ route('dashboard') }}"
                    />
                @endforeach
            </div>
        </section>

        <section id="valeur" class="max-w-6xl mx-auto px-6 py-14 space-y-6">
            <div class="flex flex-col sm:flex-row items-start justify-between gap-4">
                <div>
                    <p class="text-sm uppercase tracking-[0.4em] text-[#98bdfc]">Valeur ajoutée institutionnelle</p>
                    <h2 class="text-3xl font-bold">Pilotage de la crédibilité et de la transparence</h2>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($values as $value)
                    <div class="bg-white/10 border border-white/30 rounded-2xl p-6">
                        <p class="text-lg font-semibold">{{ $value }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        <section id="contact" class="max-w-6xl mx-auto px-6 py-14 space-y-6 bg-gradient-to-r from-[#0c3483] to-[#051f48]">
            <div class="bg-white/10 border border-white/30 rounded-3xl p-10">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                    <div>
                        <p class="text-sm uppercase tracking-[0.4em] text-[#98bdfc]">Orientation</p>
                        <h2 class="text-3xl font-bold">Vous êtes prêt à piloter le PAPA</h2>
                        <p class="mt-2 text-sm text-white/70">
                            Contactez votre administrateur DSI pour obtenir vos accès sécurisés et rejoindre les tableaux dédiés.
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('login') }}" class="px-5 py-3 bg-white text-[#0c3483] rounded-full font-semibold">Se connecter</a>
                        <a href="mailto:contact@ceeac.int" class="px-5 py-3 border border-white/70 rounded-full text-white">Assistance</a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    @include('partials.footer', ['source' => 'Page d’accueil institutionnelle'])
</x-layouts.guest>
