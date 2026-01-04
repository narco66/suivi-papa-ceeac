<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Preuves de Résultats') }}
            </h2>
            @can('preuves.create')
            <a href="{{ route('preuves.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                + Nouvelle Preuve
            </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Filtres -->
            <div class="bg-white shadow-sm rounded-lg p-4 mb-6">
                <form method="GET" action="{{ route('preuves.index') }}" class="flex flex-wrap gap-4">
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
                        <label class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
                        <select name="statut" class="rounded-md border-gray-300 shadow-sm">
                            <option value="">Tous</option>
                            @foreach($statuts as $statut)
                            <option value="{{ $statut }}" {{ request('statut') === $statut ? 'selected' : '' }}>
                                {{ ucfirst(str_replace('_', ' ', $statut)) }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Niveau de confidentialité</label>
                        <select name="niveau_confidentialite" class="rounded-md border-gray-300 shadow-sm">
                            <option value="">Tous</option>
                            @foreach($niveauxConfidentialite as $niveau)
                            <option value="{{ $niveau }}" {{ request('niveau_confidentialite') === $niveau ? 'selected' : '' }}>
                                {{ ucfirst(str_replace('_', ' ', $niveau)) }}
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
                        <label class="block text-sm font-medium text-gray-700 mb-1">Auteur</label>
                        <select name="auteur_depot_id" class="rounded-md border-gray-300 shadow-sm">
                            <option value="">Tous</option>
                            @foreach($auteurs as $auteur)
                            <option value="{{ $auteur->id }}" {{ request('auteur_depot_id') == $auteur->id ? 'selected' : '' }}>
                                {{ $auteur->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Filtrer
                        </button>
                        <a href="{{ route('preuves.index') }}" class="ml-2 bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                            Réinitialiser
                        </a>
                    </div>
                </form>
            </div>

            <!-- Liste -->
            <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                @if($preuves->count() > 0)
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Intitulé</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Rattachement</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Document</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Auteur</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($preuves as $preuve)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm text-gray-900">
                                <a href="{{ route('preuves.show', $preuve) }}" class="text-blue-600 hover:text-blue-900 font-medium">
                                    {{ Str::limit($preuve->intitule, 50) }}
                                </a>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                @if($preuve->rattachable)
                                    @php
                                        $routeName = match(class_basename($preuve->rattachable)) {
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
                                        <a href="{{ route($routeName, $preuve->rattachable) }}" class="text-blue-600 hover:text-blue-900">
                                            {{ class_basename($preuve->rattachable) }}: {{ $preuve->rattachable->code ?? $preuve->rattachable->intitule }}
                                        </a>
                                    @else
                                        {{ class_basename($preuve->rattachable) }}
                                    @endif
                                @else
                                    <span class="text-gray-400">Non rattaché</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">
                                    {{ ucfirst(str_replace('_', ' ', $preuve->type)) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                @if($preuve->document)
                                    @if($preuve->document->fichier_chemin)
                                        <a href="{{ Storage::url($preuve->document->fichier_chemin) }}" target="_blank" class="text-blue-600 hover:text-blue-900">
                                            📄 {{ $preuve->document->fichier_nom }}
                                        </a>
                                    @elseif($preuve->document->metadata && isset($preuve->document->metadata['lien_externe']))
                                        <a href="{{ $preuve->document->metadata['lien_externe'] }}" target="_blank" class="text-blue-600 hover:text-blue-900">
                                            🔗 Lien externe
                                        </a>
                                    @else
                                        <span class="text-gray-400">Document virtuel</span>
                                    @endif
                                @else
                                    <span class="text-gray-400">Aucun document</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $preuve->auteurDepot->name ?? 'N/A' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    @if($preuve->statut === 'validee') bg-green-100 text-green-800
                                    @elseif($preuve->statut === 'rejetee') bg-red-100 text-red-800
                                    @elseif($preuve->statut === 'a_completer') bg-yellow-100 text-yellow-800
                                    @else bg-blue-100 text-blue-800
                                    @endif">
                                    {{ ucfirst(str_replace('_', ' ', $preuve->statut)) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                <a href="{{ route('preuves.show', $preuve) }}" class="text-blue-600 hover:text-blue-900">Voir</a>
                                @can('preuves.edit')
                                @if($preuve->statut !== 'validee')
                                <a href="{{ route('preuves.edit', $preuve) }}" class="text-green-600 hover:text-green-900">Modifier</a>
                                @endif
                                @endcan
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                    {{ $preuves->links() }}
                </div>
                @else
                <div class="p-6 text-center text-gray-500">
                    <p>Aucune preuve trouvée.</p>
                    @can('preuves.create')
                    <a href="{{ route('preuves.create') }}" class="mt-4 inline-block text-blue-600 hover:text-blue-900">
                        Créer la première preuve
                    </a>
                    @endcan
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>


