<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ $preuve->intitule }}
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    @if($preuve->rattachable)
                        Rattaché à: {{ class_basename($preuve->rattachable) }} - {{ $preuve->rattachable->code ?? $preuve->rattachable->intitule }}
                    @else
                        Non rattaché
                    @endif
                </p>
            </div>
            <div class="flex space-x-2">
                @can('preuves.edit')
                @if($preuve->statut !== 'validee')
                <a href="{{ route('preuves.edit', $preuve) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                    Modifier
                </a>
                @endif
                @endcan
                <a href="{{ route('preuves.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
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
                                @if($preuve->statut === 'validee') bg-green-100 text-green-800
                                @elseif($preuve->statut === 'rejetee') bg-red-100 text-red-800
                                @elseif($preuve->statut === 'a_completer') bg-yellow-100 text-yellow-800
                                @else bg-blue-100 text-blue-800
                                @endif">
                                {{ ucfirst(str_replace('_', ' ', $preuve->statut)) }}
                            </span>
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Type</p>
                        <p class="font-medium">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">
                                {{ ucfirst(str_replace('_', ' ', $preuve->type)) }}
                            </span>
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Niveau de confidentialité</p>
                        <p class="font-medium">{{ ucfirst(str_replace('_', ' ', $preuve->niveau_confidentialite)) }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Version</p>
                        <p class="font-medium">{{ $preuve->version }}</p>
                    </div>
                    @if($preuve->rattachable)
                    <div>
                        <p class="text-sm text-gray-500">Rattachement</p>
                        <p class="font-medium">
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
                                {{ class_basename($preuve->rattachable) }}: {{ $preuve->rattachable->code ?? $preuve->rattachable->intitule }}
                            @endif
                        </p>
                    </div>
                    @endif
                    <div>
                        <p class="text-sm text-gray-500">Auteur du dépôt</p>
                        <p class="font-medium">{{ $preuve->auteurDepot->name ?? 'N/A' }}</p>
                    </div>
                    @if($preuve->validateur)
                    <div>
                        <p class="text-sm text-gray-500">Validateur</p>
                        <p class="font-medium">{{ $preuve->validateur->name }}</p>
                    </div>
                    @endif
                    @if($preuve->date_validation)
                    <div>
                        <p class="text-sm text-gray-500">Date de validation</p>
                        <p class="font-medium">{{ $preuve->date_validation->format('d/m/Y H:i') }}</p>
                    </div>
                    @endif
                </div>
                @if($preuve->description)
                <div class="mt-4">
                    <p class="text-sm text-gray-500 mb-1">Description</p>
                    <p class="text-gray-900">{{ $preuve->description }}</p>
                </div>
                @endif
            </div>

            <!-- Document -->
            @if($preuve->document)
            <div class="bg-white shadow-sm rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold mb-4">Document</h3>
                <div class="space-y-2">
                    @if($preuve->document->fichier_chemin)
                    <div class="flex items-center space-x-4 p-4 bg-gray-50 rounded-lg">
                        <div class="flex-1">
                            <p class="font-medium text-gray-900">{{ $preuve->document->fichier_nom }}</p>
                            <p class="text-sm text-gray-500">{{ $preuve->document->taille_formatee }} • {{ $preuve->document->extension }}</p>
                        </div>
                        <a href="{{ Storage::url($preuve->document->fichier_chemin) }}" target="_blank" 
                           class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Télécharger
                        </a>
                    </div>
                    @elseif($preuve->document->metadata && isset($preuve->document->metadata['lien_externe']))
                    <div class="p-4 bg-gray-50 rounded-lg">
                        <p class="font-medium text-gray-900 mb-2">Lien externe</p>
                        <a href="{{ $preuve->document->metadata['lien_externe'] }}" target="_blank" 
                           class="text-blue-600 hover:text-blue-900 underline">
                            {{ $preuve->document->metadata['lien_externe'] }}
                        </a>
                    </div>
                    @endif
                </div>
            </div>
            @endif

            <!-- Commentaire de validation -->
            @if($preuve->commentaire_validation)
            <div class="bg-white shadow-sm rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold mb-4">Commentaire de validation</h3>
                <div class="p-4 bg-gray-50 rounded-lg">
                    <p class="text-gray-900">{{ $preuve->commentaire_validation }}</p>
                </div>
            </div>
            @endif

            <!-- Actions de validation -->
            @can('preuves.validate')
            @if($preuve->statut === 'soumise' || $preuve->statut === 'a_completer')
            <div class="bg-white shadow-sm rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold mb-4">Actions de validation</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Valider -->
                    <form method="POST" action="{{ route('preuves.validate', $preuve) }}" class="space-y-2">
                        @csrf
                        <label for="commentaire_validation_validate" class="block text-sm font-medium text-gray-700 mb-1">
                            Commentaire (optionnel)
                        </label>
                        <textarea name="commentaire_validation" id="commentaire_validation_validate" rows="2"
                                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500"></textarea>
                        <button type="submit" class="w-full bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                            ✓ Valider
                        </button>
                    </form>

                    <!-- Rejeter -->
                    <form method="POST" action="{{ route('preuves.reject', $preuve) }}" class="space-y-2">
                        @csrf
                        <label for="commentaire_validation_reject" class="block text-sm font-medium text-gray-700 mb-1">
                            Commentaire <span class="text-red-500">*</span>
                        </label>
                        <textarea name="commentaire_validation" id="commentaire_validation_reject" rows="2" required
                                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500"></textarea>
                        <button type="submit" class="w-full bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                            ✗ Rejeter
                        </button>
                    </form>

                    <!-- À compléter -->
                    <form method="POST" action="{{ route('preuves.mark-incomplete', $preuve) }}" class="space-y-2">
                        @csrf
                        <label for="commentaire_validation_incomplete" class="block text-sm font-medium text-gray-700 mb-1">
                            Commentaire <span class="text-red-500">*</span>
                        </label>
                        <textarea name="commentaire_validation" id="commentaire_validation_incomplete" rows="2" required
                                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-yellow-500 focus:ring-yellow-500"></textarea>
                        <button type="submit" class="w-full bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                            ⚠ À compléter
                        </button>
                    </form>
                </div>
            </div>
            @endif
            @endcan
        </div>
    </div>
</x-app-layout>


