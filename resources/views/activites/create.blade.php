<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Créer une Activité') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">
                <form method="POST" action="{{ route('activites.store') }}">
                    @csrf

                    <!-- Informations générales -->
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold mb-4 text-gray-800">Informations générales</h3>
                        
                        <div class="mb-4">
                            <label for="action_prioritaire_id" class="block text-sm font-medium text-gray-700 mb-1">
                                Action Prioritaire <span class="text-red-500">*</span>
                            </label>
                            <select name="action_prioritaire_id" id="action_prioritaire_id" required
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('action_prioritaire_id') border-red-500 @enderror">
                                <option value="">Sélectionner une action prioritaire</option>
                                @foreach(\App\Models\ActionPrioritaire::with('axeStrategique')->get() as $action)
                                <option value="{{ $action->id }}" {{ (old('action_prioritaire_id', $actionPrioritaire->id ?? null) == $action->id) ? 'selected' : '' }}>
                                    {{ $action->code }} - {{ $action->intitule }}
                                </option>
                                @endforeach
                            </select>
                            @error('action_prioritaire_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="code" class="block text-sm font-medium text-gray-700 mb-1">
                                Code <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="code" id="code" value="{{ old('code') }}" required
                                   placeholder="Ex: ACT-2025-001"
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('code') border-red-500 @enderror">
                            @error('code')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="direction_id" class="block text-sm font-medium text-gray-700 mb-1">
                                Direction Responsable <span class="text-red-500">*</span>
                            </label>
                            <select name="direction_id" id="direction_id" required
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('direction_id') border-red-500 @enderror">
                                <option value="">Sélectionner une direction</option>
                                @foreach(\App\Models\Structure::where('type', 'direction')->get() as $structure)
                                <option value="{{ $structure->id }}" {{ old('direction_id') == $structure->id ? 'selected' : '' }}>
                                    {{ $structure->nom }}
                                </option>
                                @endforeach
                            </select>
                            @error('direction_id')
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
                                <label for="responsable_operationnel_id" class="block text-sm font-medium text-gray-700 mb-1">
                                    Responsable Opérationnel
                                </label>
                                <select name="responsable_operationnel_id" id="responsable_operationnel_id"
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="">Sélectionner un responsable</option>
                                    @foreach(\App\Models\User::all() as $user)
                                    <option value="{{ $user->id }}" {{ old('responsable_operationnel_id') == $user->id ? 'selected' : '' }}>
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
                                    <option value="faible" {{ old('priorite') === 'faible' ? 'selected' : '' }}>Faible</option>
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
                    </div>

                    <!-- Chiffrage financier -->
                    <div class="mb-6 border-t pt-6">
                        <h3 class="text-lg font-semibold mb-4 text-gray-800">Chiffrage Financier</h3>
                        <p class="text-sm text-gray-600 mb-4">Le chiffrage financier est obligatoire au niveau activité selon le cahier des charges.</p>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label for="cout_estime_total" class="block text-sm font-medium text-gray-700 mb-1">
                                    Coût Total Estimé
                                </label>
                                <input type="number" name="cout_estime_total" id="cout_estime_total" value="{{ old('cout_estime_total') }}"
                                       step="0.01" min="0" placeholder="0.00"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('cout_estime_total') border-red-500 @enderror">
                                @error('cout_estime_total')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="devise" class="block text-sm font-medium text-gray-700 mb-1">
                                    Devise
                                </label>
                                <select name="devise" id="devise"
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="XOF" {{ old('devise', 'XOF') === 'XOF' ? 'selected' : '' }}>XOF (Franc CFA)</option>
                                    <option value="XAF" {{ old('devise') === 'XAF' ? 'selected' : '' }}>XAF (Franc CFA BEAC)</option>
                                    <option value="EUR" {{ old('devise') === 'EUR' ? 'selected' : '' }}>EUR (Euro)</option>
                                    <option value="USD" {{ old('devise') === 'USD' ? 'selected' : '' }}>USD (Dollar US)</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="source_financement" class="block text-sm font-medium text-gray-700 mb-1">
                                Source de Financement
                            </label>
                            <select name="source_financement" id="source_financement"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">Sélectionner une source</option>
                                <option value="budget_communautaire" {{ old('source_financement') === 'budget_communautaire' ? 'selected' : '' }}>Budget Communautaire</option>
                                <option value="partenaire" {{ old('source_financement') === 'partenaire' ? 'selected' : '' }}>Partenaire</option>
                                <option value="financement_mixte" {{ old('source_financement') === 'financement_mixte' ? 'selected' : '' }}>Financement Mixte</option>
                                <option value="autre" {{ old('source_financement') === 'autre' ? 'selected' : '' }}>Autre</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="source_financement_detail" class="block text-sm font-medium text-gray-700 mb-1">
                                Détail Source de Financement
                            </label>
                            <input type="text" name="source_financement_detail" id="source_financement_detail" value="{{ old('source_financement_detail') }}"
                                   placeholder="Préciser la source si partenaire ou autre"
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div class="mb-4">
                            <label for="exercice_budgetaire" class="block text-sm font-medium text-gray-700 mb-1">
                                Exercice Budgétaire
                            </label>
                            <input type="number" name="exercice_budgetaire" id="exercice_budgetaire" value="{{ old('exercice_budgetaire', date('Y')) }}"
                                   min="2020" max="2100" placeholder="{{ date('Y') }}"
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <!-- Ventilation budgétaire -->
                        <div class="mb-4 border-t pt-4">
                            <h4 class="text-md font-semibold mb-3 text-gray-700">Ventilation Budgétaire (optionnel)</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="budget_personnel" class="block text-sm font-medium text-gray-700 mb-1">
                                        Budget Personnel
                                    </label>
                                    <input type="number" name="budget_personnel" id="budget_personnel" value="{{ old('budget_personnel') }}"
                                           step="0.01" min="0" placeholder="0.00"
                                           class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                </div>
                                <div>
                                    <label for="budget_fonctionnement" class="block text-sm font-medium text-gray-700 mb-1">
                                        Budget Fonctionnement
                                    </label>
                                    <input type="number" name="budget_fonctionnement" id="budget_fonctionnement" value="{{ old('budget_fonctionnement') }}"
                                           step="0.01" min="0" placeholder="0.00"
                                           class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                </div>
                                <div>
                                    <label for="budget_investissement" class="block text-sm font-medium text-gray-700 mb-1">
                                        Budget Investissement
                                    </label>
                                    <input type="number" name="budget_investissement" id="budget_investissement" value="{{ old('budget_investissement') }}"
                                           step="0.01" min="0" placeholder="0.00"
                                           class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                </div>
                                <div>
                                    <label for="budget_prestations" class="block text-sm font-medium text-gray-700 mb-1">
                                        Budget Prestations
                                    </label>
                                    <input type="number" name="budget_prestations" id="budget_prestations" value="{{ old('budget_prestations') }}"
                                           step="0.01" min="0" placeholder="0.00"
                                           class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                </div>
                                <div>
                                    <label for="budget_autres" class="block text-sm font-medium text-gray-700 mb-1">
                                        Budget Autres
                                    </label>
                                    <input type="number" name="budget_autres" id="budget_autres" value="{{ old('budget_autres') }}"
                                           step="0.01" min="0" placeholder="0.00"
                                           class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="justification_non_chiffrage" class="block text-sm font-medium text-gray-700 mb-1">
                                Justification si non chiffrage
                            </label>
                            <textarea name="justification_non_chiffrage" id="justification_non_chiffrage" rows="2"
                                      placeholder="Si l'activité n'est pas chiffrée, justifier la raison"
                                      class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('justification_non_chiffrage') }}</textarea>
                        </div>
                    </div>

                    <div class="flex items-center justify-end space-x-4">
                        <a href="{{ route('activites.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Annuler
                        </a>
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Créer l'Activité
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>




