<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Créer une Alerte') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">
                <form method="POST" action="{{ route('alertes.store') }}">
                    @csrf

                    <!-- Informations générales -->
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold mb-4 text-gray-800">Informations générales</h3>
                        
                        <div class="mb-4">
                            <label for="titre" class="block text-sm font-medium text-gray-700 mb-1">
                                Titre <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="titre" id="titre" value="{{ old('titre') }}" required
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('titre') border-red-500 @enderror">
                            @error('titre')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-1">
                                Description <span class="text-red-500">*</span>
                            </label>
                            <textarea name="description" id="description" rows="4" required
                                      class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('description') border-red-500 @enderror">{{ old('description') }}</textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label for="type" class="block text-sm font-medium text-gray-700 mb-1">
                                    Type <span class="text-red-500">*</span>
                                </label>
                                <select name="type" id="type" required
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('type') border-red-500 @enderror">
                                    <option value="">Sélectionner un type</option>
                                    @foreach($types as $type)
                                    <option value="{{ $type }}" {{ old('type') === $type ? 'selected' : '' }}>
                                        {{ ucfirst(str_replace('_', ' ', $type)) }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('type')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="niveau_criticite" class="block text-sm font-medium text-gray-700 mb-1">
                                    Niveau de criticité <span class="text-red-500">*</span>
                                </label>
                                <select name="niveau_criticite" id="niveau_criticite" required
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('niveau_criticite') border-red-500 @enderror">
                                    @foreach($niveauxCriticite as $niveau)
                                    <option value="{{ $niveau }}" {{ old('niveau_criticite', 'moyen') === $niveau ? 'selected' : '' }}>
                                        {{ ucfirst($niveau) }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('niveau_criticite')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="statut" class="block text-sm font-medium text-gray-700 mb-1">
                                Statut initial
                            </label>
                            <select name="statut" id="statut"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                @foreach($statuts as $statut)
                                <option value="{{ $statut }}" {{ old('statut', 'detectee') === $statut ? 'selected' : '' }}>
                                    {{ ucfirst($statut) }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Rattachement (optionnel) -->
                    <div class="mb-6 border-t pt-6">
                        <h3 class="text-lg font-semibold mb-4 text-gray-800">Rattachement (optionnel)</h3>
                        <p class="text-sm text-gray-600 mb-4">L'alerte peut être rattachée à un élément de la chaîne PAPA ou à un KPI.</p>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label for="rattachable_type" class="block text-sm font-medium text-gray-700 mb-1">
                                    Type de rattachement
                                </label>
                                <select name="rattachable_type" id="rattachable_type"
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                        onchange="loadRattachableOptions(this.value)">
                                    <option value="">Aucun rattachement</option>
                                    <option value="App\Models\ObjectifGlobal" {{ old('rattachable_type', $rattachableType ?? '') === 'App\Models\ObjectifGlobal' ? 'selected' : '' }}>Objectif Global</option>
                                    <option value="App\Models\AxeStrategique" {{ old('rattachable_type', $rattachableType ?? '') === 'App\Models\AxeStrategique' ? 'selected' : '' }}>Axe Stratégique</option>
                                    <option value="App\Models\ActionPrioritaire" {{ old('rattachable_type', $rattachableType ?? '') === 'App\Models\ActionPrioritaire' ? 'selected' : '' }}>Action Prioritaire</option>
                                    <option value="App\Models\Activite" {{ old('rattachable_type', $rattachableType ?? '') === 'App\Models\Activite' ? 'selected' : '' }}>Activité</option>
                                    <option value="App\Models\Tache" {{ old('rattachable_type', $rattachableType ?? '') === 'App\Models\Tache' ? 'selected' : '' }}>Tâche</option>
                                    <option value="App\Models\Kpi" {{ old('rattachable_type', $rattachableType ?? '') === 'App\Models\Kpi' ? 'selected' : '' }}>KPI</option>
                                </select>
                            </div>
                            <div>
                                <label for="rattachable_id" class="block text-sm font-medium text-gray-700 mb-1">
                                    Élément
                                </label>
                                <select name="rattachable_id" id="rattachable_id"
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="">Sélectionner un élément</option>
                                    @if($rattachable)
                                        <option value="{{ $rattachable->id }}" selected>{{ $rattachable->code ?? $rattachable->intitule }}</option>
                                    @endif
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Responsable -->
                    <div class="mb-6 border-t pt-6">
                        <h3 class="text-lg font-semibold mb-4 text-gray-800">Responsable du traitement</h3>
                        <div class="mb-4">
                            <label for="responsable_traitement_id" class="block text-sm font-medium text-gray-700 mb-1">
                                Responsable
                            </label>
                            <select name="responsable_traitement_id" id="responsable_traitement_id"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">Sélectionner un responsable</option>
                                @foreach($responsables as $responsable)
                                <option value="{{ $responsable->id }}" {{ old('responsable_traitement_id') == $responsable->id ? 'selected' : '' }}>
                                    {{ $responsable->name }} ({{ $responsable->fonction ?? 'N/A' }})
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="flex items-center justify-end space-x-4">
                        <a href="{{ route('alertes.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Annuler
                        </a>
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Créer l'Alerte
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function loadRattachableOptions(type) {
            const select = document.getElementById('rattachable_id');
            select.innerHTML = '<option value="">Sélectionner un élément</option>';
            
            if (!type) {
                return;
            }

            @php
                $objectifs = \App\Models\ObjectifGlobal::all();
                $axes = \App\Models\AxeStrategique::all();
                $actions = \App\Models\ActionPrioritaire::all();
                $activites = \App\Models\Activite::all();
                $taches = \App\Models\Tache::all();
                $kpis = \App\Models\Kpi::all();
            @endphp

            const options = {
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
            const typeSelect = document.getElementById('rattachable_type');
            if (typeSelect.value) {
                loadRattachableOptions(typeSelect.value);
            }
        });
    </script>
</x-app-layout>


