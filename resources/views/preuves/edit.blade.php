<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Modifier la Preuve') }} - {{ $preuve->intitule }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">
                @if($preuve->statut === 'validee')
                <div class="mb-6 p-4 bg-yellow-50 border-l-4 border-yellow-400">
                    <p class="text-yellow-800">
                        <strong>Attention:</strong> Cette preuve est validée. Seuls les utilisateurs avec la permission de validation peuvent la modifier.
                    </p>
                </div>
                @endif

                <form method="POST" action="{{ route('preuves.update', $preuve) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Informations générales -->
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold mb-4 text-gray-800">Informations générales</h3>
                        
                        <div class="mb-4 p-4 bg-gray-50 rounded-lg">
                            <p class="text-sm text-gray-600 mb-2">
                                <strong>Rattachement:</strong> 
                                @if($preuve->rattachable)
                                    {{ class_basename($preuve->rattachable) }} - {{ $preuve->rattachable->code ?? $preuve->rattachable->intitule }}
                                @else
                                    Non rattaché
                                @endif
                            </p>
                            <p class="text-xs text-gray-500">Le rattachement ne peut pas être modifié après création.</p>
                        </div>

                        <div class="mb-4">
                            <label for="intitule" class="block text-sm font-medium text-gray-700 mb-1">
                                Intitulé <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="intitule" id="intitule" value="{{ old('intitule', $preuve->intitule) }}" required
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
                                      class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('description') border-red-500 @enderror">{{ old('description', $preuve->description) }}</textarea>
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
                                    <option value="{{ $type }}" {{ old('type', $preuve->type) === $type ? 'selected' : '' }}>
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
                                    <option value="{{ $niveau }}" {{ old('niveau_confidentialite', $preuve->niveau_confidentialite) === $niveau ? 'selected' : '' }}>
                                        {{ ucfirst(str_replace('_', ' ', $niveau)) }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Document actuel -->
                    @if($preuve->document)
                    <div class="mb-6 border-t pt-6">
                        <h3 class="text-lg font-semibold mb-4 text-gray-800">Document actuel</h3>
                        <div class="p-4 bg-gray-50 rounded-lg mb-4">
                            @if($preuve->document->fichier_chemin)
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="font-medium text-gray-900">{{ $preuve->document->fichier_nom }}</p>
                                    <p class="text-sm text-gray-500">{{ $preuve->document->taille_formatee }} • {{ $preuve->document->extension }}</p>
                                </div>
                                <a href="{{ Storage::url($preuve->document->fichier_chemin) }}" target="_blank" 
                                   class="text-blue-600 hover:text-blue-900">
                                    Télécharger
                                </a>
                            </div>
                            @elseif($preuve->document->metadata && isset($preuve->document->metadata['lien_externe']))
                            <div>
                                <p class="font-medium text-gray-900 mb-1">Lien externe</p>
                                <a href="{{ $preuve->document->metadata['lien_externe'] }}" target="_blank" 
                                   class="text-blue-600 hover:text-blue-900 underline">
                                    {{ $preuve->document->metadata['lien_externe'] }}
                                </a>
                            </div>
                            @endif
                        </div>
                        <p class="text-sm text-gray-600 mb-4">Pour remplacer le document, uploader un nouveau fichier ou fournir un nouveau lien.</p>
                    </div>
                    @endif

                    <!-- Nouveau document -->
                    <div class="mb-6 border-t pt-6">
                        <h3 class="text-lg font-semibold mb-4 text-gray-800">Nouveau document (optionnel)</h3>
                        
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
                        <a href="{{ route('preuves.show', $preuve) }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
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


