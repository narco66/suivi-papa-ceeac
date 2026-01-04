<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Effectuer la Validation') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Informations sur l'objet à valider -->
            <div class="bg-white shadow-sm rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold mb-4">Objet à valider</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-500">Type</p>
                        <p class="font-medium">{{ class_basename($validation->validable) }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Niveau de validation</p>
                        <p class="font-medium">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">
                                {{ ucfirst($validation->niveau_validation) }}
                            </span>
                        </p>
                    </div>
                    @if($validation->validable)
                    <div class="md:col-span-2">
                        <p class="text-sm text-gray-500">Détails</p>
                        <p class="font-medium">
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
                                <a href="{{ route($routeName, $validation->validable) }}" target="_blank" class="text-blue-600 hover:text-blue-900">
                                    {{ $validation->validable->code ?? $validation->validable->intitule ?? $validation->validable->titre }} →
                                </a>
                            @else
                                {{ $validation->validable->code ?? $validation->validable->intitule ?? $validation->validable->titre }}
                            @endif
                        </p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Actions de validation -->
            <div class="bg-white shadow-sm rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Décision</h3>
                <p class="text-sm text-gray-600 mb-6">Choisissez votre décision concernant cet objet :</p>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Valider -->
                    <div class="border-2 border-green-200 rounded-lg p-6 hover:bg-green-50 transition">
                        <form method="POST" action="{{ route('validations.approve', $validation) }}">
                            @csrf
                            <div class="text-center mb-4">
                                <div class="text-4xl mb-2">✓</div>
                                <h4 class="text-lg font-semibold text-green-800 mb-2">Valider</h4>
                                <p class="text-sm text-gray-600">Approuver cet objet</p>
                            </div>
                            <div class="mb-4">
                                <label for="commentaire_validate" class="block text-sm font-medium text-gray-700 mb-1">
                                    Commentaire (optionnel)
                                </label>
                                <textarea name="commentaire" id="commentaire_validate" rows="3"
                                          class="w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500"></textarea>
                            </div>
                            <button type="submit" class="w-full bg-green-500 hover:bg-green-700 text-white font-bold py-3 px-4 rounded">
                                Valider
                            </button>
                        </form>
                    </div>

                    <!-- Rejeter -->
                    <div class="border-2 border-red-200 rounded-lg p-6 hover:bg-red-50 transition">
                        <form method="POST" action="{{ route('validations.reject', $validation) }}">
                            @csrf
                            <div class="text-center mb-4">
                                <div class="text-4xl mb-2">✗</div>
                                <h4 class="text-lg font-semibold text-red-800 mb-2">Rejeter</h4>
                                <p class="text-sm text-gray-600">Refuser cet objet</p>
                            </div>
                            <div class="mb-4">
                                <label for="commentaire_reject" class="block text-sm font-medium text-gray-700 mb-1">
                                    Commentaire <span class="text-red-500">*</span>
                                </label>
                                <textarea name="commentaire" id="commentaire_reject" rows="3" required
                                          class="w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500"></textarea>
                            </div>
                            <button type="submit" class="w-full bg-red-500 hover:bg-red-700 text-white font-bold py-3 px-4 rounded">
                                Rejeter
                            </button>
                        </form>
                    </div>

                    <!-- À compléter -->
                    <div class="border-2 border-yellow-200 rounded-lg p-6 hover:bg-yellow-50 transition">
                        <form method="POST" action="{{ route('validations.request-completion', $validation) }}">
                            @csrf
                            <div class="text-center mb-4">
                                <div class="text-4xl mb-2">⚠</div>
                                <h4 class="text-lg font-semibold text-yellow-800 mb-2">À compléter</h4>
                                <p class="text-sm text-gray-600">Demander des compléments</p>
                            </div>
                            <div class="mb-4">
                                <label for="commentaire_complete" class="block text-sm font-medium text-gray-700 mb-1">
                                    Commentaire <span class="text-red-500">*</span>
                                </label>
                                <textarea name="commentaire" id="commentaire_complete" rows="3" required
                                          class="w-full rounded-md border-gray-300 shadow-sm focus:border-yellow-500 focus:ring-yellow-500"></textarea>
                            </div>
                            <button type="submit" class="w-full bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-3 px-4 rounded">
                                Demander compléments
                            </button>
                        </form>
                    </div>
                </div>

                <div class="mt-6 text-center">
                    <a href="{{ route('validations.show', $validation) }}" class="text-gray-600 hover:text-gray-900">
                        ← Retour aux détails
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

