<x-layouts.app title="Tableau de bord de Direction" :showExport="true" :showDateSelector="true">
    @php
        $kpiEchanges = [
            'value' => 71,
            'objectif' => 80,
            'programmes' => 4,
            'retards' => 0,
            'alertes' => 2,
        ];
        
        $objectifs = [
            ['nom' => 'Harmoniser taxes douanières', 'avancement' => 84, 'color' => 'success'],
            ['nom' => 'Augm. commerce intrarég.', 'avancement' => 72, 'color' => 'success'],
            ['nom' => 'Faciliter exportations', 'avancement' => 54, 'color' => 'warning'],
        ];
        
        $exportations = [
            'montant' => '330 M $',
            'croissance' => 9,
            'statut' => 'En cours',
        ];
        
        $reclamations = [
            'total' => 124,
            'bloquees' => 18,
        ];
        
        $programmes = [
            ['nom' => 'Zone de Libre-Échange', 'statut' => 'En cours', 'execution' => 61, 'alertes' => 3],
            ['nom' => 'Simplification Douanière', 'statut' => 'En cours', 'execution' => 56, 'alertes' => 1],
            ['nom' => 'Transparence & Conformité', 'statut' => 'En cours', 'execution' => 78, 'alertes' => 1],
            ['nom' => 'Formation & Capacités', 'statut' => 'À démarrer', 'execution' => 32, 'alertes' => 1],
        ];
        
        $objectifsRisque = [
            ['nom' => 'Harmoniser taxes douanières', 'details' => ['6.s: Kinchasa', '2:a: Korghgos']],
            ['nom' => 'Réclamations bâtiments douanes', 'details' => ['1r.npages: 6qua/tatxe', '2:al: Progt eimptinag']],
            ['nom' => 'Augm. commerce e-commerce Afrique', 'details' => ['89: Zone Libre-échange', '6: A demarmer']],
        ];
        
        $tachesCritiques = [
            ['nom' => 'Levée tarifs interpendants (30 avril)', 'color' => 'success'],
            ['nom' => 'Bapport harmonisation 1axes, 04 mai', 'color' => 'warning'],
            ['nom' => 'Form, superviseurs Brazzavils: 05 mai', 'color' => 'danger'],
        ];
    @endphp

    <!-- KPI Principal -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <!-- Gestion des échanges commerciaux -->
        <x-ui.panel>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Gestion des échanges commerciaux</h3>
            <div class="text-center mb-4">
                <div class="relative inline-block">
                    <svg class="transform -rotate-90 w-32 h-32">
                        <circle cx="64" cy="64" r="56" stroke="#e5e7eb" stroke-width="12" fill="none"/>
                        <circle cx="64" cy="64" r="56" stroke="#f59e0b" stroke-width="12" fill="none" 
                            stroke-dasharray="{{ (71/100)*352 }} 352" stroke-dashoffset="0"/>
                    </svg>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <div class="text-center">
                            <div class="text-3xl font-bold text-gray-900">71%</div>
                            <div class="text-xs text-gray-500">vs objectif 80%</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="space-y-2 text-sm">
                <div>{{ $kpiEchanges['programmes'] }} programmes</div>
                <div>▲ {{ $kpiEchanges['retards'] }} retards critiques</div>
                <div>▲ {{ $kpiEchanges['alertes'] }} alertes</div>
            </div>
            <div class="mt-4 space-y-3">
                @foreach($objectifs as $obj)
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="text-gray-600">{{ $obj['nom'] }}</span>
                            <span class="font-semibold text-gray-900">{{ $obj['avancement'] }}%</span>
                        </div>
                        <x-ui.progress :value="$obj['avancement']" color="{{ $obj['color'] }}" :showLabel="false" />
                    </div>
                @endforeach
            </div>
        </x-ui.panel>
        
        <!-- Chiffres exportations -->
        <x-ui.panel>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Chiffres exportations régionales</h3>
            <div class="text-center">
                <div class="text-4xl font-bold text-ceeac-500 mb-2">{{ $exportations['montant'] }}</div>
                <div class="flex items-center justify-center gap-2 text-status-success mb-4">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                    </svg>
                    <span class="font-semibold">{{ $exportations['croissance'] }}%</span>
                    <span class="text-sm">cette année</span>
                </div>
                <div class="flex items-center justify-center gap-2">
                    <div class="w-2 h-2 rounded-full bg-status-success"></div>
                    <span class="text-sm text-gray-600">{{ $exportations['statut'] }}</span>
                </div>
            </div>
        </x-ui.panel>
        
        <!-- Réclamations -->
        <x-ui.panel>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Réclamations bâtiments douanes</h3>
            <div class="text-center mb-4">
                <div class="text-4xl font-bold text-gray-900">{{ $reclamations['total'] }}</div>
                <div class="text-sm text-gray-500 mt-1">reçues ce mois</div>
            </div>
            <div class="text-center mb-4">
                <div class="text-lg font-semibold text-status-danger">▲ +{{ $reclamations['bloquees'] }} bloquées</div>
            </div>
            <div class="flex justify-center gap-2">
                <div class="w-3 h-3 rounded-full bg-status-success"></div>
                <div class="w-3 h-3 rounded-full bg-status-success"></div>
                <div class="w-3 h-3 rounded-full bg-status-success"></div>
                <div class="w-3 h-3 rounded-full bg-status-warning"></div>
                <div class="w-3 h-3 rounded-full bg-status-danger"></div>
            </div>
        </x-ui.panel>
    </div>

    <!-- Programmes de la Direction -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <x-ui.panel title="Programmes de la Direction">
            <x-ui.table>
                <x-ui.table-header>
                    <x-ui.table-header-cell>Programme</x-ui.table-header-cell>
                    <x-ui.table-header-cell>Objectifs</x-ui.table-header-cell>
                    <x-ui.table-header-cell>Exécution</x-ui.table-header-cell>
                    <x-ui.table-header-cell>Alertes</x-ui.table-header-cell>
                </x-ui.table-header>
                <x-ui.table-body>
                    @foreach($programmes as $prog)
                        <x-ui.table-row>
                            <x-ui.table-cell>
                                <div>
                                    <div class="font-medium">{{ $prog['nom'] }}</div>
                                    <div class="text-xs text-gray-500">{{ $prog['statut'] }}</div>
                                </div>
                            </x-ui.table-cell>
                            <x-ui.table-cell>
                                <x-ui.progress :value="$prog['execution']" color="success" :showLabel="true" />
                            </x-ui.table-cell>
                            <x-ui.table-cell>
                                <span class="text-sm font-medium">{{ $prog['execution'] }}%</span>
                            </x-ui.table-cell>
                            <x-ui.table-cell>
                                <span class="text-status-danger font-semibold">▲ {{ $prog['alertes'] }}</span>
                            </x-ui.table-cell>
                        </x-ui.table-row>
                    @endforeach
                </x-ui.table-body>
            </x-ui.table>
        </x-ui.panel>
        
        <!-- Objectifs prioritaires à risques -->
        <x-ui.panel title="Objectifs prioritaires à risques">
            <div class="space-y-4">
                @foreach($objectifsRisque as $obj)
                    <div class="p-3 bg-gray-50 rounded-lg">
                        <div class="font-medium text-gray-900 mb-2">{{ $obj['nom'] }}</div>
                        @foreach($obj['details'] as $detail)
                            <div class="text-sm text-gray-600 ml-4">{{ $detail }}</div>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </x-ui.panel>
    </div>

    <!-- Tâches critiques -->
    <x-ui.panel title="Tâches critiques à piloter">
        <div class="space-y-3">
            @foreach($tachesCritiques as $tache)
                <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                    <div class="w-3 h-3 rounded-full bg-status-{{ $tache['color'] }}"></div>
                    <span class="text-sm text-gray-900">{{ $tache['nom'] }}</span>
                </div>
            @endforeach
        </div>
    </x-ui.panel>
</x-layouts.app>

