<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Modifier le KPI') }} - {{ $kpi->code }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">
                <form method="POST" action="{{ route('kpis.update', $kpi) }}">
                    @csrf
                    @method('PUT')

                    <!-- Informations générales -->
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold mb-4 text-gray-800">Informations générales</h3>
                        
                        <div class="mb-4 p-4 bg-gray-50 rounded-lg">
                            <p class="text-sm text-gray-600 mb-2">
                                <strong>Rattachement:</strong> 
                                @if($kpi->rattachable)
                                    {{ class_basename($kpi->rattachable) }} - {{ $kpi->rattachable->code ?? $kpi->rattachable->intitule }}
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
                            <input type="text" name="intitule" id="intitule" value="{{ old('intitule', $kpi->intitule) }}" required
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
                                      class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('description') border-red-500 @enderror">{{ old('description', $kpi->description) }}</textarea>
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
                                    <option value="{{ $type }}" {{ old('type', $kpi->type) === $type ? 'selected' : '' }}>
                                        {{ ucfirst($type) }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('type')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="periodicite_mesure" class="block text-sm font-medium text-gray-700 mb-1">
                                    Périodicité de mesure
                                </label>
                                <select name="periodicite_mesure" id="periodicite_mesure"
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    @foreach($periodicites as $periodicite)
                                    <option value="{{ $periodicite }}" {{ old('periodicite_mesure', $kpi->periodicite_mesure) === $periodicite ? 'selected' : '' }}>
                                        {{ ucfirst($periodicite) }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label for="methode_calcul" class="block text-sm font-medium text-gray-700 mb-1">
                                    Méthode de calcul
                                </label>
                                <input type="text" name="methode_calcul" id="methode_calcul" value="{{ old('methode_calcul', $kpi->methode_calcul) }}"
                                       placeholder="Ex: Somme des valeurs / Nombre d'éléments"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>
                            <div>
                                <label for="source_donnees" class="block text-sm font-medium text-gray-700 mb-1">
                                    Source de données
                                </label>
                                <input type="text" name="source_donnees" id="source_donnees" value="{{ old('source_donnees', $kpi->source_donnees) }}"
                                       placeholder="Ex: Système de suivi, Enquête, etc."
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="responsable_suivi_id" class="block text-sm font-medium text-gray-700 mb-1">
                                Responsable du suivi
                            </label>
                            <select name="responsable_suivi_id" id="responsable_suivi_id"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">Sélectionner un responsable</option>
                                @foreach($responsables as $responsable)
                                <option value="{{ $responsable->id }}" {{ old('responsable_suivi_id', $kpi->responsable_suivi_id) == $responsable->id ? 'selected' : '' }}>
                                    {{ $responsable->name }} ({{ $responsable->fonction ?? 'N/A' }})
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="flex items-center">
                                <input type="checkbox" name="calcul_automatique" value="1" {{ old('calcul_automatique', $kpi->calcul_automatique) ? 'checked' : '' }}
                                       class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <span class="ml-2 text-sm text-gray-700">Calcul automatique</span>
                            </label>
                        </div>

                        <div class="mb-4">
                            <label for="statut" class="block text-sm font-medium text-gray-700 mb-1">
                                Statut
                            </label>
                            <select name="statut" id="statut"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                @foreach($statuts as $statut)
                                <option value="{{ $statut }}" {{ old('statut', $kpi->statut) === $statut ? 'selected' : '' }}>
                                    {{ ucfirst($statut) }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Valeurs et seuils -->
                    <div class="mb-6 border-t pt-6">
                        <h3 class="text-lg font-semibold mb-4 text-gray-800">Valeurs et Seuils</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                            <div>
                                <label for="valeur_baseline" class="block text-sm font-medium text-gray-700 mb-1">
                                    Valeur Baseline
                                </label>
                                <input type="number" name="valeur_baseline" id="valeur_baseline" value="{{ old('valeur_baseline', $kpi->valeur_baseline) }}"
                                       step="0.01" min="0" placeholder="0.00"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>
                            <div>
                                <label for="valeur_cible" class="block text-sm font-medium text-gray-700 mb-1">
                                    Valeur Cible
                                </label>
                                <input type="number" name="valeur_cible" id="valeur_cible" value="{{ old('valeur_cible', $kpi->valeur_cible) }}"
                                       step="0.01" min="0" placeholder="0.00"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>
                            <div>
                                <label for="valeur_actuelle" class="block text-sm font-medium text-gray-700 mb-1">
                                    Valeur Actuelle
                                </label>
                                <input type="number" name="valeur_actuelle" id="valeur_actuelle" value="{{ old('valeur_actuelle', $kpi->valeur_actuelle) }}"
                                       step="0.01" min="0" placeholder="0.00"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <p class="mt-1 text-xs text-gray-500">Note: Pour mettre à jour la valeur avec historique, utilisez la page de détails.</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label for="seuil_alerte_bas" class="block text-sm font-medium text-gray-700 mb-1">
                                    Seuil d'alerte bas
                                </label>
                                <input type="number" name="seuil_alerte_bas" id="seuil_alerte_bas" value="{{ old('seuil_alerte_bas', $kpi->seuil_alerte_bas) }}"
                                       step="0.01" placeholder="0.00"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <p class="mt-1 text-xs text-gray-500">Alerte si valeur en dessous de ce seuil</p>
                            </div>
                            <div>
                                <label for="seuil_alerte_haut" class="block text-sm font-medium text-gray-700 mb-1">
                                    Seuil d'alerte haut
                                </label>
                                <input type="number" name="seuil_alerte_haut" id="seuil_alerte_haut" value="{{ old('seuil_alerte_haut', $kpi->seuil_alerte_haut) }}"
                                       step="0.01" placeholder="0.00"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <p class="mt-1 text-xs text-gray-500">Alerte si valeur au-dessus de ce seuil</p>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-end space-x-4">
                        <a href="{{ route('kpis.show', $kpi) }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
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


