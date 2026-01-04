<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Validation') }} #{{ $validation->id }}
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    @if($validation->validable)
                        Objet: {{ class_basename($validation->validable) }} - {{ $validation->validable->code ?? $validation->validable->intitule ?? $validation->validable->titre }}
                    @else
                        Objet supprimé
                    @endif
                </p>
            </div>
            <div class="flex space-x-2">
                @can('validations.perform')
                @if(!$validation->decision || $validation->decision === 'a_completer')
                @if($validation->validateur_id === auth()->id() || auth()->user()->can('validations.perform-all'))
                <a href="{{ route('validations.perform', $validation) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                    Effectuer la validation
                </a>
                @endif
                @endif
                @endcan
                <a href="{{ route('validations.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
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
                        <p class="text-sm text-gray-500">Objet à valider</p>
                        <p class="font-medium">
                            @if($validation->validable)
                                @php
                                    $routeName = match(class_basename($validation->validable)) {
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
                                    <a href="{{ route($routeName, $validation->validable) }}" class="text-blue-600 hover:text-blue-900">
                                        {{ class_basename($validation->validable) }}: {{ $validation->validable->code ?? $validation->validable->intitule ?? $validation->validable->titre }}
                                    </a>
                                @else
                                    {{ class_basename($validation->validable) }}: {{ $validation->validable->code ?? $validation->validable->intitule ?? $validation->validable->titre }}
                                @endif
                            @else
                                <span class="text-gray-400">Objet supprimé</span>
                            @endif
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Niveau de validation</p>
                        <p class="font-medium">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">
                                {{ ucfirst($validation->niveau_validation) }}
                            </span>
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Validateur</p>
                        <p class="font-medium">{{ $validation->validateur->name ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Ordre</p>
                        <p class="font-medium">
                            {{ $validation->ordre }}
                            @if($validation->requis)
                            <span class="text-red-500 ml-1" title="Validation requise">*</span>
                            @endif
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Décision</p>
                        <p class="font-medium">
                            @if($validation->decision)
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                @if($validation->decision === 'valide') bg-green-100 text-green-800
                                @elseif($validation->decision === 'rejete') bg-red-100 text-red-800
                                @else bg-yellow-100 text-yellow-800
                                @endif">
                                {{ ucfirst(str_replace('_', ' ', $validation->decision)) }}
                            </span>
                            @else
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                En attente
                            </span>
                            @endif
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Date de création</p>
                        <p class="font-medium">{{ $validation->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    @if($validation->decision)
                    <div>
                        <p class="text-sm text-gray-500">Date de décision</p>
                        <p class="font-medium">{{ $validation->updated_at->format('d/m/Y H:i') }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Commentaire -->
            @if($validation->commentaire)
            <div class="bg-white shadow-sm rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold mb-4">Commentaire</h3>
                <div class="p-4 bg-gray-50 rounded-lg">
                    <p class="text-gray-900">{{ $validation->commentaire }}</p>
                </div>
            </div>
            @endif

            <!-- Actions de validation -->
            @can('validations.perform')
            @if(!$validation->decision || $validation->decision === 'a_completer')
            @if($validation->validateur_id === auth()->id() || auth()->user()->can('validations.perform-all'))
            <div class="bg-white shadow-sm rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Actions de validation</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Valider -->
                    <form method="POST" action="{{ route('validations.approve', $validation) }}" class="space-y-2">
                        @csrf
                        <label for="commentaire_validate" class="block text-sm font-medium text-gray-700 mb-1">
                            Commentaire (optionnel)
                        </label>
                        <textarea name="commentaire" id="commentaire_validate" rows="2"
                                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500"></textarea>
                        <button type="submit" class="w-full bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                            ✓ Valider
                        </button>
                    </form>

                    <!-- Rejeter -->
                    <form method="POST" action="{{ route('validations.reject', $validation) }}" class="space-y-2">
                        @csrf
                        <label for="commentaire_reject" class="block text-sm font-medium text-gray-700 mb-1">
                            Commentaire <span class="text-red-500">*</span>
                        </label>
                        <textarea name="commentaire" id="commentaire_reject" rows="2" required
                                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500"></textarea>
                        <button type="submit" class="w-full bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                            ✗ Rejeter
                        </button>
                    </form>

                    <!-- À compléter -->
                    <form method="POST" action="{{ route('validations.request-completion', $validation) }}" class="space-y-2">
                        @csrf
                        <label for="commentaire_complete" class="block text-sm font-medium text-gray-700 mb-1">
                            Commentaire <span class="text-red-500">*</span>
                        </label>
                        <textarea name="commentaire" id="commentaire_complete" rows="2" required
                                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-yellow-500 focus:ring-yellow-500"></textarea>
                        <button type="submit" class="w-full bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                            ⚠ À compléter
                        </button>
                    </form>
                </div>
            </div>
            @endif
            @endif
            @endcan
        </div>
    </div>
</x-app-layout>

