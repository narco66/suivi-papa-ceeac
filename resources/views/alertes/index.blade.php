<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Alertes') }}
            </h2>
            @can('alertes.create')
            <a href="{{ route('alertes.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                + Nouvelle Alerte
            </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Filtres -->
            <div class="bg-white shadow-sm rounded-lg p-4 mb-6">
                <form method="GET" action="{{ route('alertes.index') }}" class="flex flex-wrap gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Type</label>
                        <select name="type" class="rounded-md border-gray-300 shadow-sm">
                            <option value="">Tous les types</option>
                            @foreach($types as $type)
                            <option value="{{ $type }}" {{ request('type') === $type ? 'selected' : '' }}>
                                {{ ucfirst(str_replace('_', ' ', $type)) }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Niveau de criticité</label>
                        <select name="niveau_criticite" class="rounded-md border-gray-300 shadow-sm">
                            <option value="">Tous</option>
                            @foreach($niveauxCriticite as $niveau)
                            <option value="{{ $niveau }}" {{ request('niveau_criticite') === $niveau ? 'selected' : '' }}>
                                {{ ucfirst($niveau) }}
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
                        <select name="responsable_traitement_id" class="rounded-md border-gray-300 shadow-sm">
                            <option value="">Tous</option>
                            @foreach($responsables as $responsable)
                            <option value="{{ $responsable->id }}" {{ request('responsable_traitement_id') == $responsable->id ? 'selected' : '' }}>
                                {{ $responsable->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex items-center">
                        <label class="flex items-center">
                            <input type="checkbox" name="non_traitees" value="1" {{ request('non_traitees') ? 'checked' : '' }}
                                   class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <span class="ml-2 text-sm text-gray-700">Non traitées uniquement</span>
                        </label>
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Filtrer
                        </button>
                        <a href="{{ route('alertes.index') }}" class="ml-2 bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                            Réinitialiser
                        </a>
                    </div>
                </form>
            </div>

            <!-- Liste -->
            <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                @if($alertes->count() > 0)
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Code</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Titre</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Rattachement</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Criticité</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Détection</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($alertes as $alerte)
                        <tr class="hover:bg-gray-50 {{ $alerte->niveau_criticite === 'critique' ? 'bg-red-50' : '' }}">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $alerte->code }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">
                                <a href="{{ route('alertes.show', $alerte) }}" class="text-blue-600 hover:text-blue-900 font-medium">
                                    {{ Str::limit($alerte->titre, 50) }}
                                </a>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                @if($alerte->rattachable)
                                    @php
                                        $routeName = match(class_basename($alerte->rattachable)) {
                                            'ObjectifGlobal' => 'objectifs-globaux.show',
                                            'AxeStrategique' => 'axes-strategiques.show',
                                            'ActionPrioritaire' => 'actions-prioritaires.show',
                                            'Activite' => 'activites.show',
                                            'Tache' => 'taches.show',
                                            'Kpi' => 'kpis.show',
                                            default => null,
                                        };
                                    @endphp
                                    @if($routeName)
                                        <a href="{{ route($routeName, $alerte->rattachable) }}" class="text-blue-600 hover:text-blue-900">
                                            {{ class_basename($alerte->rattachable) }}: {{ $alerte->rattachable->code ?? $alerte->rattachable->intitule }}
                                        </a>
                                    @else
                                        {{ class_basename($alerte->rattachable) }}
                                    @endif
                                @else
                                    <span class="text-gray-400">Non rattaché</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">
                                    {{ ucfirst(str_replace('_', ' ', $alerte->type)) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    @if($alerte->niveau_criticite === 'critique') bg-red-100 text-red-800
                                    @elseif($alerte->niveau_criticite === 'eleve') bg-orange-100 text-orange-800
                                    @elseif($alerte->niveau_criticite === 'moyen') bg-yellow-100 text-yellow-800
                                    @else bg-green-100 text-green-800
                                    @endif">
                                    {{ ucfirst($alerte->niveau_criticite) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    @if($alerte->statut === 'cloturee') bg-gray-100 text-gray-800
                                    @elseif($alerte->statut === 'traitee') bg-green-100 text-green-800
                                    @elseif($alerte->statut === 'escaladee') bg-red-100 text-red-800
                                    @elseif($alerte->statut === 'notifiee') bg-blue-100 text-blue-800
                                    @else bg-yellow-100 text-yellow-800
                                    @endif">
                                    {{ ucfirst($alerte->statut) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                @if($alerte->detection_automatique)
                                <span class="text-green-600" title="Détection automatique">🤖 Auto</span>
                                @else
                                <span class="text-blue-600" title="Créée manuellement">👤 Manuel</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                <a href="{{ route('alertes.show', $alerte) }}" class="text-blue-600 hover:text-blue-900">Voir</a>
                                @can('alertes.edit')
                                <a href="{{ route('alertes.edit', $alerte) }}" class="text-green-600 hover:text-green-900">Modifier</a>
                                @endcan
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                    {{ $alertes->links() }}
                </div>
                @else
                <div class="p-6 text-center text-gray-500">
                    <p>Aucune alerte trouvée.</p>
                    @can('alertes.create')
                    <a href="{{ route('alertes.create') }}" class="mt-4 inline-block text-blue-600 hover:text-blue-900">
                        Créer la première alerte
                    </a>
                    @endcan
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>


