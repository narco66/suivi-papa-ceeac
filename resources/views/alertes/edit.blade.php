<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Modifier l\'Alerte') }} - {{ $alerte->code }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">
                <form method="POST" action="{{ route('alertes.update', $alerte) }}">
                    @csrf
                    @method('PUT')

                    <!-- Informations générales -->
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold mb-4 text-gray-800">Informations générales</h3>
                        
                        @if($alerte->rattachable)
                        <div class="mb-4 p-4 bg-gray-50 rounded-lg">
                            <p class="text-sm text-gray-600 mb-2">
                                <strong>Rattachement:</strong> 
                                {{ class_basename($alerte->rattachable) }} - {{ $alerte->rattachable->code ?? $alerte->rattachable->intitule }}
                            </p>
                            <p class="text-xs text-gray-500">Le rattachement ne peut pas être modifié après création.</p>
                        </div>
                        @endif

                        <div class="mb-4">
                            <label for="titre" class="block text-sm font-medium text-gray-700 mb-1">
                                Titre <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="titre" id="titre" value="{{ old('titre', $alerte->titre) }}" required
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
                                      class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('description') border-red-500 @enderror">{{ old('description', $alerte->description) }}</textarea>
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
                                    @foreach($types as $type)
                                    <option value="{{ $type }}" {{ old('type', $alerte->type) === $type ? 'selected' : '' }}>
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
                                    <option value="{{ $niveau }}" {{ old('niveau_criticite', $alerte->niveau_criticite) === $niveau ? 'selected' : '' }}>
                                        {{ ucfirst($niveau) }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('niveau_criticite')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label for="statut" class="block text-sm font-medium text-gray-700 mb-1">
                                    Statut <span class="text-red-500">*</span>
                                </label>
                                <select name="statut" id="statut" required
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('statut') border-red-500 @enderror">
                                    @foreach($statuts as $statut)
                                    <option value="{{ $statut }}" {{ old('statut', $alerte->statut) === $statut ? 'selected' : '' }}>
                                        {{ ucfirst($statut) }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('statut')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="responsable_traitement_id" class="block text-sm font-medium text-gray-700 mb-1">
                                    Responsable du traitement
                                </label>
                                <select name="responsable_traitement_id" id="responsable_traitement_id"
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="">Aucun responsable</option>
                                    @foreach($responsables as $responsable)
                                    <option value="{{ $responsable->id }}" {{ old('responsable_traitement_id', $alerte->responsable_traitement_id) == $responsable->id ? 'selected' : '' }}>
                                        {{ $responsable->name }} ({{ $responsable->fonction ?? 'N/A' }})
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="action_corrective" class="block text-sm font-medium text-gray-700 mb-1">
                                Action corrective
                            </label>
                            <textarea name="action_corrective" id="action_corrective" rows="4"
                                      class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('action_corrective', $alerte->action_corrective) }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label for="commentaire" class="block text-sm font-medium text-gray-700 mb-1">
                                Commentaire
                            </label>
                            <textarea name="commentaire" id="commentaire" rows="3"
                                      class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('commentaire', $alerte->commentaire) }}</textarea>
                        </div>
                    </div>

                    <div class="flex items-center justify-end space-x-4">
                        <a href="{{ route('alertes.show', $alerte) }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Annuler
                        </a>
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Mettre à jour
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>


