<x-layouts.app title="Suivi stratégique des programmes" :showExport="true" :showDateSelector="true">
    @php
        $objectifs = [
            [
                'programme' => 'S Commerce & Douanes',
                'objectif' => 'Simplifier processus douaniers',
                'avancement' => 72,
                'statut' => 'success',
                'priorite' => null,
            ],
            [
                'programme' => 'S Commerce & Douanes',
                'objectif' => 'Accroître commerce intrarég.',
                'avancement' => 70,
                'statut' => 'warning',
                'priorite' => null,
            ],
            [
                'programme' => 'Développement Social',
                'objectif' => 'Réduire mortalité maternelle',
                'avancement' => 67,
                'statut' => 'success',
                'priorite' => null,
            ],
            [
                'programme' => 'Paix & Sécurité',
                'objectif' => 'Moderniser douanes',
                'avancement' => 34,
                'statut' => 'success',
                'priorite' => 87,
            ],
        ];
        
        $paiementsStocks = [
            ['direction' => 'Commerce & Douanes', 'valeur' => 55, 'pourcentage' => 1],
            ['direction' => 'Développement Social', 'valeur' => 43, 'pourcentage' => 1],
            ['direction' => 'Paix & Sécurité', 'valeur' => 35, 'pourcentage' => 24],
            ['direction' => 'Affaires Politiques', 'valeur' => 8, 'pourcentage' => 11],
        ];
        
        $plansCorrectifs = [
            ['nom' => 'Harmoniser taxes douanieres °30 avril', 'date' => '30 avril', 'statut' => 'warning', 'details' => '2 retarots critiques'],
            ['nom' => 'Financer infrastructures regionales', 'date' => '3 mai', 'statut' => 'info', 'details' => 'Blocage financement'],
            ['nom' => 'Gouvernance électorale', 'date' => '15 mai', 'statut' => 'info', 'details' => 'Garante tranegarence'],
            ['nom' => 'Formation dúnique mobilé maternité', 'date' => '25 mai', 'statut' => 'success', 'details' => '2 actions impératives'],
        ];
        
        $jalonsRisque = [
            ['nom' => 'Harmoniser taxes douaniers (121k 5)', 'statut' => 'danger'],
            ['nom' => 'Evaluer marchés puisi e PIDA-intra..', 'statut' => 'warning'],
            ['nom' => 'Gestion stocks irréguiére entités (3...', 'statut' => 'success'],
            ['nom' => 'Initiatives Sociales de Red. (3 nest 4)', 'statut' => 'warning'],
        ];
    @endphp

    <!-- Vue Gantt des Objectifs clés -->
    <x-ui.panel title="Vue Gantt des Objectifs clés" class="mb-6">
        <div class="mb-4 flex items-center gap-4 flex-wrap">
            <select class="px-4 py-2 border border-gray-300 rounded-lg text-sm">
                <option>Tous les départements</option>
            </select>
            <x-ui.button variant="secondary" size="small">Prioritaire</x-ui.button>
            <x-ui.button variant="secondary" size="small">Normal</x-ui.button>
            <x-ui.button variant="secondary" size="small">Tre migl</x-ui.button>
            <input type="text" placeholder="Recherche..." class="px-4 py-2 border border-gray-300 rounded-lg text-sm flex-1 min-w-[200px]">
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead>
                    <tr class="bg-ceeac-50">
                        <th class="px-4 py-3 text-left text-xs font-semibold text-ceeac-700">Liste des</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-ceeac-700">Avancement</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-ceeac-700">Prioritaire</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-ceeac-700">Timeline</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($objectifs as $obj)
                        <tr>
                            <td class="px-4 py-3">
                                <div>
                                    <div class="font-medium text-gray-900">{{ $obj['programme'] }}</div>
                                    <div class="text-sm text-gray-600">{{ $obj['objectif'] }}</div>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <span class="text-sm font-medium">{{ $obj['avancement'] }}%</span>
                                    @if($obj['statut'] === 'success')
                                        <svg class="w-5 h-5 text-status-success" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                        </svg>
                                    @elseif($obj['statut'] === 'warning')
                                        <div class="w-5 h-5 rounded-full bg-status-warning"></div>
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                @if($obj['priorite'])
                                    <span class="text-sm font-medium">{{ $obj['priorite'] }}%</span>
                                @else
                                    <span class="text-sm text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-1">
                                    <div class="h-6 bg-status-{{ $obj['statut'] === 'success' ? 'success' : 'warning' }} rounded" style="width: {{ $obj['avancement'] }}%"></div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-ui.panel>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Paiements & Stocks -->
        <x-ui.panel title="Paiements & Stocks">
            <div class="space-y-3">
                @foreach($paiementsStocks as $item)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-status-success" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            <span class="font-medium text-gray-900">{{ $item['direction'] }}</span>
                        </div>
                        <div class="text-right">
                            <div class="text-lg font-bold text-gray-900">{{ $item['valeur'] }}</div>
                            <div class="text-xs text-gray-500">{{ $item['pourcentage'] }}%</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </x-ui.panel>
        
        <!-- Plans correctifs & Agendas -->
        <x-ui.panel title="Plans correctifs & Agendas">
            <div class="space-y-3">
                @foreach($plansCorrectifs as $plan)
                    <div class="p-3 bg-gray-50 rounded-lg">
                        <div class="flex items-start gap-2 mb-2">
                            @if($plan['statut'] === 'success')
                                <svg class="w-5 h-5 text-status-success mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                            @elseif($plan['statut'] === 'warning')
                                <svg class="w-5 h-5 text-status-warning mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                            @else
                                <div class="w-5 h-5 rounded-full bg-status-info mt-0.5"></div>
                            @endif
                            <div class="flex-1">
                                <div class="font-medium text-gray-900">{{ $plan['nom'] }}</div>
                                <div class="text-xs text-gray-600 mt-1">{{ $plan['date'] }}</div>
                                <div class="text-xs text-status-{{ $plan['statut'] === 'warning' ? 'warning' : ($plan['statut'] === 'danger' ? 'danger' : 'info') }} mt-1">
                                    {{ $plan['details'] }}
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </x-ui.panel>
        
        <!-- Prochains Jalons à risques -->
        <x-ui.panel title="Prochains Jalons à risques">
            <div class="space-y-3">
                @foreach($jalonsRisque as $jalon)
                    <div class="flex items-start gap-2 p-3 bg-gray-50 rounded-lg">
                        <div class="w-2 h-2 rounded-full bg-status-{{ $jalon['statut'] }} mt-2"></div>
                        <span class="text-sm text-gray-900 flex-1">{{ $jalon['nom'] }}</span>
                    </div>
                @endforeach
            </div>
            <div class="mt-4">
                <a href="#" class="text-sm text-ceeac-500 hover:text-ceeac-600 font-medium">
                    Voir tous les pilons →
                </a>
            </div>
        </x-ui.panel>
    </div>
</x-layouts.app>

