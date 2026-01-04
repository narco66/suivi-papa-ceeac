<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ $activite->code }} - {{ $activite->intitule }}
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Action Prioritaire: {{ $activite->actionPrioritaire->code ?? 'N/A' }}
                </p>
            </div>
            <div class="flex space-x-2">
                @can('activites.edit')
                <a href="{{ route('activites.edit', $activite) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                    Modifier
                </a>
                @endcan
                @can('activites.chiffrer')
                <a href="{{ route('activites.edit', $activite) }}#finance" class="bg-purple-500 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded">
                    Chiffrage Financier
                </a>
                @endcan
                <a href="{{ route('activites.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Retour
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Informations générales -->
            <div class="bg-white shadow-sm rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold mb-4">Informations générales</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-500">Code</p>
                        <p class="font-medium">{{ $activite->code }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Statut</p>
                        <p class="font-medium">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                @if($activite->statut === 'achevee') bg-green-100 text-green-800
                                @elseif($activite->statut === 'en_cours') bg-blue-100 text-blue-800
                                @elseif($activite->statut === 'en_retard') bg-red-100 text-red-800
                                @else bg-yellow-100 text-yellow-800
                                @endif">
                                {{ ucfirst(str_replace('_', ' ', $activite->statut)) }}
                            </span>
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Action Prioritaire</p>
                        <p class="font-medium">
                            <a href="{{ route('actions-prioritaires.show', $activite->actionPrioritaire) }}" class="text-blue-600 hover:text-blue-900">
                                {{ $activite->actionPrioritaire->code }} - {{ $activite->actionPrioritaire->intitule }}
                            </a>
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Direction Responsable</p>
                        <p class="font-medium">{{ $activite->direction->nom ?? 'N/A' }}</p>
                    </div>
                    @if($activite->responsableOperationnel)
                    <div>
                        <p class="text-sm text-gray-500">Responsable Opérationnel</p>
                        <p class="font-medium">{{ $activite->responsableOperationnel->name }}</p>
                    </div>
                    @endif
                    <div>
                        <p class="text-sm text-gray-500">Avancement physique</p>
                        <div class="flex items-center">
                            <div class="w-32 bg-gray-200 rounded-full h-2 mr-2">
                                <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $activite->avancement_physique ?? 0 }}%"></div>
                            </div>
                            <span class="font-medium">{{ number_format($activite->avancement_physique ?? 0, 1) }}%</span>
                        </div>
                    </div>
                    @if($activite->date_debut_prevu)
                    <div>
                        <p class="text-sm text-gray-500">Date de début prévue</p>
                        <p class="font-medium">{{ $activite->date_debut_prevu->format('d/m/Y') }}</p>
                    </div>
                    @endif
                    @if($activite->date_fin_prevu)
                    <div>
                        <p class="text-sm text-gray-500">Date de fin prévue</p>
                        <p class="font-medium">{{ $activite->date_fin_prevu->format('d/m/Y') }}</p>
                    </div>
                    @endif
                    @if($activite->duree_estimee_jours)
                    <div>
                        <p class="text-sm text-gray-500">Durée estimée</p>
                        <p class="font-medium">{{ $activite->duree_estimee_jours }} jours</p>
                    </div>
                    @endif
                </div>
                @if($activite->description)
                <div class="mt-4">
                    <p class="text-sm text-gray-500">Description</p>
                    <p class="text-gray-900">{{ $activite->description }}</p>
                </div>
                @endif
            </div>

            <!-- Chiffrage Financier -->
            <div class="bg-white shadow-sm rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold mb-4">Chiffrage Financier</h3>
                @if($activite->cout_estime_total)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <p class="text-sm text-gray-500">Coût Total Estimé</p>
                        <p class="text-xl font-bold text-gray-900">
                            {{ number_format($activite->cout_estime_total, 0, ',', ' ') }} {{ $activite->devise ?? 'FCFA' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Source de Financement</p>
                        <p class="font-medium">{{ ucfirst(str_replace('_', ' ', $activite->source_financement ?? 'N/A')) }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Montant Engagé</p>
                        <p class="font-medium text-blue-600">
                            {{ number_format($activite->montant_engage ?? 0, 0, ',', ' ') }} {{ $activite->devise ?? 'FCFA' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Montant Réalisé</p>
                        <p class="font-medium text-green-600">
                            {{ number_format($activite->montant_realise ?? 0, 0, ',', ' ') }} {{ $activite->devise ?? 'FCFA' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Taux d'Exécution Financière</p>
                        <div class="flex items-center">
                            <div class="w-32 bg-gray-200 rounded-full h-2 mr-2">
                                <div class="bg-green-600 h-2 rounded-full" style="width: {{ min($activite->taux_execution_financiere ?? 0, 100) }}%"></div>
                            </div>
                            <span class="font-medium">{{ number_format($activite->taux_execution_financiere ?? 0, 1) }}%</span>
                        </div>
                    </div>
                    @if($activite->exercice_budgetaire)
                    <div>
                        <p class="text-sm text-gray-500">Exercice Budgétaire</p>
                        <p class="font-medium">{{ $activite->exercice_budgetaire }}</p>
                    </div>
                    @endif
                </div>

                <!-- Ventilation budgétaire -->
                @if($activite->budget_personnel || $activite->budget_fonctionnement || $activite->budget_investissement || $activite->budget_prestations || $activite->budget_autres)
                <div class="border-t pt-4 mt-4">
                    <h4 class="text-md font-semibold mb-3 text-gray-700">Ventilation Budgétaire</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @if($activite->budget_personnel)
                        <div>
                            <p class="text-sm text-gray-500">Budget Personnel</p>
                            <p class="font-medium">{{ number_format($activite->budget_personnel, 0, ',', ' ') }} {{ $activite->devise ?? 'FCFA' }}</p>
                        </div>
                        @endif
                        @if($activite->budget_fonctionnement)
                        <div>
                            <p class="text-sm text-gray-500">Budget Fonctionnement</p>
                            <p class="font-medium">{{ number_format($activite->budget_fonctionnement, 0, ',', ' ') }} {{ $activite->devise ?? 'FCFA' }}</p>
                        </div>
                        @endif
                        @if($activite->budget_investissement)
                        <div>
                            <p class="text-sm text-gray-500">Budget Investissement</p>
                            <p class="font-medium">{{ number_format($activite->budget_investissement, 0, ',', ' ') }} {{ $activite->devise ?? 'FCFA' }}</p>
                        </div>
                        @endif
                        @if($activite->budget_prestations)
                        <div>
                            <p class="text-sm text-gray-500">Budget Prestations</p>
                            <p class="font-medium">{{ number_format($activite->budget_prestations, 0, ',', ' ') }} {{ $activite->devise ?? 'FCFA' }}</p>
                        </div>
                        @endif
                        @if($activite->budget_autres)
                        <div>
                            <p class="text-sm text-gray-500">Budget Autres</p>
                            <p class="font-medium">{{ number_format($activite->budget_autres, 0, ',', ' ') }} {{ $activite->devise ?? 'FCFA' }}</p>
                        </div>
                        @endif
                    </div>
                </div>
                @endif
                @else
                <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4">
                    <p class="text-sm text-yellow-700">
                        Cette activité n'est pas encore chiffrée. 
                        @can('activites.chiffrer')
                        <a href="{{ route('activites.edit', $activite) }}#finance" class="font-medium underline">Ajouter le chiffrage financier</a>
                        @endcan
                    </p>
                    @if($activite->justification_non_chiffrage)
                    <p class="text-sm text-yellow-600 mt-2">
                        <strong>Justification:</strong> {{ $activite->justification_non_chiffrage }}
                    </p>
                    @endif
                </div>
                @endif
            </div>

            <!-- Tâches -->
            <div class="bg-white shadow-sm rounded-lg p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold">Tâches</h3>
                    @can('taches.create')
                    <a href="{{ route('taches.create', ['activite_id' => $activite->id]) }}" 
                       class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm">
                        + Ajouter une Tâche
                    </a>
                    @endcan
                </div>

                @if($activite->taches->count() > 0)
                <div class="space-y-4">
                    @foreach($activite->taches as $tache)
                    <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <div class="flex items-center space-x-2 mb-2">
                                    <span class="font-semibold text-gray-900">{{ $tache->code }}</span>
                                    <span class="text-sm text-gray-500">-</span>
                                    <span class="text-gray-700">{{ $tache->intitule }}</span>
                                </div>
                                @if($tache->description)
                                <p class="text-sm text-gray-600 mb-2">{{ Str::limit($tache->description, 150) }}</p>
                                @endif
                                <div class="flex items-center space-x-4 text-sm">
                                    <span class="text-gray-500">
                                        Avancement: <span class="font-medium">{{ number_format($tache->avancement ?? 0, 1) }}%</span>
                                    </span>
                                    <span class="text-gray-500">
                                        Statut: <span class="font-medium">{{ ucfirst(str_replace('_', ' ', $tache->statut)) }}</span>
                                    </span>
                                </div>
                            </div>
                            <div class="ml-4">
                                <a href="{{ route('taches.show', $tache) }}" 
                                   class="text-blue-600 hover:text-blue-900 text-sm font-medium">
                                    Voir →
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-gray-500 text-center py-8">Aucune tâche définie.</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>




