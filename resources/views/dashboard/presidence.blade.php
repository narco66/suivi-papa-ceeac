<x-layouts.app title="Tableau de bord stratégique — Présidence" :showExport="true" :showDateSelector="true">
    @php
        $kpis = [
            ['title' => 'Exécution globale', 'value' => '78%', 'subtitle' => 'vs objectif 80%', 'color' => 'warning', 'icon' => '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>'],
            ['title' => 'Programmes actifs', 'value' => '16', 'color' => 'ceeac', 'icon' => '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>'],
            ['title' => 'Retards critiques', 'value' => '5', 'subtitle' => '> 30 jours', 'color' => 'danger', 'icon' => '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>'],
            ['title' => 'Alertes majeures', 'value' => '13', 'color' => 'danger', 'icon' => '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>'],
        ];

        $santeProgrammes = [
            ['label' => 'On-track', 'value' => 8, 'color' => 'success'],
            ['label' => 'À risque', 'value' => 5, 'color' => 'warning'],
            ['label' => 'Critique', 'value' => 3, 'color' => 'danger'],
        ];

        $alertes = [
            ['critique' => 4, 'elevee' => 4, 'moyenne' => 5],
        ];

        $departements = [
            ['nom' => 'Affaires Politiques', 'avancement' => 82, 'retards' => 1, 'alertes' => 1, 'retardsColor' => 'warning', 'alertesColor' => 'success'],
            ['nom' => 'Commerce & Douanes', 'avancement' => 70, 'retards' => 1, 'alertes' => 0, 'retardsColor' => 'warning', 'alertesColor' => 'success'],
            ['nom' => 'Développement Social', 'avancement' => 76, 'retards' => 2, 'alertes' => 2, 'retardsColor' => 'danger', 'alertesColor' => 'danger'],
            ['nom' => 'Infrastructures', 'avancement' => 75, 'retards' => 0, 'alertes' => 2, 'retardsColor' => 'success', 'alertesColor' => 'danger'],
            ['nom' => 'Finances & Budget', 'avancement' => 82, 'retards' => 1, 'alertes' => 1, 'retardsColor' => 'warning', 'alertesColor' => 'success'],
        ];

        $alertesPrioritaires = [
            ['code' => 'AD', 'description' => 'Programme de gouvernance électorale...', 'criticite' => 'warning'],
            ['code' => 'DC2', 'description' => 'Financement infrastructures régionales...', 'criticite' => 'danger'],
            ['code' => 'De1', 'description' => 'Gom-a. Doui, frimpress', 'criticite' => 'danger'],
            ['code' => 'GGA', 'description' => 'Infrastructures', 'criticite' => 'warning'],
            ['code' => 'AP', 'description' => 'Sécurité frontalière en RDC', 'criticite' => 'warning'],
        ];
    @endphp

    <div class="space-y-6">
        <div class="alert-strip">
            <div>
                <strong>Actualités</strong> — Mise à jour {{ now()->format('d/m/Y H:i') }}
            </div>
            <div class="flex items-center gap-2 text-sm">
                <span>Brazzaville</span>
                <span class="status-badge status-warning">Vigilance</span>
                <span class="status-badge status-normal">Normal</span>
                <span class="status-badge status-critical">Critique</span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($kpis as $kpi)
                <div class="kpi-tile">
                    <div>
                        <p class="kpi-label">{{ $kpi['title'] }}</p>
                        <p class="kpi-value">{{ $kpi['value'] }}</p>
                        @if(!empty($kpi['subtitle']))
                            <p class="text-sm text-white/70">{{ $kpi['subtitle'] }}</p>
                        @endif
                    </div>
                    <div class="text-white/80">
                        {!! $kpi['icon'] !!}
                    </div>
                </div>
            @endforeach
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="dashboard-card">
                <h2 class="bold-title mb-4">Santé programmes</h2>
                <div class="space-y-4">
                    @foreach($santeProgrammes as $item)
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-semibold text-white/70">{{ $item['label'] }}</span>
                            <div class="flex items-center gap-3">
                                <span class="text-2xl font-bold text-white">{{ $item['value'] }}</span>
                                <span class="w-4 h-4 rounded-full
                                    @if($item['color'] === 'success') status-normal
                                    @elseif($item['color'] === 'warning') status-warning
                                    @else status-critical
                                    @endif"></span>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="card-footer">
                    <span>Lecture stratégique - Présidence</span>
                    <span>Source : Suivi Plan PAPA</span>
                </div>
            </div>

            <div class="dashboard-card">
                <h2 class="bold-title mb-4">Alertes majeures</h2>
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-white/80">Critique</span>
                        <span class="status-badge status-critical">{{ $alertes[0]['critique'] }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-white/80">Élevée</span>
                        <span class="status-badge status-warning">{{ $alertes[0]['elevee'] }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-white/80">Moyenne</span>
                        <span class="status-badge status-normal">{{ $alertes[0]['moyenne'] }}</span>
                    </div>
                </div>
                <div class="card-footer">
                    <span>Cartographie des alertes</span>
                    <span>Priorités CEEAC</span>
                </div>
            </div>

            <div class="dashboard-card">
                <h2 class="bold-title mb-4">Alertes par criticité</h2>
                <div class="flex items-center justify-center">
                    <div class="relative w-32 h-32">
                        <svg class="transform -rotate-90 w-32 h-32">
                            <circle cx="64" cy="64" r="56" stroke="#e5e7eb" stroke-width="12" fill="none"/>
                            <circle cx="64" cy="64" r="56" stroke="#ef4444" stroke-width="12" fill="none"
                                stroke-dasharray="{{ (4/18)*352 }} 352" stroke-dashoffset="0"/>
                            <circle cx="64" cy="64" r="56" stroke="#f59e0b" stroke-width="12" fill="none"
                                stroke-dasharray="{{ (4/18)*352 }} 352" stroke-dashoffset="{{ -(4/18)*352 }}"/>
                            <circle cx="64" cy="64" r="56" stroke="#10b981" stroke-width="12" fill="none"
                                stroke-dasharray="{{ (10/18)*352 }} 352" stroke-dashoffset="{{ -(8/18)*352 }}"/>
                        </svg>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <span class="text-2xl font-bold text-white">18</span>
                        </div>
                    </div>
                </div>
                <div class="mt-4 space-y-3 text-sm text-white/80">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-status-critical"></span>
                        <span>Critique : 4</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-status-warning"></span>
                        <span>Élevée : 4</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-status-normal"></span>
                        <span>Moyenne : 10</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
            <div class="dashboard-card dashboard-card-light">
                <h2 class="bold-title mb-4 text-black">Vue synthétique par département</h2>
                <div class="space-y-4">
                    @foreach($departements as $dept)
                        <div class="flex items-center justify-between gap-4">
                            <div class="flex-1">
                                <p class="text-base font-semibold text-black">{{ $dept['nom'] }}</p>
                                <div class="h-2 bg-gray-200 rounded-full overflow-hidden mt-2">
                                    <div class="h-full rounded-full bg-gradient-to-r from-green-500 to-blue-600" style="width: {{ $dept['avancement'] }}%;"></div>
                                </div>
                            </div>
                            <div class="flex flex-col items-end gap-1">
                                <span class="text-xs uppercase tracking-wide text-black/60">Retards</span>
                                <span class="status-badge
                                    @if($dept['retardsColor'] === 'warning') status-warning
                                    @elseif($dept['retardsColor'] === 'danger') status-critical
                                    @else status-normal
                                    @endif">
                                    {{ $dept['retards'] }}
                                </span>
                            </div>
                            <div class="flex flex-col items-end gap-1">
                                <span class="text-xs uppercase tracking-wide text-black/60">Alertes</span>
                                <span class="status-badge
                                    @if($dept['alertesColor'] === 'warning') status-warning
                                    @elseif($dept['alertesColor'] === 'danger') status-critical
                                    @else status-normal
                                    @endif">
                                    {{ $dept['alertes'] }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="dashboard-card dashboard-card-light">
                <h2 class="bold-title mb-4 text-black">Alertes & escalades prioritaires</h2>
                <div class="space-y-4">
                    @foreach($alertesPrioritaires as $alerte)
                        <div class="flex items-center justify-between gap-3 p-4 bg-gray-100 rounded-lg border border-gray-200">
                            <div>
                                <span class="text-xs font-semibold uppercase tracking-wider text-gray-500">{{ $alerte['code'] }}</span>
                                <p class="text-sm text-black">{{ $alerte['description'] }}</p>
                            </div>
                            <span class="status-badge
                                @if($alerte['criticite'] === 'warning') status-warning
                                @elseif($alerte['criticite'] === 'danger') status-critical
                                @else status-normal
                                @endif">
                                {{ ucfirst($alerte['criticite']) }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
