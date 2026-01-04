<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Gestion Électronique des Documents (GED)') }}
            </h2>
            <div class="flex space-x-2">
                @can('documents.create')
                <a href="{{ route('documents.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    + Nouveau Document
                </a>
                @endcan
                @can('documents.upload')
                <a href="{{ route('documents.upload') }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                    📤 Upload Rapide
                </a>
                @endcan
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Filtres -->
            <div class="bg-white shadow-sm rounded-lg p-4 mb-6">
                <form method="GET" action="{{ route('documents.index') }}" class="flex flex-wrap gap-4">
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
                                {{ ucfirst($statut) }}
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
                        <select name="auteur_id" class="rounded-md border-gray-300 shadow-sm">
                            <option value="">Tous</option>
                            @foreach($auteurs as $auteur)
                            <option value="{{ $auteur->id }}" {{ request('auteur_id') == $auteur->id ? 'selected' : '' }}>
                                {{ $auteur->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Catégorie</label>
                        <input type="text" name="categorie" value="{{ request('categorie') }}" placeholder="Rechercher..."
                               class="rounded-md border-gray-300 shadow-sm">
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Filtrer
                        </button>
                        <a href="{{ route('documents.index') }}" class="ml-2 bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                            Réinitialiser
                        </a>
                    </div>
                </form>
            </div>

            <!-- Liste -->
            <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                @if($documents->count() > 0)
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Titre</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Rattachement</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fichier</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Auteur</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($documents as $document)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm text-gray-900">
                                <a href="{{ route('documents.show', $document) }}" class="text-blue-600 hover:text-blue-900 font-medium">
                                    {{ Str::limit($document->titre, 50) }}
                                </a>
                                @if($document->categorie)
                                <p class="text-xs text-gray-500">{{ $document->categorie }}</p>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                @if($document->rattachable)
                                    @php
                                        $routeName = match(class_basename($document->rattachable)) {
                                            'Papa' => 'papas.show',
                                            'ObjectifGlobal' => 'objectifs-globaux.show',
                                            'AxeStrategique' => 'axes-strategiques.show',
                                            'ActionPrioritaire' => 'actions-prioritaires.show',
                                            'Activite' => 'activites.show',
                                            'Tache' => 'taches.show',
                                            'Kpi' => 'kpis.show',
                                            'Preuve' => 'preuves.show',
                                            default => null,
                                        };
                                    @endphp
                                    @if($routeName)
                                        <a href="{{ route($routeName, $document->rattachable) }}" class="text-blue-600 hover:text-blue-900">
                                            {{ class_basename($document->rattachable) }}: {{ $document->rattachable->code ?? $document->rattachable->intitule ?? $document->rattachable->titre }}
                                        </a>
                                    @else
                                        {{ class_basename($document->rattachable) }}
                                    @endif
                                @else
                                    <span class="text-gray-400">Non rattaché</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">
                                    {{ ucfirst(str_replace('_', ' ', $document->type)) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                @if($document->fichier_chemin)
                                <div class="flex items-center space-x-2">
                                    <span class="text-gray-400">📄</span>
                                    <div>
                                        <p class="font-medium">{{ Str::limit($document->fichier_nom, 30) }}</p>
                                        <p class="text-xs">{{ $document->taille_formatee }} • {{ strtoupper($document->extension ?? 'N/A') }}</p>
                                    </div>
                                </div>
                                @else
                                <span class="text-gray-400">Aucun fichier</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $document->auteur->name ?? 'N/A' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    @if($document->statut === 'valide') bg-green-100 text-green-800
                                    @elseif($document->statut === 'archive') bg-gray-100 text-gray-800
                                    @elseif($document->statut === 'final') bg-blue-100 text-blue-800
                                    @else bg-yellow-100 text-yellow-800
                                    @endif">
                                    {{ ucfirst($document->statut) }}
                                </span>
                                @if($document->date_archivage)
                                <p class="text-xs text-gray-500 mt-1">Archivé le {{ $document->date_archivage->format('d/m/Y') }}</p>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                <a href="{{ route('documents.show', $document) }}" class="text-blue-600 hover:text-blue-900">Voir</a>
                                @if($document->fichier_chemin)
                                <a href="{{ route('documents.download', $document) }}" class="text-green-600 hover:text-green-900">Télécharger</a>
                                @endif
                                @can('documents.edit')
                                <a href="{{ route('documents.edit', $document) }}" class="text-purple-600 hover:text-purple-900">Modifier</a>
                                @endcan
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                    {{ $documents->links() }}
                </div>
                @else
                <div class="p-6 text-center text-gray-500">
                    <p>Aucun document trouvé.</p>
                    @can('documents.create')
                    <a href="{{ route('documents.create') }}" class="mt-4 inline-block text-blue-600 hover:text-blue-900">
                        Créer le premier document
                    </a>
                    @endcan
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>


