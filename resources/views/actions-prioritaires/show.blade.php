<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ $actionPrioritaire->code }} - {{ $actionPrioritaire->intitule }}
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Axe Stratégique: {{ $actionPrioritaire->axeStrategique->code ?? 'N/A' }}
                </p>
            </div>
            <div class="flex space-x-2">
                @can('actions-prioritaires.edit')
                <a href="{{ route('actions-prioritaires.edit', $actionPrioritaire) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                    Modifier
                </a>
                @endcan
                <a href="{{ route('actions-prioritaires.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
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
                        <p class="font-medium">{{ $actionPrioritaire->code }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Statut</p>
                        <p class="font-medium">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                @if($actionPrioritaire->statut === 'achevee') bg-green-100 text-green-800
                                @elseif($actionPrioritaire->statut === 'en_cours') bg-blue-100 text-blue-800
                                @elseif($actionPrioritaire->statut === 'validee') bg-purple-100 text-purple-800
                                @else bg-yellow-100 text-yellow-800
                                @endif">
                                {{ ucfirst(str_replace('_', ' ', $actionPrioritaire->statut)) }}
                            </span>
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Axe Stratégique</p>
                        <p class="font-medium">
                            <a href="{{ route('axes-strategiques.show', $actionPrioritaire->axeStrategique) }}" class="text-blue-600 hover:text-blue-900">
                                {{ $actionPrioritaire->axeStrategique->code }} - {{ $actionPrioritaire->axeStrategique->intitule }}
                            </a>
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Structure</p>
                        <p class="font-medium">{{ $actionPrioritaire->structure->nom ?? 'N/A' }}</p>
                    </div>
                    @if($actionPrioritaire->responsable)
                    <div>
                        <p class="text-sm text-gray-500">Responsable</p>
                        <p class="font-medium">{{ $actionPrioritaire->responsable->name }}</p>
                    </div>
                    @endif
                    @if($actionPrioritaire->priorite)
                    <div>
                        <p class="text-sm text-gray-500">Priorité</p>
                        <p class="font-medium">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                @if($actionPrioritaire->priorite === 'elevee') bg-red-100 text-red-800
                                @elseif($actionPrioritaire->priorite === 'moyenne') bg-yellow-100 text-yellow-800
                                @else bg-green-100 text-green-800
                                @endif">
                                {{ ucfirst($actionPrioritaire->priorite) }}
                            </span>
                        </p>
                    </div>
                    @endif
                    <div>
                        <p class="text-sm text-gray-500">Avancement physique</p>
                        <div class="flex items-center">
                            <div class="w-32 bg-gray-200 rounded-full h-2 mr-2">
                                <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $actionPrioritaire->avancement_physique ?? 0 }}%"></div>
                            </div>
                            <span class="font-medium">{{ number_format($actionPrioritaire->avancement_physique ?? 0, 1) }}%</span>
                        </div>
                    </div>
                    @if($actionPrioritaire->date_debut_prevu)
                    <div>
                        <p class="text-sm text-gray-500">Date de début prévue</p>
                        <p class="font-medium">{{ $actionPrioritaire->date_debut_prevu->format('d/m/Y') }}</p>
                    </div>
                    @endif
                    @if($actionPrioritaire->date_fin_prevu)
                    <div>
                        <p class="text-sm text-gray-500">Date de fin prévue</p>
                        <p class="font-medium">{{ $actionPrioritaire->date_fin_prevu->format('d/m/Y') }}</p>
                    </div>
                    @endif
                </div>
                @if($actionPrioritaire->description)
                <div class="mt-4">
                    <p class="text-sm text-gray-500">Description</p>
                    <p class="text-gray-900">{{ $actionPrioritaire->description }}</p>
                </div>
                @endif
            </div>

            <!-- Activités -->
            <div class="bg-white shadow-sm rounded-lg p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold">Activités</h3>
                    @can('activites.create')
                    <a href="{{ route('activites.create', ['action_prioritaire_id' => $actionPrioritaire->id]) }}" 
                       class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm">
                        + Ajouter une Activité
                    </a>
                    @endcan
                </div>

                @if($actionPrioritaire->activites->count() > 0)
                <div class="space-y-4">
                    @foreach($actionPrioritaire->activites as $activite)
                    <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <div class="flex items-center space-x-2 mb-2">
                                    <span class="font-semibold text-gray-900">{{ $activite->code }}</span>
                                    <span class="text-sm text-gray-500">-</span>
                                    <span class="text-gray-700">{{ $activite->intitule }}</span>
                                </div>
                                @if($activite->description)
                                <p class="text-sm text-gray-600 mb-2">{{ Str::limit($activite->description, 150) }}</p>
                                @endif
                                <div class="flex items-center space-x-4 text-sm">
                                    <span class="text-gray-500">
                                        Avancement: <span class="font-medium">{{ number_format($activite->avancement_physique ?? 0, 1) }}%</span>
                                    </span>
                                    @if($activite->cout_estime_total)
                                    <span class="text-gray-500">
                                        Coût estimé: <span class="font-medium">{{ number_format($activite->cout_estime_total, 0, ',', ' ') }} {{ $activite->devise ?? 'FCFA' }}</span>
                                    </span>
                                    @endif
                                    <span class="text-gray-500">
                                        Tâches: <span class="font-medium">{{ $activite->taches->count() }}</span>
                                    </span>
                                </div>
                            </div>
                            <div class="ml-4">
                                <a href="{{ route('activites.show', $activite) }}" 
                                   class="text-blue-600 hover:text-blue-900 text-sm font-medium">
                                    Voir →
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-gray-500 text-center py-8">Aucune activité définie.</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>




