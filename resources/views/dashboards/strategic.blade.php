<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Tableau de Bord Stratégique') }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('dashboard') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Dashboard Général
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
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">PAPA Actifs</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ $stats['papas_actifs'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-green-500 rounded-md p-3">
                                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Objectifs Globaux</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ $stats['objectifs_globaux'] }}</p>
                                <p class="text-xs text-gray-500 mt-1">{{ $stats['objectifs_acheves'] }} achevés</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-purple-500 rounded-md p-3">
                                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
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
                            <div class="flex-shrink-0 bg-yellow-500 rounded-md p-3">
                                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Avancement Financier</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ number_format($stats['avancement_financier_moyen'], 1) }}%</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- KPI et Alertes -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold mb-4">KPI Stratégiques</h3>
                        <div class="mb-4">
                            <p class="text-sm text-gray-600">
                                <span class="font-semibold">{{ $stats['kpis_atteints'] }}</span> / {{ $stats['kpis_actifs'] }} KPI atteints
                            </p>
                            <div class="w-full bg-gray-200 rounded-full h-2 mt-2">
                                <div class="bg-green-600 h-2 rounded-full" style="width: {{ $stats['kpis_actifs'] > 0 ? ($stats['kpis_atteints'] / $stats['kpis_actifs']) * 100 : 0 }}%"></div>
                            </div>
                        </div>
                        @if($kpisStrategiques->count() > 0)
                        <div class="space-y-2">
                            @foreach($kpisStrategiques->take(5) as $kpi)
                            <div class="p-3 bg-gray-50 rounded-lg">
                                <div class="flex justify-between items-center">
                                    <div class="flex-1">
                                        <p class="font-medium text-sm">{{ $kpi->intitule }}</p>
                                        <p class="text-xs text-gray-500">{{ $kpi->rattachable->code ?? 'N/A' }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm font-semibold">{{ number_format($kpi->valeur_actuelle ?? 0, 1) }}</p>
                                        @if($kpi->valeur_cible)
                                        <p class="text-xs text-gray-500">/ {{ number_format($kpi->valeur_cible, 1) }}</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @else
                        <p class="text-gray-500 text-sm">Aucun KPI stratégique</p>
                        @endif
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold mb-4">Alertes Critiques</h3>
                        <div class="mb-4">
                            <p class="text-sm text-gray-600">
                                <span class="font-semibold text-red-600">{{ $stats['alertes_critiques'] }}</span> alertes critiques en cours
                            </p>
                        </div>
                        @if($alertesCritiques->count() > 0)
                        <div class="space-y-2">
                            @foreach($alertesCritiques->take(5) as $alerte)
                            <div class="p-3 bg-red-50 border-l-4 border-red-500 rounded-lg">
                                <p class="font-medium text-sm text-red-900">{{ $alerte->titre }}</p>
                                <p class="text-xs text-red-700 mt-1">{{ Str::limit($alerte->description, 60) }}</p>
                                <p class="text-xs text-gray-500 mt-1">{{ $alerte->date_detection->format('d/m/Y') }}</p>
                            </div>
                            @endforeach
                        </div>
                        @else
                        <p class="text-gray-500 text-sm">Aucune alerte critique</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Objectifs Globaux -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">Objectifs Globaux - Avancement</h3>
                    @if($objectifsGlobaux->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Code</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Intitulé</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">PAPA</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Avancement Physique</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Avancement Financier</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($objectifsGlobaux as $objectif)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $objectif->code }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-900">{{ Str::limit($objectif->intitule, 50) }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <a href="{{ route('papas.show', $objectif->papa) }}" class="text-blue-600 hover:text-blue-900">
                                            {{ $objectif->papa->annee }}
                                        </a>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <div class="flex items-center">
                                            <div class="w-16 bg-gray-200 rounded-full h-2 mr-2">
                                                <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $objectif->avancement_physique ?? 0 }}%"></div>
                                            </div>
                                            <span class="text-gray-700">{{ number_format($objectif->avancement_physique ?? 0, 1) }}%</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <div class="flex items-center">
                                            <div class="w-16 bg-gray-200 rounded-full h-2 mr-2">
                                                <div class="bg-yellow-600 h-2 rounded-full" style="width: {{ $objectif->avancement_financier ?? 0 }}%"></div>
                                            </div>
                                            <span class="text-gray-700">{{ number_format($objectif->avancement_financier ?? 0, 1) }}%</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            @if($objectif->statut === 'acheve') bg-green-100 text-green-800
                                            @elseif($objectif->statut === 'en_cours') bg-blue-100 text-blue-800
                                            @else bg-yellow-100 text-yellow-800
                                            @endif">
                                            {{ ucfirst(str_replace('_', ' ', $objectif->statut)) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <a href="{{ route('objectifs-globaux.show', $objectif) }}" class="text-blue-600 hover:text-blue-900">Voir</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <p class="text-gray-500 text-center py-4">Aucun objectif global</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
