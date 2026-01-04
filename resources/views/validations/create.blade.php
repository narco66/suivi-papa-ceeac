<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Créer une Validation') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">
                <form method="POST" action="{{ route('validations.store') }}">
                    @csrf

                    <!-- Objet à valider -->
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold mb-4 text-gray-800">Objet à valider</h3>
                        <p class="text-sm text-gray-600 mb-4">Sélectionnez l'objet qui doit être validé dans le workflow hiérarchique.</p>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label for="validable_type" class="block text-sm font-medium text-gray-700 mb-1">
                                    Type d'objet <span class="text-red-500">*</span>
                                </label>
                                <select name="validable_type" id="validable_type" required
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('validable_type') border-red-500 @enderror"
                                        onchange="loadValidatableOptions(this.value)">
                                    <option value="">Sélectionner un type</option>
                                    <option value="App\Models\Papa" {{ old('validable_type', $validatableType ?? '') === 'App\Models\Papa' ? 'selected' : '' }}>PAPA</option>
                                    <option value="App\Models\ObjectifGlobal" {{ old('validable_type', $validatableType ?? '') === 'App\Models\ObjectifGlobal' ? 'selected' : '' }}>Objectif Global</option>
                                    <option value="App\Models\AxeStrategique" {{ old('validable_type', $validatableType ?? '') === 'App\Models\AxeStrategique' ? 'selected' : '' }}>Axe Stratégique</option>
                                    <option value="App\Models\ActionPrioritaire" {{ old('validable_type', $validatableType ?? '') === 'App\Models\ActionPrioritaire' ? 'selected' : '' }}>Action Prioritaire</option>
                                    <option value="App\Models\Activite" {{ old('validable_type', $validatableType ?? '') === 'App\Models\Activite' ? 'selected' : '' }}>Activité</option>
                                    <option value="App\Models\Tache" {{ old('validable_type', $validatableType ?? '') === 'App\Models\Tache' ? 'selected' : '' }}>Tâche</option>
                                    <option value="App\Models\Kpi" {{ old('validable_type', $validatableType ?? '') === 'App\Models\Kpi' ? 'selected' : '' }}>KPI</option>
                                    <option value="App\Models\Preuve" {{ old('validable_type', $validatableType ?? '') === 'App\Models\Preuve' ? 'selected' : '' }}>Preuve</option>
                                </select>
                                @error('validable_type')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="validable_id" class="block text-sm font-medium text-gray-700 mb-1">
                                    Élément <span class="text-red-500">*</span>
                                </label>
                                <select name="validable_id" id="validable_id" required
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('validable_id') border-red-500 @enderror">
                                    <option value="">Sélectionner un élément</option>
                                    @if($validatable)
                                        <option value="{{ $validatable->id }}" selected>{{ $validatable->code ?? $validatable->intitule ?? $validatable->titre }}</option>
                                    @endif
                                </select>
                                @error('validable_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Informations de validation -->
                    <div class="mb-6 border-t pt-6">
                        <h3 class="text-lg font-semibold mb-4 text-gray-800">Informations de validation</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label for="validateur_id" class="block text-sm font-medium text-gray-700 mb-1">
                                    Validateur <span class="text-red-500">*</span>
                                </label>
                                <select name="validateur_id" id="validateur_id" required
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('validateur_id') border-red-500 @enderror">
                                    <option value="">Sélectionner un validateur</option>
                                    @foreach($validateurs as $validateur)
                                    <option value="{{ $validateur->id }}" {{ old('validateur_id') == $validateur->id ? 'selected' : '' }}>
                                        {{ $validateur->name }} ({{ $validateur->fonction ?? 'N/A' }})
                                    </option>
                                    @endforeach
                                </select>
                                @error('validateur_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="niveau_validation" class="block text-sm font-medium text-gray-700 mb-1">
                                    Niveau de validation <span class="text-red-500">*</span>
                                </label>
                                <select name="niveau_validation" id="niveau_validation" required
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('niveau_validation') border-red-500 @enderror">
                                    @foreach($niveauxValidation as $niveau)
                                    <option value="{{ $niveau }}" {{ old('niveau_validation') === $niveau ? 'selected' : '' }}>
                                        {{ ucfirst($niveau) }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('niveau_validation')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label for="ordre" class="block text-sm font-medium text-gray-700 mb-1">
                                    Ordre
                                </label>
                                <input type="number" name="ordre" id="ordre" value="{{ old('ordre', 0) }}"
                                       min="0" step="1"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <p class="mt-1 text-xs text-gray-500">Ordre dans le workflow (0 = premier)</p>
                            </div>
                            <div>
                                <label class="flex items-center mt-6">
                                    <input type="checkbox" name="requis" value="1" {{ old('requis', true) ? 'checked' : '' }}
                                           class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <span class="ml-2 text-sm text-gray-700">Validation requise</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-end space-x-4">
                        <a href="{{ route('validations.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Annuler
                        </a>
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Créer la Validation
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function loadValidatableOptions(type) {
            const select = document.getElementById('validable_id');
            select.innerHTML = '<option value="">Sélectionner un élément</option>';
            
            if (!type) {
                return;
            }

            @php
                $papas = \App\Models\Papa::all();
                $objectifs = \App\Models\ObjectifGlobal::all();
                $axes = \App\Models\AxeStrategique::all();
                $actions = \App\Models\ActionPrioritaire::all();
                $activites = \App\Models\Activite::all();
                $taches = \App\Models\Tache::all();
                $kpis = \App\Models\Kpi::all();
                $preuves = \App\Models\Preuve::all();
            @endphp

            const options = {
                'App\\Models\\Papa': [
                    @foreach($papas as $papa)
                    { value: {{ $papa->id }}, text: '{{ $papa->annee }} - {{ addslashes($papa->intitule) }}' },
                    @endforeach
                ],
                'App\\Models\\ObjectifGlobal': [
                    @foreach($objectifs as $obj)
                    { value: {{ $obj->id }}, text: '{{ $obj->code }} - {{ addslashes($obj->intitule) }}' },
                    @endforeach
                ],
                'App\\Models\\AxeStrategique': [
                    @foreach($axes as $axe)
                    { value: {{ $axe->id }}, text: '{{ $axe->code }} - {{ addslashes($axe->intitule) }}' },
                    @endforeach
                ],
                'App\\Models\\ActionPrioritaire': [
                    @foreach($actions as $action)
                    { value: {{ $action->id }}, text: '{{ $action->code }} - {{ addslashes($action->intitule) }}' },
                    @endforeach
                ],
                'App\\Models\\Activite': [
                    @foreach($activites as $activite)
                    { value: {{ $activite->id }}, text: '{{ $activite->code }} - {{ addslashes($activite->intitule) }}' },
                    @endforeach
                ],
                'App\\Models\\Tache': [
                    @foreach($taches as $tache)
                    { value: {{ $tache->id }}, text: '{{ $tache->code }} - {{ addslashes($tache->intitule) }}' },
                    @endforeach
                ],
                'App\\Models\\Kpi': [
                    @foreach($kpis as $kpi)
                    { value: {{ $kpi->id }}, text: '{{ $kpi->code }} - {{ addslashes($kpi->intitule) }}' },
                    @endforeach
                ],
                'App\\Models\\Preuve': [
                    @foreach($preuves as $preuve)
                    { value: {{ $preuve->id }}, text: '{{ addslashes($preuve->intitule) }}' },
                    @endforeach
                ],
            };

            const items = options[type] || [];
            items.forEach(item => {
                const option = document.createElement('option');
                option.value = item.value;
                option.textContent = item.text;
                select.appendChild(option);
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
        const typeSelect = document.getElementById('validable_type');
            if (typeSelect.value) {
                loadValidatableOptions(typeSelect.value);
            }
        });
    </script>
</x-app-layout>


