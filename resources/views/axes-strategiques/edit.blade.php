<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Modifier l\'Axe Stratégique') }} - {{ $axeStrategique->code }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">
                <form method="POST" action="{{ route('axes-strategiques.update', $axeStrategique) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="code" class="block text-sm font-medium text-gray-700 mb-1">
                            Code <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="code" id="code" value="{{ old('code', $axeStrategique->code) }}" required
                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('code') border-red-500 @enderror">
                        @error('code')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="intitule" class="block text-sm font-medium text-gray-700 mb-1">
                            Intitulé <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="intitule" id="intitule" value="{{ old('intitule', $axeStrategique->intitule) }}" required
                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('intitule') border-red-500 @enderror">
                        @error('intitule')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="structure_id" class="block text-sm font-medium text-gray-700 mb-1">
                            Structure
                        </label>
                        <select name="structure_id" id="structure_id"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Sélectionner une structure</option>
                            @foreach(\App\Models\Structure::all() as $structure)
                            <option value="{{ $structure->id }}" {{ old('structure_id', $axeStrategique->structure_id) == $structure->id ? 'selected' : '' }}>
                                {{ $structure->nom }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">
                            Description
                        </label>
                        <textarea name="description" id="description" rows="4"
                                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('description') border-red-500 @enderror">{{ old('description', $axeStrategique->description) }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="responsable_id" class="block text-sm font-medium text-gray-700 mb-1">
                                Responsable
                            </label>
                            <select name="responsable_id" id="responsable_id"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">Sélectionner un responsable</option>
                                @foreach(\App\Models\User::all() as $user)
                                <option value="{{ $user->id }}" {{ old('responsable_id', $axeStrategique->responsable_id) == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }} ({{ $user->fonction ?? 'N/A' }})
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="priorite" class="block text-sm font-medium text-gray-700 mb-1">
                                Priorité
                            </label>
                            <select name="priorite" id="priorite"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">Sélectionner une priorité</option>
                                <option value="elevee" {{ old('priorite', $axeStrategique->priorite) === 'elevee' ? 'selected' : '' }}>Élevée</option>
                                <option value="moyenne" {{ old('priorite', $axeStrategique->priorite) === 'moyenne' ? 'selected' : '' }}>Moyenne</option>
                                <option value="faible" {{ old('priorite', $axeStrategique->priorite) === 'faible' ? 'selected' : '' }}>Faible</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="date_debut" class="block text-sm font-medium text-gray-700 mb-1">
                                Date de début
                            </label>
                            <input type="date" name="date_debut" id="date_debut" 
                                   value="{{ old('date_debut', $axeStrategique->date_debut?->format('Y-m-d')) }}"
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>
                        <div>
                            <label for="date_fin" class="block text-sm font-medium text-gray-700 mb-1">
                                Date de fin
                            </label>
                            <input type="date" name="date_fin" id="date_fin" 
                                   value="{{ old('date_fin', $axeStrategique->date_fin?->format('Y-m-d')) }}"
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>
                    </div>

                    <div class="mb-4">
                        <p class="text-sm text-gray-500">
                            <strong>Objectif Global:</strong> {{ $axeStrategique->objectifGlobal->code }} - {{ $axeStrategique->objectifGlobal->intitule }} | 
                            <strong>Statut:</strong> {{ ucfirst($axeStrategique->statut) }}
                        </p>
                    </div>

                    <div class="flex items-center justify-end space-x-4">
                        <a href="{{ route('axes-strategiques.show', $axeStrategique) }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Annuler
                        </a>
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Enregistrer les modifications
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>




