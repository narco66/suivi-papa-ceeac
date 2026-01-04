<x-layouts.app title="Suivi structuré des actions" :showExport="true" :showDateSelector="true">
    @php
        $actions = [
            [
                'direction' => 'Commerce & Douanes',
                'action' => 'Harmoniser taxes douanières',
                'responsable' => 'Jean Dupont',
                'echeance' => '30 avril',
                'statut' => 'vigilance',
                'status' => 'vigilance',
            ],
            [
                'direction' => 'Dév. Social',
                'action' => 'Evaluation cliniq, mobile maternité',
                'responsable' => 'Marie Martin',
                'echeance' => '25 mai',
                'statut' => 'normal',
                'status' => 'normal',
            ],
            [
                'direction' => 'Paix & Sécurité',
                'action' => 'Moderniser douanes',
                'responsable' => 'Sophie Bernard',
                'echeance' => '08 mai',
                'statut' => 'critique',
                'status' => 'critique',
            ],
            [
                'direction' => 'Finance & Douanes',
                'action' => 'Stabiliser RDC',
                'responsable' => 'Pierre Durand',
                'echeance' => '28 avril',
                'statut' => 'critique',
                'status' => 'critique',
            ],
        ];
        
        $alertesPrioritaires = [
            ['title' => '▲ 2 retards liés à la perception és taxes'],
            ['title' => '• Blocage financement. projets'],
        ];
        
        $prochainesEcheances = [
            ['nom' => 'Rig. Madeléine & RDC', 'date' => '27 avril'],
            ['nom' => 'Ealuc. Santé prévention.', 'date' => '30 avril'],
            ['nom' => 'Préventions inediens du', 'date' => '30 avril'],
            ['nom' => '30 avril sitcale au cord', 'date' => '30 avril'],
        ];
        
        $progressions = [
            ['direction' => 'Commerce & Douanes', 'avancement' => 3, 'statut' => 'normal', 'details' => 'En cours - Examens conduts ROC & Congo'],
            ['direction' => 'Développement Social', 'avancement' => 42, 'statut' => 'critique', 'details' => 'Critique - Bilan zone rurale mené'],
            ['direction' => 'Paix & Sécurité', 'avancement' => 37, 'statut' => 'vigilance', 'details' => 'En cours - Rapport zones lib, échange refar'],
            ['direction' => 'Finance & Douanes', 'avancement' => 52, 'statut' => 'normal', 'details' => 'En cours - Repport zones tternes, ses sofortt'],
            ['direction' => 'Affaires Politiques', 'avancement' => 34, 'statut' => 'critique', 'details' => 'Critique - Renforcement accés & trácabi....'],
        ];
    @endphp

    <!-- Vue Gantt des Objectifs clés -->
    <x-ui.panel title="Vue Gantt des Objectifs clés" class="mb-6">
        <x-ui.table>
            <x-ui.table-header>
                <x-ui.table-header-cell>Direction</x-ui.table-header-cell>
                <x-ui.table-header-cell>Action clé</x-ui.table-header-cell>
                <x-ui.table-header-cell>Responsable</x-ui.table-header-cell>
                <x-ui.table-header-cell>Échéance</x-ui.table-header-cell>
                <x-ui.table-header-cell>Statut</x-ui.table-header-cell>
                <x-ui.table-header-cell>Status</x-ui.table-header-cell>
            </x-ui.table-header>
            <x-ui.table-body>
                @foreach($actions as $action)
                    <x-ui.table-row>
                        <x-ui.table-cell>
                            <span class="font-medium">{{ $action['direction'] }}</span>
                        </x-ui.table-cell>
                        <x-ui.table-cell>
                            <span class="text-gray-900">{{ $action['action'] }}</span>
                        </x-ui.table-cell>
                        <x-ui.table-cell>
                            <div class="flex items-center gap-2">
                                <x-ui.avatar :name="$action['responsable']" size="small" />
                                <span class="text-sm">{{ $action['responsable'] }}</span>
                            </div>
                        </x-ui.table-cell>
                        <x-ui.table-cell>
                            <span class="text-sm {{ $action['statut'] === 'critique' ? 'text-status-danger font-semibold' : ($action['statut'] === 'vigilance' ? 'text-status-warning font-semibold' : 'text-gray-600') }}">
                                {{ $action['echeance'] }}
                            </span>
                        </x-ui.table-cell>
                        <x-ui.table-cell>
                            <x-ui.badge-status status="{{ $action['statut'] }}" />
                        </x-ui.table-cell>
                        <x-ui.table-cell>
                            <x-ui.badge-status status="{{ $action['status'] }}" />
                        </x-ui.table-cell>
                    </x-ui.table-row>
                @endforeach
            </x-ui.table-body>
        </x-ui.table>
    </x-ui.panel>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <!-- Alertes prioritaires -->
        <x-ui.alert-box
            title="! Alertes prioritaires"
            :count="11"
            type="critical"
            :items="$alertesPrioritaires"
        />
        
        <!-- Prochaines échéances -->
        <x-ui.panel title="≡ Prochaines échéances">
            <div class="mb-4">
                <div class="text-2xl font-bold text-gray-900">19</div>
                <div class="text-sm text-gray-600">páión és germaine</div>
            </div>
            <div class="space-y-2">
                @foreach($prochainesEcheances as $echeance)
                    <div class="flex items-center justify-between p-2 bg-gray-50 rounded">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-status-success" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-sm text-gray-900">{{ $echeance['nom'] }}</span>
                        </div>
                        <span class="text-xs text-gray-600">{{ $echeance['date'] }}</span>
                    </div>
                @endforeach
            </div>
            <div class="mt-4">
                <a href="#" class="text-sm text-ceeac-500 hover:text-ceeac-600 font-medium">
                    Voir tous les jalons →
                </a>
            </div>
        </x-ui.panel>
        
        <!-- Espace vide pour équilibrer -->
        <div></div>
    </div>

    <!-- Direction-wise Progress -->
    <x-ui.panel title="Direction-wise Progress">
        <div class="space-y-6">
            @foreach($progressions as $prog)
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <div class="flex items-center gap-3">
                            <span class="font-semibold text-gray-900">{{ $prog['direction'] }}</span>
                            <x-ui.badge-status status="{{ $prog['statut'] }}" size="small" />
                        </div>
                        <span class="text-sm font-medium text-gray-700">{{ $prog['avancement'] }}%</span>
                    </div>
                    <x-ui.progress :value="$prog['avancement']" color="{{ $prog['statut'] === 'critique' ? 'danger' : ($prog['statut'] === 'vigilance' ? 'warning' : 'success') }}" :showLabel="false" />
                    <div class="mt-2 text-xs text-gray-600">{{ $prog['details'] }}</div>
                </div>
            @endforeach
        </div>
    </x-ui.panel>
</x-layouts.app>

