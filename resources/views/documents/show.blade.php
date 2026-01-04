<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ $document->titre }}
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    @if($document->rattachable)
                        Rattaché à: {{ class_basename($document->rattachable) }} - {{ $document->rattachable->code ?? $document->rattachable->intitule ?? $document->rattachable->titre }}
                    @else
                        Document autonome
                    @endif
                </p>
            </div>
            <div class="flex space-x-2">
                @if($document->fichier_chemin)
                <a href="{{ route('documents.download', $document) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                    📥 Télécharger
                </a>
                @endif
                @can('documents.edit')
                <a href="{{ route('documents.edit', $document) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Modifier
                </a>
                @endcan
                @can('documents.archive')
                @if($document->statut !== 'archive')
                <form method="POST" action="{{ route('documents.archive', $document) }}" class="inline">
                    @csrf
                    <button type="submit" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                        📦 Archiver
                    </button>
                </form>
                @else
                <form method="POST" action="{{ route('documents.unarchive', $document) }}" class="inline">
                    @csrf
                    <button type="submit" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                        📤 Désarchiver
                    </button>
                </form>
                @endif
                @endcan
                <a href="{{ route('documents.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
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
                        <p class="text-sm text-gray-500">Statut</p>
                        <p class="font-medium">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                @if($document->statut === 'valide') bg-green-100 text-green-800
                                @elseif($document->statut === 'archive') bg-gray-100 text-gray-800
                                @elseif($document->statut === 'final') bg-blue-100 text-blue-800
                                @else bg-yellow-100 text-yellow-800
                                @endif">
                                {{ ucfirst($document->statut) }}
                            </span>
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Type</p>
                        <p class="font-medium">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">
                                {{ ucfirst(str_replace('_', ' ', $document->type)) }}
                            </span>
                        </p>
                    </div>
                    @if($document->categorie)
                    <div>
                        <p class="text-sm text-gray-500">Catégorie</p>
                        <p class="font-medium">{{ $document->categorie }}</p>
                    </div>
                    @endif
                    <div>
                        <p class="text-sm text-gray-500">Version</p>
                        <p class="font-medium">{{ $document->version }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Niveau de confidentialité</p>
                        <p class="font-medium">{{ ucfirst(str_replace('_', ' ', $document->niveau_confidentialite)) }}</p>
                    </div>
                    @if($document->rattachable)
                    <div>
                        <p class="text-sm text-gray-500">Rattachement</p>
                        <p class="font-medium">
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
                                {{ class_basename($document->rattachable) }}: {{ $document->rattachable->code ?? $document->rattachable->intitule ?? $document->rattachable->titre }}
                            @endif
                        </p>
                    </div>
                    @endif
                    <div>
                        <p class="text-sm text-gray-500">Auteur</p>
                        <p class="font-medium">{{ $document->auteur->name ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Date de création</p>
                        <p class="font-medium">{{ $document->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    @if($document->date_archivage)
                    <div>
                        <p class="text-sm text-gray-500">Date d'archivage</p>
                        <p class="font-medium">{{ $document->date_archivage->format('d/m/Y H:i') }}</p>
                    </div>
                    @endif
                </div>
                @if($document->description)
                <div class="mt-4">
                    <p class="text-sm text-gray-500 mb-1">Description</p>
                    <p class="text-gray-900">{{ $document->description }}</p>
                </div>
                @endif
            </div>

            <!-- Fichier -->
            @if($document->fichier_chemin)
            <div class="bg-white shadow-sm rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold mb-4">Fichier</h3>
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div class="flex-1">
                        <p class="font-medium text-gray-900">{{ $document->fichier_nom }}</p>
                        <div class="flex items-center space-x-4 mt-2 text-sm text-gray-500">
                            <span>📄 {{ strtoupper($document->extension ?? 'N/A') }}</span>
                            <span>📊 {{ $document->taille_formatee }}</span>
                            <span>🕒 {{ $document->created_at->format('d/m/Y H:i') }}</span>
                        </div>
                        @if($document->fichier_type_mime)
                        <p class="text-xs text-gray-400 mt-1">{{ $document->fichier_type_mime }}</p>
                        @endif
                    </div>
                    <a href="{{ route('documents.download', $document) }}" 
                       class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                        📥 Télécharger
                    </a>
                </div>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>


