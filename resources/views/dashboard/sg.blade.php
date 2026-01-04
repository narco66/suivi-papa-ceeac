<x-layouts.app title="Tableau de bord transversal - Secrétariat Général" :showExport="true" :showDateSelector="true">
    @php
        $kpiGlobal = [
            'value' => 78,
            'objectif' => 80,
            'programmes' => 17,
            'alertes' => 2,
        ];
        
        $objectifs = [
            ['label' => 'Objectifs en retard', 'value' => 84],
            ['label' => 'Taux d\'exécution', 'value' => 74],
            ['label' => 'Taux déboursement', 'value' => 54],
        ];
        
        $alertesOuvertes = [
            'total' => 74,
            'elevee' => 4,
            'moyenne' => 5,
        ];
        
        $actionsEnAttente = [
            'total' => 23,
            'elevee' => 4,
            'moyenne' => 5,
        ];
        
        $prioritesRisque = [
            ['nom' => 'Gouvernance électorale', 'niveau' => 3, 'color' => 'danger'],
            ['nom' => 'Infrastructure régionale', 'niveau' => 2, 'color' => 'warning'],
            ['nom' => 'Zone Libre Échange', 'niveau' => 3, 'color' => 'warning'],
            ['nom' => 'Santé maternelle', 'niveau' => 3, 'color' => 'warning'],
        ];
        
        $activitesTransverses = [
            ['label' => 'Alertes gérées', 'total' => 584, 'details' => 'Critique 19, Firstrcure 238'],
            ['label' => 'Monitorage portail', 'total' => '3000+'],
            ['label' => 'Activités clôturées', 'total' => 823, 'details' => 'Chirice 101, AjveBUR 186, Fiveaux 998'],
            ['label' => 'Stats transverses et reportings', 'total' => 2],
        ];
    @endphp

    <!-- KPI Summary -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <!-- Exécution globale -->
        <x-ui.panel>
            <div class="text-center">
                <div class="relative inline-block">
                    <svg class="transform -rotate-90 w-32 h-32">
                        <circle cx="64" cy="64" r="56" stroke="#e5e7eb" stroke-width="12" fill="none"/>
                        <circle cx="64" cy="64" r="56" stroke="#f59e0b" stroke-width="12" fill="none" 
                            stroke-dasharray="{{ (78/100)*352 }} 352" stroke-dashoffset="0"/>
                    </svg>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <div class="text-center">
                            <div class="text-3xl font-bold text-gray-900">78%</div>
                            <div class="text-xs text-gray-500">vs objectif 80%</div>
                        </div>
                    </div>
                </div>
                <div class="mt-4 text-sm text-gray-600">
                    <div>{{ $kpiGlobal['programmes'] }} programmes</div>
                    <div>{{ $kpiGlobal['alertes'] }} alertes</div>
                </div>
                <div class="mt-4 space-y-2">
                    @foreach($objectifs as $obj)
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">{{ $obj['label'] }}</span>
                            <span class="font-semibold text-gray-900">{{ $obj['value'] }}%</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </x-ui.panel>
        
        <!-- Alertes ouvertes -->
        <x-ui.panel>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Alertes ouvertes</h3>
            <div class="text-center mb-4">
                <div class="text-4xl font-bold text-status-warning">74%</div>
            </div>
            <div class="space-y-2">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 rounded-full bg-status-success"></div>
                        <span class="text-sm text-gray-600">Élevée</span>
                    </div>
                    <span class="text-sm font-medium">{{ $alertesOuvertes['elevee'] }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 rounded-full bg-status-warning"></div>
                        <span class="text-sm text-gray-600">Moyenne</span>
                    </div>
                    <span class="text-sm font-medium">{{ $alertesOuvertes['moyenne'] }}</span>
                </div>
            </div>
        </x-ui.panel>
        
        <!-- Actions en attente -->
        <x-ui.panel>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Actions en attente</h3>
            <div class="text-center mb-4">
                <div class="text-4xl font-bold text-status-warning">{{ $actionsEnAttente['total'] }}</div>
                <div class="text-sm text-gray-500 mt-1">reçues</div>
            </div>
            <div class="space-y-2">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 rounded-full bg-status-success"></div>
                        <span class="text-sm text-gray-600">Élevée</span>
                    </div>
                    <span class="text-sm font-medium">{{ $actionsEnAttente['elevee'] }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 rounded-full bg-status-warning"></div>
                        <span class="text-sm text-gray-600">Moyenne</span>
                    </div>
                    <span class="text-sm font-medium">{{ $actionsEnAttente['moyenne'] }}</span>
                </div>
            </div>
        </x-ui.panel>
    </div>

    <!-- Priorités transverses risque -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <x-ui.panel title="Priorités transverses risque">
            <div class="space-y-4">
                @foreach($prioritesRisque as $priorite)
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm font-medium text-gray-900">{{ $priorite['nom'] }}</span>
                            <x-ui.badge-status status="{{ $priorite['color'] }}" :text="'Niveau ' . $priorite['niveau']" size="small" />
                        </div>
                        <x-ui.progress :value="$priorite['niveau'] * 33" color="{{ $priorite['color'] }}" :showLabel="false" />
                    </div>
                @endforeach
            </div>
        </x-ui.panel>
        
        <!-- Activités transverses -->
        <x-ui.panel title="Activités transverses">
            <div class="space-y-4">
                @foreach($activitesTransverses as $activite)
                    <div class="flex items-start justify-between p-3 bg-gray-50 rounded-lg">
                        <div>
                            <div class="font-medium text-gray-900">{{ $activite['label'] }}</div>
                            @if(isset($activite['details']))
                                <div class="text-xs text-gray-500 mt-1">{{ $activite['details'] }}</div>
                            @endif
                        </div>
                        <div class="text-2xl font-bold text-ceeac-500">{{ $activite['total'] }}</div>
                    </div>
                @endforeach
            </div>
            
            <!-- Graphique circulaire -->
            <div class="mt-6 flex items-center justify-center">
                <div class="relative w-24 h-24">
                    <svg class="transform -rotate-90 w-24 h-24">
                        <circle cx="48" cy="48" r="42" stroke="#e5e7eb" stroke-width="8" fill="none"/>
                        <circle cx="48" cy="48" r="42" stroke="#ef4444" stroke-width="8" fill="none" 
                            stroke-dasharray="{{ (9/23)*264 }} 264" stroke-dashoffset="0"/>
                        <circle cx="48" cy="48" r="42" stroke="#f59e0b" stroke-width="8" fill="none" 
                            stroke-dasharray="{{ (11/23)*264 }} 264" stroke-dashoffset="{{ -(9/23)*264 }}"/>
                        <circle cx="48" cy="48" r="42" stroke="#10b981" stroke-width="8" fill="none" 
                            stroke-dasharray="{{ (3/23)*264 }} 264" stroke-dashoffset="{{ -(20/23)*264 }}"/>
                    </svg>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <span class="text-lg font-bold text-gray-900">9</span>
                    </div>
                </div>
            </div>
        </x-ui.panel>
    </div>
</x-layouts.app>

