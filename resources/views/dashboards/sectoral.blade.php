<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Tableau de Bord Sectoriel') }}
                @if($structureId)
                <span class="text-sm text-gray-500">- {{ Auth::user()->structure->nom ?? '' }}</span>
                @endif
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('dashboard') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Tableau de bord général
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Statistiques principales -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-blue-500 rounded-md p-3">
                                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Axes Stratégiques</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ $stats['axes_strategiques'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-green-500 rounded-md p-3">
                                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Avancement Physique</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ number_format($stats['avancement_physique_moyen'], 1) }}%</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-purple-500 rounded-md p-3">
                                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Budget Exécuté</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ number_format($stats['budget_execute_total'] / 1000000, 2) }}M</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-orange-500 rounded-md p-3">
                                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Actions Prioritaires</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ $stats['actions_prioritaires'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Axes stratégiques avec avancement -->
            @if($axesStrategiques->count() > 0)
            <div class="bg-white shadow-sm rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold mb-4">Axes Stratégiques - Avancement</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Code</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Intitulé</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Objectif Global</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Avancement Physique</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Avancement Financier</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Budget</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($axesStrategiques as $axe)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $axe->code }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ Str::limit($axe->intitule, 50) }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <a href="{{ route('objectifs-globaux.show', $axe->objectifGlobal) }}" class="text-blue-600 hover:text-blue-900">
                                        {{ $axe->objectifGlobal->code }}
                                    </a>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <div class="flex items-center">
                                        <div class="w-24 bg-gray-200 rounded-full h-2 mr-2">
                                            <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $axe->avancement_physique ?? 0 }}%"></div>
                                        </div>
                                        <span class="text-gray-700">{{ number_format($axe->avancement_physique ?? 0, 1) }}%</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <div class="flex items-center">
                                        <div class="w-24 bg-gray-200 rounded-full h-2 mr-2">
                                            <div class="bg-purple-600 h-2 rounded-full" style="width: {{ $axe->avancement_financier ?? 0 }}%"></div>
                                        </div>
                                        <span class="text-gray-700">{{ number_format($axe->avancement_financier ?? 0, 1) }}%</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    @if($axe->cout_total_estime)
                                        {{ number_format($axe->cout_total_estime / 1000000, 2) }}M XOF
                                    @else
                                        <span class="text-gray-400">N/A</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="{{ route('axes-strategiques.show', $axe) }}" class="text-blue-600 hover:text-blue-900">Voir</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

            <!-- Actions prioritaires en retard -->
            @if($actionsEnRetard->count() > 0)
            <div class="bg-white shadow-sm rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold mb-4 text-red-600">⚠️ Actions Prioritaires en Retard</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Code</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Intitulé</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Axe Stratégique</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date Fin Prévue</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Avancement</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($actionsEnRetard as $action)
                            <tr class="bg-red-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $action->code }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ Str::limit($action->intitule, 50) }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <a href="{{ route('axes-strategiques.show', $action->axeStrategique) }}" class="text-blue-600 hover:text-blue-900">
                                        {{ $action->axeStrategique->code }}
                                    </a>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    @if($action->date_fin_prevu)
                                        {{ $action->date_fin_prevu->format('d/m/Y') }}
                                    @else
                                        <span class="text-gray-400">N/A</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <div class="flex items-center">
                                        <div class="w-24 bg-gray-200 rounded-full h-2 mr-2">
                                            <div class="bg-red-600 h-2 rounded-full" style="width: {{ $action->avancement_physique ?? 0 }}%"></div>
                                        </div>
                                        <span class="text-gray-700">{{ number_format($action->avancement_physique ?? 0, 1) }}%</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="{{ route('actions-prioritaires.show', $action) }}" class="text-blue-600 hover:text-blue-900">Voir</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

            <!-- Alertes sectorielles -->
            @if($alertesSectorielles->count() > 0)
            <div class="bg-white shadow-sm rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Alertes Sectorielles</h3>
                <div class="space-y-4">
                    @foreach($alertesSectorielles as $alerte)
                    <div class="border-l-4 {{ $alerte->niveau_criticite === 'critique' ? 'border-red-500 bg-red-50' : ($alerte->niveau_criticite === 'eleve' ? 'border-orange-500 bg-orange-50' : 'border-yellow-500 bg-yellow-50') }} p-4 rounded">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <h4 class="font-semibold {{ $alerte->niveau_criticite === 'critique' ? 'text-red-900' : ($alerte->niveau_criticite === 'eleve' ? 'text-orange-900' : 'text-yellow-900') }}">
                                    {{ $alerte->titre }}
                                </h4>
                                <p class="text-sm {{ $alerte->niveau_criticite === 'critique' ? 'text-red-700' : ($alerte->niveau_criticite === 'eleve' ? 'text-orange-700' : 'text-yellow-700') }} mt-1">
                                    {{ Str::limit($alerte->description, 100) }}
                                </p>
                                <div class="flex items-center space-x-4 mt-2 text-xs {{ $alerte->niveau_criticite === 'critique' ? 'text-red-600' : ($alerte->niveau_criticite === 'eleve' ? 'text-orange-600' : 'text-yellow-600') }}">
                                    <span>{{ ucfirst($alerte->type) }}</span>
                                    <span>•</span>
                                    <span>{{ ucfirst($alerte->niveau_criticite) }}</span>
                                    <span>•</span>
                                    <span>{{ $alerte->date_detection->format('d/m/Y H:i') }}</span>
                                </div>
                            </div>
                            <a href="{{ route('alertes.show', $alerte) }}" class="ml-4 bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Voir
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>

