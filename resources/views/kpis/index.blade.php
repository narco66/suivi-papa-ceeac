<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Indicateurs de Performance (KPI)') }}
            </h2>
            @can('kpis.create')
            <a href="{{ route('kpis.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                + Nouveau KPI
            </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Filtres -->
            <div class="bg-white shadow-sm rounded-lg p-4 mb-6">
                <form method="GET" action="{{ route('kpis.index') }}" class="flex flex-wrap gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Type</label>
                        <select name="type" class="rounded-md border-gray-300 shadow-sm">
                            <option value="">Tous les types</option>
                            @foreach($types as $type)
                            <option value="{{ $type }}" {{ request('type') === $type ? 'selected' : '' }}>
                                {{ ucfirst($type) }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
                        <select name="statut" class="rounded-md border-gray-300 shadow-sm">
                            <option value="">Tous</option>
                            @foreach($statuts as $statut)
                            <option value="{{ $statut }}" {{ request('statut') === $statut ? 'selected' : '' }}>
                                {{ ucfirst($statut) }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Rattachement</label>
                        <select name="rattachable_type" class="rounded-md border-gray-300 shadow-sm">
                            <option value="">Tous</option>
                            @foreach($rattachableTypes as $type => $label)
                            <option value="{{ $type }}" {{ request('rattachable_type') === $type ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Responsable</label>
                        <select name="responsable_suivi_id" class="rounded-md border-gray-300 shadow-sm">
                            <option value="">Tous</option>
                            @foreach($responsables as $responsable)
                            <option value="{{ $responsable->id }}" {{ request('responsable_suivi_id') == $responsable->id ? 'selected' : '' }}>
                                {{ $responsable->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Filtrer
                        </button>
                        <a href="{{ route('kpis.index') }}" class="ml-2 bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                            Réinitialiser
                        </a>
                    </div>
                </form>
            </div>

            <!-- Liste -->
            <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                @if($kpis->count() > 0)
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Code</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Intitulé</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Rattachement</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Valeur Actuelle / Cible</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Périodicité</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($kpis as $kpi)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $kpi->code }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ Str::limit($kpi->intitule, 50) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                @if($kpi->rattachable)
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
                                            {{ $kpi->rattachable->code ?? $kpi->rattachable->intitule }}
                                        </a>
                                    @else
                                        {{ class_basename($kpi->rattachable) }}
                                    @endif
                                @else
                                    <span class="text-gray-400">Non rattaché</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">
                                    {{ ucfirst($kpi->type) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <div class="flex items-center">
                                    <span class="font-semibold text-gray-900">{{ number_format($kpi->valeur_actuelle ?? 0, 2) }}</span>
                                    @if($kpi->valeur_cible)
                                        <span class="mx-2 text-gray-400">/</span>
                                        <span class="text-gray-600">{{ number_format($kpi->valeur_cible, 2) }}</span>
                                        @php
                                            $pourcentage = $kpi->valeur_cible > 0 ? ($kpi->valeur_actuelle / $kpi->valeur_cible) * 100 : 0;
                                        @endphp
                                        <span class="ml-2 text-xs {{ $pourcentage >= 100 ? 'text-green-600' : ($pourcentage >= 80 ? 'text-yellow-600' : 'text-red-600') }}">
                                            ({{ number_format($pourcentage, 1) }}%)
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ ucfirst($kpi->periodicite_mesure ?? 'N/A') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    @if($kpi->statut === 'actif') bg-green-100 text-green-800
                                    @elseif($kpi->statut === 'archive') bg-gray-100 text-gray-800
                                    @else bg-yellow-100 text-yellow-800
                                    @endif">
                                    {{ ucfirst($kpi->statut) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                <a href="{{ route('kpis.show', $kpi) }}" class="text-blue-600 hover:text-blue-900">Voir</a>
                                @can('kpis.edit')
                                <a href="{{ route('kpis.edit', $kpi) }}" class="text-green-600 hover:text-green-900">Modifier</a>
                                @endcan
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                    {{ $kpis->links() }}
                </div>
                @else
                <div class="p-6 text-center text-gray-500">
                    <p>Aucun KPI trouvé.</p>
                    @can('kpis.create')
                    <a href="{{ route('kpis.create') }}" class="mt-4 inline-block text-blue-600 hover:text-blue-900">
                        Créer le premier KPI
                    </a>
                    @endcan
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>


