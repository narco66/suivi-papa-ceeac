<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Créer une Tâche') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">
                <form method="POST" action="{{ route('taches.store') }}">
                    @csrf

                    <div class="mb-4">
                        <label for="activite_id" class="block text-sm font-medium text-gray-700 mb-1">
                            Activité <span class="text-red-500">*</span>
                        </label>
                        <select name="activite_id" id="activite_id" required
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('activite_id') border-red-500 @enderror">
                            <option value="">Sélectionner une activité</option>
                            @foreach(\App\Models\Activite::with('actionPrioritaire')->get() as $activiteOption)
                            <option value="{{ $activiteOption->id }}" {{ (old('activite_id', $activite->id ?? null) == $activiteOption->id) ? 'selected' : '' }}>
                                {{ $activiteOption->code }} - {{ $activiteOption->intitule }}
                            </option>
                            @endforeach
                        </select>
                        @error('activite_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="tache_parent_id" class="block text-sm font-medium text-gray-700 mb-1">
                            Tâche Parent (Sous-tâche)
                        </label>
                        <select name="tache_parent_id" id="tache_parent_id"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Aucune (tâche principale)</option>
                            @foreach(\App\Models\Tache::whereNull('tache_parent_id')->get() as $tacheParent)
                            <option value="{{ $tacheParent->id }}" {{ old('tache_parent_id') == $tacheParent->id ? 'selected' : '' }}>
                                {{ $tacheParent->code }} - {{ $tacheParent->intitule }}
                            </option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-sm text-gray-500">Laissez vide pour créer une tâche principale, ou sélectionnez une tâche pour créer une sous-tâche</p>
                    </div>

                    <div class="mb-4">
                        <label for="code" class="block text-sm font-medium text-gray-700 mb-1">
                            Code <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="code" id="code" value="{{ old('code') }}" required
                               placeholder="Ex: T-2025-001"
                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('code') border-red-500 @enderror">
                        @error('code')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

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
                            <label for="responsable_id" class="block text-sm font-medium text-gray-700 mb-1">
                                Responsable
                            </label>
                            <select name="responsable_id" id="responsable_id"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">Sélectionner un responsable</option>
                                @foreach(\App\Models\User::all() as $user)
                                <option value="{{ $user->id }}" {{ old('responsable_id') == $user->id ? 'selected' : '' }}>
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
                                <option value="elevee" {{ old('priorite') === 'elevee' ? 'selected' : '' }}>Élevée</option>
                                <option value="moyenne" {{ old('priorite') === 'moyenne' ? 'selected' : '' }}>Moyenne</option>
                                <option value="basse" {{ old('priorite') === 'basse' ? 'selected' : '' }}>Basse</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                        <div>
                            <label for="date_debut_prevu" class="block text-sm font-medium text-gray-700 mb-1">
                                Date de début prévue
                            </label>
                            <input type="date" name="date_debut_prevu" id="date_debut_prevu" value="{{ old('date_debut_prevu') }}"
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>
                        <div>
                            <label for="date_fin_prevu" class="block text-sm font-medium text-gray-700 mb-1">
                                Date de fin prévue
                            </label>
                            <input type="date" name="date_fin_prevu" id="date_fin_prevu" value="{{ old('date_fin_prevu') }}"
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>
                        <div>
                            <label for="duree_estimee_jours" class="block text-sm font-medium text-gray-700 mb-1">
                                Durée estimée (jours)
                            </label>
                            <input type="number" name="duree_estimee_jours" id="duree_estimee_jours" value="{{ old('duree_estimee_jours') }}"
                                   min="1" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>
                    </div>

                    <div class="flex items-center justify-end space-x-4">
                        <a href="{{ route('taches.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Annuler
                        </a>
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Créer la Tâche
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>




