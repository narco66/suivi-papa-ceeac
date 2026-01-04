<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Modifier le Document') }} - {{ $document->titre }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">
                <form method="POST" action="{{ route('documents.update', $document) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Informations générales -->
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold mb-4 text-gray-800">Informations générales</h3>
                        
                        @if($document->rattachable)
                        <div class="mb-4 p-4 bg-gray-50 rounded-lg">
                            <p class="text-sm text-gray-600 mb-2">
                                <strong>Rattachement:</strong> 
                                {{ class_basename($document->rattachable) }} - {{ $document->rattachable->code ?? $document->rattachable->intitule ?? $document->rattachable->titre }}
                            </p>
                            <p class="text-xs text-gray-500">Le rattachement ne peut pas être modifié après création.</p>
                        </div>
                        @endif

                        <div class="mb-4">
                            <label for="titre" class="block text-sm font-medium text-gray-700 mb-1">
                                Titre <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="titre" id="titre" value="{{ old('titre', $document->titre) }}" required
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('titre') border-red-500 @enderror">
                            @error('titre')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-1">
                                Description
                            </label>
                            <textarea name="description" id="description" rows="4"
                                      class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('description') border-red-500 @enderror">{{ old('description', $document->description) }}</textarea>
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
                                    <option value="{{ $type }}" {{ old('type', $document->type) === $type ? 'selected' : '' }}>
                                        {{ ucfirst(str_replace('_', ' ', $type)) }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('type')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="categorie" class="block text-sm font-medium text-gray-700 mb-1">
                                    Catégorie
                                </label>
                                <input type="text" name="categorie" id="categorie" value="{{ old('categorie', $document->categorie) }}"
                                       placeholder="Ex: Budget, Rapport, etc."
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label for="statut" class="block text-sm font-medium text-gray-700 mb-1">
                                    Statut
                                </label>
                                <select name="statut" id="statut"
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    @foreach($statuts as $statut)
                                    <option value="{{ $statut }}" {{ old('statut', $document->statut) === $statut ? 'selected' : '' }}>
                                        {{ ucfirst($statut) }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="niveau_confidentialite" class="block text-sm font-medium text-gray-700 mb-1">
                                    Niveau de confidentialité
                                </label>
                                <select name="niveau_confidentialite" id="niveau_confidentialite"
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    @foreach($niveauxConfidentialite as $niveau)
                                    <option value="{{ $niveau }}" {{ old('niveau_confidentialite', $document->niveau_confidentialite) === $niveau ? 'selected' : '' }}>
                                        {{ ucfirst(str_replace('_', ' ', $niveau)) }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Fichier actuel -->
                    @if($document->fichier_chemin)
                    <div class="mb-6 border-t pt-6">
                        <h3 class="text-lg font-semibold mb-4 text-gray-800">Fichier actuel</h3>
                        <div class="p-4 bg-gray-50 rounded-lg mb-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="font-medium text-gray-900">{{ $document->fichier_nom }}</p>
                                    <p class="text-sm text-gray-500">{{ $document->taille_formatee }} • {{ strtoupper($document->extension ?? 'N/A') }}</p>
                                </div>
                                <a href="{{ route('documents.download', $document) }}" target="_blank" 
                                   class="text-blue-600 hover:text-blue-900">
                                    Télécharger
                                </a>
                            </div>
                        </div>
                        <p class="text-sm text-gray-600 mb-4">Pour remplacer le fichier, uploader un nouveau fichier ci-dessous. La version sera automatiquement incrémentée.</p>
                    </div>
                    @endif

                    <!-- Nouveau fichier -->
                    <div class="mb-6 border-t pt-6">
                        <h3 class="text-lg font-semibold mb-4 text-gray-800">Nouveau fichier (optionnel)</h3>
                        
                        <div class="mb-4">
                            <label for="fichier" class="block text-sm font-medium text-gray-700 mb-1">
                                Fichier (max 20MB)
                            </label>
                            <input type="file" name="fichier" id="fichier"
                                   accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png,.txt,.zip,.rar"
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('fichier') border-red-500 @enderror">
                            @error('fichier')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <p class="mt-1 text-xs text-gray-500">Formats acceptés: PDF, Word, Excel, Images, TXT, ZIP, RAR</p>
                        </div>
                    </div>

                    <div class="flex items-center justify-end space-x-4">
                        <a href="{{ route('documents.show', $document) }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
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


