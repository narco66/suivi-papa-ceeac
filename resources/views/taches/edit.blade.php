<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Modifier la Tâche') }} - {{ $tache->code }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">
                <form method="POST" action="{{ route('taches.update', $tache) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="intitule" class="block text-sm font-medium text-gray-700 mb-1">
                            Intitulé <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="intitule" id="intitule" value="{{ old('intitule', $tache->intitule) }}" required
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
                                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('description') border-red-500 @enderror">{{ old('description', $tache->description) }}</textarea>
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
                                <option value="{{ $user->id }}" {{ old('responsable_id', $tache->responsable_id) == $user->id ? 'selected' : '' }}>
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
                                <option value="elevee" {{ old('priorite', $tache->priorite) === 'elevee' ? 'selected' : '' }}>Élevée</option>
                                <option value="moyenne" {{ old('priorite', $tache->priorite) === 'moyenne' ? 'selected' : '' }}>Moyenne</option>
                                <option value="basse" {{ old('priorite', $tache->priorite) === 'basse' ? 'selected' : '' }}>Basse</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                        <div>
                            <label for="date_debut_prevu" class="block text-sm font-medium text-gray-700 mb-1">
                                Date de début prévue
                            </label>
                            <input type="date" name="date_debut_prevu" id="date_debut_prevu" 
                                   value="{{ old('date_debut_prevu', $tache->date_debut_prevu?->format('Y-m-d')) }}"
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>
                        <div>
                            <label for="date_fin_prevu" class="block text-sm font-medium text-gray-700 mb-1">
                                Date de fin prévue
                            </label>
                            <input type="date" name="date_fin_prevu" id="date_fin_prevu" 
                                   value="{{ old('date_fin_prevu', $tache->date_fin_prevu?->format('Y-m-d')) }}"
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>
                        <div>
                            <label for="duree_estimee_jours" class="block text-sm font-medium text-gray-700 mb-1">
                                Durée estimée (jours)
                            </label>
                            <input type="number" name="duree_estimee_jours" id="duree_estimee_jours" 
                                   value="{{ old('duree_estimee_jours', $tache->duree_estimee_jours) }}"
                                   min="1" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="statut" class="block text-sm font-medium text-gray-700 mb-1">
                            Statut
                        </label>
                        <select name="statut" id="statut"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="non_demarree" {{ old('statut', $tache->statut) === 'non_demarree' ? 'selected' : '' }}>Non démarrée</option>
                            <option value="en_cours" {{ old('statut', $tache->statut) === 'en_cours' ? 'selected' : '' }}>En cours</option>
                            <option value="suspendue" {{ old('statut', $tache->statut) === 'suspendue' ? 'selected' : '' }}>Suspendue</option>
                            <option value="achevee" {{ old('statut', $tache->statut) === 'achevee' ? 'selected' : '' }}>Achevée</option>
                            <option value="annulee" {{ old('statut', $tache->statut) === 'annulee' ? 'selected' : '' }}>Annulée</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <p class="text-sm text-gray-500">
                            <strong>Activité:</strong> {{ $tache->activite->code }} - {{ $tache->activite->intitule }}
                            @if($tache->tacheParent)
                            | <strong>Tâche Parent:</strong> {{ $tache->tacheParent->code }}
                            @endif
                        </p>
                    </div>

                    <div class="mb-4 bg-blue-50 border-l-4 border-blue-500 p-4">
                        <p class="text-sm text-blue-700">
                            <strong>Note:</strong> Pour mettre à jour l'avancement de cette tâche, utilisez la fonctionnalité dédiée sur la page de détails.
                        </p>
                    </div>

                    <div class="flex items-center justify-end space-x-4">
                        <a href="{{ route('taches.show', $tache) }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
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




