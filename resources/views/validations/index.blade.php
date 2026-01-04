<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Validations Hiérarchiques') }}
            </h2>
            @can('validations.create')
            <a href="{{ route('validations.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                + Nouvelle Validation
            </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Filtres -->
            <div class="bg-white shadow-sm rounded-lg p-4 mb-6">
                <form method="GET" action="{{ route('validations.index') }}" class="flex flex-wrap gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Décision</label>
                        <select name="decision" class="rounded-md border-gray-300 shadow-sm">
                            <option value="">Toutes</option>
                            @foreach($decisions as $decision)
                            <option value="{{ $decision }}" {{ request('decision') === $decision ? 'selected' : '' }}>
                                {{ ucfirst(str_replace('_', ' ', $decision)) }}
                            </option>
                            @endforeach
                            <option value="" {{ request('en_attente') ? 'selected' : '' }}>En attente</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Niveau</label>
                        <select name="niveau_validation" class="rounded-md border-gray-300 shadow-sm">
                            <option value="">Tous</option>
                            @foreach($niveauxValidation as $niveau)
                            <option value="{{ $niveau }}" {{ request('niveau_validation') === $niveau ? 'selected' : '' }}>
                                {{ ucfirst($niveau) }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Type d'objet</label>
                        <select name="validable_type" class="rounded-md border-gray-300 shadow-sm">
                            <option value="">Tous</option>
                            @foreach($validatableTypes as $type => $label)
                            <option value="{{ $type }}" {{ request('validable_type') === $type ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Validateur</label>
                        <select name="validateur_id" class="rounded-md border-gray-300 shadow-sm">
                            <option value="">Tous</option>
                            @foreach($validateurs as $validateur)
                            <option value="{{ $validateur->id }}" {{ request('validateur_id') == $validateur->id ? 'selected' : '' }}>
                                {{ $validateur->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex items-center">
                        <label class="flex items-center">
                            <input type="checkbox" name="en_attente" value="1" {{ request('en_attente') ? 'checked' : '' }}
                                   class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <span class="ml-2 text-sm text-gray-700">En attente uniquement</span>
                        </label>
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Filtrer
                        </button>
                        <a href="{{ route('validations.index') }}" class="ml-2 bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                            Réinitialiser
                        </a>
                    </div>
                </form>
            </div>

            <!-- Liste -->
            <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                @if($validations->count() > 0)
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Objet à valider</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Niveau</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Validateur</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ordre</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Décision</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($validations as $validation)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm text-gray-900">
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
                                        <a href="{{ route($routeName, $validation->validable) }}" class="text-blue-600 hover:text-blue-900 font-medium">
                                            {{ class_basename($validation->validable) }}: {{ $validation->validable->code ?? $validation->validable->intitule ?? $validation->validable->titre }}
                                        </a>
                                    @else
                                        {{ class_basename($validation->validable) }}
                                    @endif
                                @else
                                    <span class="text-gray-400">Objet supprimé</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">
                                    {{ ucfirst($validation->niveau_validation) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $validation->validateur->name ?? 'N/A' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $validation->ordre }}
                                @if($validation->requis)
                                <span class="text-red-500" title="Requis">*</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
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
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                <a href="{{ route('validations.show', $validation) }}" class="text-blue-600 hover:text-blue-900">Voir</a>
                                @can('validations.perform')
                                @if(!$validation->decision || $validation->decision === 'a_completer')
                                @if($validation->validateur_id === auth()->id() || auth()->user()->can('validations.perform-all'))
                                <a href="{{ route('validations.perform', $validation) }}" class="text-green-600 hover:text-green-900">Valider</a>
                                @endif
                                @endif
                                @endcan
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                    {{ $validations->links() }}
                </div>
                @else
                <div class="p-6 text-center text-gray-500">
                    <p>Aucune validation trouvée.</p>
                    @can('validations.create')
                    <a href="{{ route('validations.create') }}" class="mt-4 inline-block text-blue-600 hover:text-blue-900">
                        Créer la première validation
                    </a>
                    @endcan
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>


