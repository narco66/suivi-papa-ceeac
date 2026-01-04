<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ $axeStrategique->code }} - {{ $axeStrategique->intitule }}
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Objectif Global: {{ $axeStrategique->objectifGlobal->code ?? 'N/A' }}
                </p>
            </div>
            <div class="flex space-x-2">
                @can('axes-strategiques.edit')
                <a href="{{ route('axes-strategiques.edit', $axeStrategique) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                    Modifier
                </a>
                @endcan
                <a href="{{ route('axes-strategiques.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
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
                        <p class="font-medium">{{ $axeStrategique->code }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Statut</p>
                        <p class="font-medium">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                @if($axeStrategique->statut === 'valide') bg-green-100 text-green-800
                                @else bg-yellow-100 text-yellow-800
                                @endif">
                                {{ ucfirst($axeStrategique->statut) }}
                            </span>
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Objectif Global</p>
                        <p class="font-medium">
                            <a href="{{ route('objectifs-globaux.show', $axeStrategique->objectifGlobal) }}" class="text-blue-600 hover:text-blue-900">
                                {{ $axeStrategique->objectifGlobal->code }} - {{ $axeStrategique->objectifGlobal->intitule }}
                            </a>
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Structure</p>
                        <p class="font-medium">{{ $axeStrategique->structure->nom ?? 'N/A' }}</p>
                    </div>
                    @if($axeStrategique->responsable)
                    <div>
                        <p class="text-sm text-gray-500">Responsable</p>
                        <p class="font-medium">{{ $axeStrategique->responsable->name }}</p>
                    </div>
                    @endif
                    @if($axeStrategique->priorite)
                    <div>
                        <p class="text-sm text-gray-500">Priorité</p>
                        <p class="font-medium">{{ ucfirst($axeStrategique->priorite) }}</p>
                    </div>
                    @endif
                    <div>
                        <p class="text-sm text-gray-500">Avancement physique</p>
                        <div class="flex items-center">
                            <div class="w-32 bg-gray-200 rounded-full h-2 mr-2">
                                <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $axeStrategique->avancement_physique ?? 0 }}%"></div>
                            </div>
                            <span class="font-medium">{{ number_format($axeStrategique->avancement_physique ?? 0, 1) }}%</span>
                        </div>
                    </div>
                    @if($axeStrategique->date_debut)
                    <div>
                        <p class="text-sm text-gray-500">Date de début</p>
                        <p class="font-medium">{{ $axeStrategique->date_debut->format('d/m/Y') }}</p>
                    </div>
                    @endif
                    @if($axeStrategique->date_fin)
                    <div>
                        <p class="text-sm text-gray-500">Date de fin</p>
                        <p class="font-medium">{{ $axeStrategique->date_fin->format('d/m/Y') }}</p>
                    </div>
                    @endif
                </div>
                @if($axeStrategique->description)
                <div class="mt-4">
                    <p class="text-sm text-gray-500">Description</p>
                    <p class="text-gray-900">{{ $axeStrategique->description }}</p>
                </div>
                @endif
            </div>

            <!-- Actions Prioritaires -->
            <div class="bg-white shadow-sm rounded-lg p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold">Actions Prioritaires</h3>
                    @can('actions-prioritaires.create')
                    <a href="{{ route('actions-prioritaires.create', ['axe_strategique_id' => $axeStrategique->id]) }}" 
                       class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm">
                        + Ajouter une Action
                    </a>
                    @endcan
                </div>

                @if($axeStrategique->actionsPrioritaires->count() > 0)
                <div class="space-y-4">
                    @foreach($axeStrategique->actionsPrioritaires as $action)
                    <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <div class="flex items-center space-x-2 mb-2">
                                    <span class="font-semibold text-gray-900">{{ $action->code }}</span>
                                    <span class="text-sm text-gray-500">-</span>
                                    <span class="text-gray-700">{{ $action->intitule }}</span>
                                </div>
                                @if($action->description)
                                <p class="text-sm text-gray-600 mb-2">{{ Str::limit($action->description, 150) }}</p>
                                @endif
                                <div class="flex items-center space-x-4 text-sm">
                                    <span class="text-gray-500">
                                        Avancement: <span class="font-medium">{{ number_format($action->avancement_physique ?? 0, 1) }}%</span>
                                    </span>
                                    <span class="text-gray-500">
                                        Activités: <span class="font-medium">{{ $action->activites->count() }}</span>
                                    </span>
                                </div>
                            </div>
                            <div class="ml-4">
                                <a href="{{ route('actions-prioritaires.show', $action) }}" 
                                   class="text-blue-600 hover:text-blue-900 text-sm font-medium">
                                    Voir →
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-gray-500 text-center py-8">Aucune action prioritaire définie.</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>




