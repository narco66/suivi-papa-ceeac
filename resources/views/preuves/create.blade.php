<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Créer une Preuve') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">
                <form method="POST" action="{{ route('preuves.store') }}" enctype="multipart/form-data">
                    @csrf

                    <!-- Rattachement -->
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold mb-4 text-gray-800">Rattachement</h3>
                        <p class="text-sm text-gray-600 mb-4">La preuve peut être rattachée à un Objectif Global, un Axe Stratégique, une Action Prioritaire, une Activité, une Tâche ou un KPI.</p>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label for="rattachable_type" class="block text-sm font-medium text-gray-700 mb-1">
                                    Type de rattachement <span class="text-red-500">*</span>
                                </label>
                                <select name="rattachable_type" id="rattachable_type" required
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('rattachable_type') border-red-500 @enderror"
                                        onchange="loadRattachableOptions(this.value)">
                                    <option value="">Sélectionner un type</option>
                                    <option value="App\Models\ObjectifGlobal" {{ old('rattachable_type', $rattachableType ?? '') === 'App\Models\ObjectifGlobal' ? 'selected' : '' }}>Objectif Global</option>
                                    <option value="App\Models\AxeStrategique" {{ old('rattachable_type', $rattachableType ?? '') === 'App\Models\AxeStrategique' ? 'selected' : '' }}>Axe Stratégique</option>
                                    <option value="App\Models\ActionPrioritaire" {{ old('rattachable_type', $rattachableType ?? '') === 'App\Models\ActionPrioritaire' ? 'selected' : '' }}>Action Prioritaire</option>
                                    <option value="App\Models\Activite" {{ old('rattachable_type', $rattachableType ?? '') === 'App\Models\Activite' ? 'selected' : '' }}>Activité</option>
                                    <option value="App\Models\Tache" {{ old('rattachable_type', $rattachableType ?? '') === 'App\Models\Tache' ? 'selected' : '' }}>Tâche</option>
                                    <option value="App\Models\Kpi" {{ old('rattachable_type', $rattachableType ?? '') === 'App\Models\Kpi' ? 'selected' : '' }}>KPI</option>
                                </select>
                                @error('rattachable_type')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="rattachable_id" class="block text-sm font-medium text-gray-700 mb-1">
                                    Élément <span class="text-red-500">*</span>
                                </label>
                                <select name="rattachable_id" id="rattachable_id" required
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('rattachable_id') border-red-500 @enderror">
                                    <option value="">Sélectionner un élément</option>
                                    @if($rattachable)
                                        <option value="{{ $rattachable->id }}" selected>{{ $rattachable->code ?? $rattachable->intitule }}</option>
                                    @endif
                                </select>
                                @error('rattachable_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Informations générales -->
                    <div class="mb-6 border-t pt-6">
                        <h3 class="text-lg font-semibold mb-4 text-gray-800">Informations générales</h3>
                        
                        <div class="mb-4">
                            <label for="intitule" class="block text-sm font-medium text-gray-700 mb-1">
                                Intitulé <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="intitule" id="intitule" value="{{ old('intitule') }}" required
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('intitule') border-red-500 @enderror">
                            @error('intitule')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-1">
                                Description
                            </label>
                            <textarea name="description" id="description" rows="4"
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
                                <label for="niveau_confidentialite" class="block text-sm font-medium text-gray-700 mb-1">
                                    Niveau de confidentialité
                                </label>
                                <select name="niveau_confidentialite" id="niveau_confidentialite"
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    @foreach($niveauxConfidentialite as $niveau)
                                    <option value="{{ $niveau }}" {{ old('niveau_confidentialite', 'public_interne') === $niveau ? 'selected' : '' }}>
                                        {{ ucfirst(str_replace('_', ' ', $niveau)) }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Document -->
                    <div class="mb-6 border-t pt-6">
                        <h3 class="text-lg font-semibold mb-4 text-gray-800">Document</h3>
                        <p class="text-sm text-gray-600 mb-4">Vous pouvez soit uploader un fichier, soit fournir un lien externe.</p>
                        
                        <div class="mb-4">
                            <label for="document_file" class="block text-sm font-medium text-gray-700 mb-1">
                                Fichier (max 10MB)
                            </label>
                            <input type="file" name="document_file" id="document_file"
                                   accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png,.txt"
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('document_file') border-red-500 @enderror">
                            @error('document_file')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <p class="mt-1 text-xs text-gray-500">Formats acceptés: PDF, Word, Excel, Images, TXT</p>
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">OU</label>
                        </div>

                        <div class="mb-4">
                            <label for="lien_externe" class="block text-sm font-medium text-gray-700 mb-1">
                                Lien externe
                            </label>
                            <input type="url" name="lien_externe" id="lien_externe" value="{{ old('lien_externe') }}"
                                   placeholder="https://..."
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('lien_externe') border-red-500 @enderror">
                            @error('lien_externe')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <p class="mt-1 text-xs text-gray-500">URL vers un document en ligne</p>
                        </div>
                    </div>

                    <div class="flex items-center justify-end space-x-4">
                        <a href="{{ route('preuves.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Annuler
                        </a>
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Créer la Preuve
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


