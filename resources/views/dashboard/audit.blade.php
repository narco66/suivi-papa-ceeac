<x-layouts.app title="Tableau de bord contrôle & audit" :showExport="true" :showDateSelector="true">
    @php
        $activitesControle = [
            'missions' => 14,
            'audits' => 29,
            'progression' => 72,
            'objectif' => 80,
            'evaluations' => 9,
            'rapports' => 35,
            'recommandations' => 181,
        ];
        
        $anomalies = [
            'total' => 124,
            'critique' => 26,
            'elevee' => 38,
            'moderee' => 60,
        ];
        
        $paiementsStocks = [
            'controles' => '2.1 M $',
            'paiements_irreg' => '318k $',
            'stocks_irreg' => '128k $',
        ];
        
        $correctifs = [
            'total' => 58,
            'critiques' => 8,
            'critiques_en_cours' => 18,
            'ouverts' => 74,
            'ouverts_en_cours' => 74,
        ];
        
        $topAnomalies = [
            ['nom' => 'Libérations paiements irréguliers (191k $)', 'montant' => '191k $'],
            ['nom' => 'Marchés publico nen confernes (5 proyits)', 'details' => '5 projets'],
            ['nom' => 'Gestion stocks irrégulére entiiés (3 contrds)', 'details' => '3 contrôles'],
        ];
        
        $directives = [
            ['nom' => 'Présenter plan proritén', 'echeance' => '29/04'],
            ['nom' => 'Spacitic ir saports', 'echeance' => '23/04'],
            ['nom' => 'Flaus Sanquilt Pesue Valttrite', 'echeance' => null],
        ];
    @endphp

    <!-- Activités de Contrôle -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <x-ui.panel>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Activités de Contrôle</h3>
            <div class="text-center mb-4">
                <div class="text-2xl font-bold text-gray-900 mb-1">{{ $activitesControle['missions'] }}</div>
                <div class="text-sm text-gray-600">missions en cours</div>
            </div>
            <div class="text-center mb-4">
                <div class="text-2xl font-bold text-gray-900 mb-1">{{ $activitesControle['audits'] }}</div>
                <div class="text-sm text-gray-600">audits réalisés</div>
                <div class="text-xs text-gray-500 mt-1">YY7: Jan - Avril</div>
            </div>
            <div class="text-center mb-4">
                <div class="relative inline-block">
                    <svg class="transform -rotate-90 w-24 h-24">
                        <circle cx="48" cy="48" r="42" stroke="#e5e7eb" stroke-width="8" fill="none"/>
                        <circle cx="48" cy="48" r="42" stroke="#10b981" stroke-width="8" fill="none" 
                            stroke-dasharray="{{ (72/100)*264 }} 264" stroke-dashoffset="0"/>
                    </svg>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <div class="text-center">
                            <div class="text-xl font-bold text-gray-900">72%</div>
                            <div class="text-xs text-gray-500">vs objectif 80%</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="space-y-2 text-sm">
                <div>Évaluations de risques {{ $activitesControle['evaluations'] }} prévues</div>
                <div>Rapports finalisés {{ $activitesControle['rapports'] }} total</div>
                <div>Recommandations contrôles {{ $activitesControle['recommandations'] }} en tout</div>
            </div>
        </x-ui.panel>
        
        <!-- Synthèse Anomalies -->
        <x-ui.panel>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Synthèse Anomalies</h3>
            <div class="text-center mb-4">
                <div class="text-4xl font-bold text-gray-900">{{ $anomalies['total'] }}</div>
                <div class="text-sm text-gray-600">anomalies détectées</div>
            </div>
            <div class="space-y-3">
                <div class="flex items-center justify-between p-3 bg-red-50 rounded-lg">
                    <div class="flex items-center gap-2">
                        <div class="w-4 h-4 rounded-full bg-status-danger"></div>
                        <span class="text-sm font-medium text-gray-900">Critique</span>
                    </div>
                    <span class="text-lg font-bold text-status-danger">{{ $anomalies['critique'] }}</span>
                </div>
                <div class="flex items-center justify-between p-3 bg-orange-50 rounded-lg">
                    <div class="flex items-center gap-2">
                        <div class="w-4 h-4 rounded-full bg-status-warning"></div>
                        <span class="text-sm font-medium text-gray-900">Élevée</span>
                    </div>
                    <span class="text-lg font-bold text-status-warning">{{ $anomalies['elevee'] }}</span>
                </div>
                <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                    <div class="flex items-center gap-2">
                        <div class="w-4 h-4 rounded-full bg-status-success"></div>
                        <span class="text-sm font-medium text-gray-900">Modérée</span>
                    </div>
                    <span class="text-lg font-bold text-status-success">{{ $anomalies['moderee'] }}</span>
                </div>
            </div>
        </x-ui.panel>
        
        <!-- Paiements & Stocks -->
        <x-ui.panel>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Paiements & Stocks</h3>
            <div class="space-y-4">
                <div>
                    <div class="text-sm text-gray-600 mb-1">FyT:</div>
                    <div class="text-2xl font-bold text-ceeac-500">{{ $paiementsStocks['controles'] }}</div>
                    <div class="text-xs text-gray-500">contrôlés</div>
                </div>
                <div>
                    <div class="text-sm text-gray-600 mb-1">Paiements irrég:</div>
                    <div class="text-xl font-bold text-status-danger">{{ $paiementsStocks['paiements_irreg'] }}</div>
                    <div class="text-xs text-gray-500">issues</div>
                </div>
                <div>
                    <div class="text-sm text-gray-600 mb-1">Stocks irrég:</div>
                    <div class="text-xl font-bold text-status-warning">{{ $paiementsStocks['stocks_irreg'] }}</div>
                    <div class="text-xs text-gray-500">en cause</div>
                </div>
            </div>
        </x-ui.panel>
    </div>

    <!-- Plans correctifs -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <x-ui.panel title="Plans correctifs & Agendas">
            <div class="mb-4">
                <div class="text-2xl font-bold text-gray-900">{{ $correctifs['total'] }}</div>
                <div class="text-sm text-gray-600">Correctifs à piloter</div>
            </div>
            <div class="space-y-4">
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm font-medium text-gray-900">Correctifs critiques {{ $correctifs['critiques'] }}</span>
                        <span class="text-sm text-gray-600">{{ $correctifs['critiques_en_cours'] }} en cours</span>
                    </div>
                    <x-ui.progress :value="($correctifs['critiques_en_cours'] / $correctifs['critiques']) * 100" color="danger" :showLabel="false" />
                </div>
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm font-medium text-gray-900">Correctifs ouverts</span>
                        <span class="text-sm text-gray-600">{{ $correctifs['ouverts_en_cours'] }} en cours</span>
                    </div>
                    <x-ui.progress :value="($correctifs['ouverts_en_cours'] / $correctifs['ouverts']) * 100" color="warning" :showLabel="false" />
                </div>
            </div>
        </x-ui.panel>
        
        <x-ui.panel title="Directives de conformité">
            <div class="text-sm font-semibold text-gray-700 mb-4">Cette semaine</div>
            <div class="space-y-3">
                @foreach($directives as $directive)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <span class="text-sm text-gray-900">{{ $directive['nom'] }}</span>
                        @if($directive['echeance'])
                            <span class="text-xs font-medium text-gray-600">Échéance {{ $directive['echeance'] }}</span>
                        @endif
                    </div>
                @endforeach
            </div>
        </x-ui.panel>
    </div>

    <!-- Top anomalies -->
    <x-ui.panel title="Top anomalies détectées">
        <div class="space-y-3">
            @foreach($topAnomalies as $anomalie)
                <div class="p-3 bg-gray-50 rounded-lg">
                    <div class="font-medium text-gray-900">{{ $anomalie['nom'] }}</div>
                    @if(isset($anomalie['details']))
                        <div class="text-sm text-gray-600 mt-1">{{ $anomalie['details'] }}</div>
                    @endif
                </div>
            @endforeach
        </div>
    </x-ui.panel>
</x-layouts.app>

