<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Upload Rapide de Document') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">
                <div class="mb-6 p-4 bg-blue-50 border-l-4 border-blue-400">
                    <p class="text-blue-800">
                        <strong>Upload rapide :</strong> Cette fonctionnalité permet d'uploader rapidement un document. 
                        Les informations détaillées pourront être complétées ultérieurement depuis la page d'édition.
                    </p>
                </div>

                <form method="POST" action="{{ route('documents.upload') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-6">
                        <label for="fichier" class="block text-sm font-medium text-gray-700 mb-1">
                            Fichier <span class="text-red-500">*</span> (max 20MB)
                        </label>
                        <input type="file" name="fichier" id="fichier" required
                               accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png,.txt,.zip,.rar"
                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('fichier') border-red-500 @enderror">
                        @error('fichier')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-gray-500">Formats acceptés: PDF, Word, Excel, Images, TXT, ZIP, RAR</p>
                    </div>

                    <div class="mb-6 border-t pt-6">
                        <h3 class="text-lg font-semibold mb-4 text-gray-800">Rattachement (optionnel)</h3>
                        <p class="text-sm text-gray-600 mb-4">Vous pouvez rattacher ce document à un élément de la chaîne PAPA.</p>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label for="rattachable_type" class="block text-sm font-medium text-gray-700 mb-1">
                                    Type de rattachement
                                </label>
                                <select name="rattachable_type" id="rattachable_type"
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="">Aucun rattachement</option>
                                    <option value="App\Models\Papa">PAPA</option>
                                    <option value="App\Models\ObjectifGlobal">Objectif Global</option>
                                    <option value="App\Models\AxeStrategique">Axe Stratégique</option>
                                    <option value="App\Models\ActionPrioritaire">Action Prioritaire</option>
                                    <option value="App\Models\Activite">Activité</option>
                                    <option value="App\Models\Tache">Tâche</option>
                                    <option value="App\Models\Kpi">KPI</option>
                                    <option value="App\Models\Preuve">Preuve</option>
                                </select>
                            </div>
                            <div>
                                <label for="rattachable_id" class="block text-sm font-medium text-gray-700 mb-1">
                                    Élément
                                </label>
                                <input type="number" name="rattachable_id" id="rattachable_id"
                                       placeholder="ID de l'élément"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>
                        </div>
                    </div>

                    <div class="mb-6 border-t pt-6">
                        <h3 class="text-lg font-semibold mb-4 text-gray-800">Type (optionnel)</h3>
                        <select name="type" id="type"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="autre">Autre</option>
                            <option value="rapport">Rapport</option>
                            <option value="decision">Décision</option>
                            <option value="note">Note</option>
                            <option value="pv">PV</option>
                            <option value="arrete">Arrêté</option>
                            <option value="resolution">Résolution</option>
                            <option value="document_financier">Document Financier</option>
                            <option value="photo">Photo</option>
                            <option value="scan">Scan</option>
                            <option value="attestation">Attestation</option>
                            <option value="modele">Modèle</option>
                            <option value="rapport_genere">Rapport Généré</option>
                        </select>
                    </div>

                    <div class="flex items-center justify-end space-x-4">
                        <a href="{{ route('documents.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Annuler
                        </a>
                        <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                            📤 Uploader
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>


