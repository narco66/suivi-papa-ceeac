<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ $kpi->code }} - {{ $kpi->intitule }}
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    @if($kpi->rattachable)
                        Rattaché à: {{ class_basename($kpi->rattachable) }} - {{ $kpi->rattachable->code ?? $kpi->rattachable->intitule }}
                    @else
                        Non rattaché
                    @endif
                </p>
            </div>
            <div class="flex space-x-2">
                @can('kpis.edit')
                <a href="{{ route('kpis.edit', $kpi) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                    Modifier
                </a>
                @endcan
                @can('kpis.update-valeur')
                <a href="#valeur" class="bg-purple-500 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded">
                    Mettre à jour la valeur
                </a>
                @endcan
                <a href="{{ route('kpis.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Retour
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Informations générales -->
            <div class="bg-white shadow-sm rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold mb-4">Informations générales</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-500">Code</p>
                        <p class="font-medium">{{ $kpi->code }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Statut</p>
                        <p class="font-medium">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                @if($kpi->statut === 'actif') bg-green-100 text-green-800
                                @elseif($kpi->statut === 'archive') bg-gray-100 text-gray-800
                                @else bg-yellow-100 text-yellow-800
                                @endif">
                                {{ ucfirst($kpi->statut) }}
                            </span>
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Type</p>
                        <p class="font-medium">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">
                                {{ ucfirst($kpi->type) }}
                            </span>
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Périodicité de mesure</p>
                        <p class="font-medium">{{ ucfirst($kpi->periodicite_mesure ?? 'N/A') }}</p>
                    </div>
                    @if($kpi->rattachable)
                    <div>
                        <p class="text-sm text-gray-500">Rattachement</p>
                        <p class="font-medium">
                            @php
                                $routeName = match(class_basename($kpi->rattachable)) {
                                    'ObjectifGlobal' => 'objectifs-globaux.show',
                                    'AxeStrategique' => 'axes-strategiques.show',
                                    'ActionPrioritaire' => 'actions-prioritaires.show',
                                    'Activite' => 'activites.show',
                                    default => null,
                                };
                            @endphp
                            @if($routeName)
                                <a href="{{ route($routeName, $kpi->rattachable) }}" class="text-blue-600 hover:text-blue-900">
                                    {{ class_basename($kpi->rattachable) }}: {{ $kpi->rattachable->code ?? $kpi->rattachable->intitule }}
                                </a>
                            @else
                                {{ class_basename($kpi->rattachable) }}: {{ $kpi->rattachable->code ?? $kpi->rattachable->intitule }}
                            @endif
                        </p>
                    </div>
                    @endif
                    @if($kpi->responsableSuivi)
                    <div>
                        <p class="text-sm text-gray-500">Responsable du suivi</p>
                        <p class="font-medium">{{ $kpi->responsableSuivi->name }}</p>
                    </div>
                    @endif
                    @if($kpi->methode_calcul)
                    <div>
                        <p class="text-sm text-gray-500">Méthode de calcul</p>
                        <p class="font-medium">{{ $kpi->methode_calcul }}</p>
                    </div>
                    @endif
                    @if($kpi->source_donnees)
                    <div>
                        <p class="text-sm text-gray-500">Source de données</p>
                        <p class="font-medium">{{ $kpi->source_donnees }}</p>
                    </div>
                    @endif
                    <div>
                        <p class="text-sm text-gray-500">Calcul automatique</p>
                        <p class="font-medium">
                            @if($kpi->calcul_automatique)
                                <span class="text-green-600">✓ Oui</span>
                            @else
                                <span class="text-gray-400">✗ Non</span>
                            @endif
                        </p>
                    </div>
                </div>
                @if($kpi->description)
                <div class="mt-4">
                    <p class="text-sm text-gray-500 mb-1">Description</p>
                    <p class="text-gray-900">{{ $kpi->description }}</p>
                </div>
                @endif
            </div>

            <!-- Valeurs et performance -->
            <div class="bg-white shadow-sm rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold mb-4">Valeurs et Performance</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="text-center p-4 bg-blue-50 rounded-lg">
                        <p class="text-sm text-gray-500 mb-2">Valeur Baseline</p>
                        <p class="text-2xl font-bold text-blue-600">{{ number_format($kpi->valeur_baseline ?? 0, 2) }}</p>
                    </div>
                    <div class="text-center p-4 bg-green-50 rounded-lg">
                        <p class="text-sm text-gray-500 mb-2">Valeur Cible</p>
                        <p class="text-2xl font-bold text-green-600">{{ number_format($kpi->valeur_cible ?? 0, 2) }}</p>
                    </div>
                    <div class="text-center p-4 bg-purple-50 rounded-lg">
                        <p class="text-sm text-gray-500 mb-2">Valeur Actuelle</p>
                        <p class="text-2xl font-bold text-purple-600">{{ number_format($kpi->valeur_actuelle ?? 0, 2) }}</p>
                    </div>
                </div>

                @if($kpi->valeur_cible && $kpi->valeur_cible > 0)
                <div class="mt-6">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-sm font-medium text-gray-700">Progression vers la cible</span>
                        @php
                            $pourcentage = ($kpi->valeur_actuelle / $kpi->valeur_cible) * 100;
                            $pourcentage = min(100, max(0, $pourcentage));
                        @endphp
                        <span class="text-sm font-semibold {{ $pourcentage >= 100 ? 'text-green-600' : ($pourcentage >= 80 ? 'text-yellow-600' : 'text-red-600') }}">
                            {{ number_format($pourcentage, 1) }}%
                        </span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-4">
                        <div class="h-4 rounded-full {{ $pourcentage >= 100 ? 'bg-green-600' : ($pourcentage >= 80 ? 'bg-yellow-600' : 'bg-red-600') }}" 
                             style="width: {{ $pourcentage }}%"></div>
                    </div>
                </div>
                @endif

                @if($kpi->seuil_alerte_bas || $kpi->seuil_alerte_haut)
                <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                    @if($kpi->seuil_alerte_bas)
                    <div class="p-4 border-l-4 border-red-500 bg-red-50">
                        <p class="text-sm font-medium text-red-800">Seuil d'alerte bas</p>
                        <p class="text-lg font-bold text-red-600">{{ number_format($kpi->seuil_alerte_bas, 2) }}</p>
                        @if($kpi->valeur_actuelle < $kpi->seuil_alerte_bas)
                            <p class="text-xs text-red-600 mt-1">⚠ Alerte: valeur en dessous du seuil</p>
                        @endif
                    </div>
                    @endif
                    @if($kpi->seuil_alerte_haut)
                    <div class="p-4 border-l-4 border-orange-500 bg-orange-50">
                        <p class="text-sm font-medium text-orange-800">Seuil d'alerte haut</p>
                        <p class="text-lg font-bold text-orange-600">{{ number_format($kpi->seuil_alerte_haut, 2) }}</p>
                        @if($kpi->valeur_actuelle > $kpi->seuil_alerte_haut)
                            <p class="text-xs text-orange-600 mt-1">⚠ Alerte: valeur au-dessus du seuil</p>
                        @endif
                    </div>
                    @endif
                </div>
                @endif
            </div>

            <!-- Mise à jour de la valeur -->
            @can('kpis.update-valeur')
            <div id="valeur" class="bg-white shadow-sm rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold mb-4">Mettre à jour la valeur</h3>
                <form method="POST" action="{{ route('kpis.update-valeur', $kpi) }}">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="valeur_actuelle" class="block text-sm font-medium text-gray-700 mb-1">
                                Nouvelle valeur actuelle <span class="text-red-500">*</span>
                            </label>
                            <input type="number" name="valeur_actuelle" id="valeur_actuelle" value="{{ $kpi->valeur_actuelle }}"
                                   step="0.01" min="0" required
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>
                        <div>
                            <label for="date_mesure" class="block text-sm font-medium text-gray-700 mb-1">
                                Date de mesure
                            </label>
                            <input type="date" name="date_mesure" id="date_mesure" value="{{ now()->toDateString() }}"
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>
                    </div>
                    <button type="submit" class="bg-purple-500 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded">
                        Mettre à jour
                    </button>
                </form>
                <p class="mt-2 text-xs text-gray-500">La nouvelle valeur sera ajoutée à l'historique des mesures.</p>
            </div>
            @endcan

            <!-- Historique des valeurs -->
            @if($kpi->valeurs_historiques && count($kpi->valeurs_historiques) > 0)
            <div class="bg-white shadow-sm rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Historique des valeurs</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Valeur</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach(array_reverse($kpi->valeurs_historiques) as $mesure)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ \Carbon\Carbon::parse($mesure['date'])->format('d/m/Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    {{ number_format($mesure['valeur'], 2) }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>


