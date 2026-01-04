<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    PAPA {{ $papa->annee }} - {{ $papa->intitule }}
                </h2>
                <p class="text-sm text-gray-500 mt-1">Version {{ $papa->version }}</p>
            </div>
            <div class="flex space-x-2">
                @can('papas.edit')
                @if($papa->canBeModified())
                <a href="{{ route('papas.edit', $papa) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                    Modifier
                </a>
                @endif
                @endcan
                <a href="{{ route('papas.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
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
                        <p class="text-sm text-gray-500">Statut</p>
                        <p class="font-medium">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                @if($papa->statut === 'valide') bg-green-100 text-green-800
                                @elseif($papa->statut === 'verrouille') bg-blue-100 text-blue-800
                                @elseif($papa->statut === 'en_preparation') bg-yellow-100 text-yellow-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                                {{ ucfirst(str_replace('_', ' ', $papa->statut)) }}
                            </span>
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Créateur</p>
                        <p class="font-medium">{{ $papa->createur->name ?? 'N/A' }}</p>
                    </div>
                    @if($papa->date_validation)
                    <div>
                        <p class="text-sm text-gray-500">Date de validation</p>
                        <p class="font-medium">{{ $papa->date_validation->format('d/m/Y H:i') }}</p>
                    </div>
                    @endif
                    @if($papa->date_verrouillage)
                    <div>
                        <p class="text-sm text-gray-500">Date de verrouillage</p>
                        <p class="font-medium">{{ $papa->date_verrouillage->format('d/m/Y H:i') }}</p>
                    </div>
                    @endif
                </div>
                @if($papa->description)
                <div class="mt-4">
                    <p class="text-sm text-gray-500">Description</p>
                    <p class="text-gray-900">{{ $papa->description }}</p>
                </div>
                @endif
            </div>

            <!-- Actions -->
            <div class="bg-white shadow-sm rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold mb-4">Actions</h3>
                <div class="flex flex-wrap gap-2">
                    @can('papas.validate')
                    @if($papa->statut === 'soumis_validation')
                    <form method="POST" action="{{ route('papas.validate', $papa) }}" class="inline">
                        @csrf
                        <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                            Valider le PAPA
                        </button>
                    </form>
                    @endif
                    @endcan

                    @can('papas.lock')
                    @if($papa->statut === 'valide')
                    <form method="POST" action="{{ route('papas.lock', $papa) }}" class="inline">
                        @csrf
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Verrouiller le PAPA
                        </button>
                    </form>
                    @endif
                    @endcan

                    <form method="POST" action="{{ route('papas.consolidate', $papa) }}" class="inline">
                        @csrf
                        <button type="submit" class="bg-purple-500 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded">
                            Consolider
                        </button>
                    </form>
                </div>
            </div>

            <!-- Objectifs Globaux -->
            <div class="bg-white shadow-sm rounded-lg p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold">Objectifs Globaux</h3>
                    @can('objectifs-globaux.create')
                    <a href="{{ route('objectifs-globaux.create', ['papa_id' => $papa->id]) }}" 
                       class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm">
                        + Ajouter un Objectif
                    </a>
                    @endcan
                </div>

                @if($papa->objectifsGlobaux->count() > 0)
                <div class="space-y-4">
                    @foreach($papa->objectifsGlobaux as $objectif)
                    <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <div class="flex items-center space-x-2 mb-2">
                                    <span class="font-semibold text-gray-900">{{ $objectif->code }}</span>
                                    <span class="text-sm text-gray-500">-</span>
                                    <span class="text-gray-700">{{ $objectif->intitule }}</span>
                                </div>
                                @if($objectif->description)
                                <p class="text-sm text-gray-600 mb-2">{{ Str::limit($objectif->description, 150) }}</p>
                                @endif
                                <div class="flex items-center space-x-4 text-sm">
                                    <span class="text-gray-500">
                                        Avancement: <span class="font-medium">{{ number_format($objectif->avancement_physique, 1) }}%</span>
                                    </span>
                                    <span class="text-gray-500">
                                        Axes: <span class="font-medium">{{ $objectif->axesStrategiques->count() }}</span>
                                    </span>
                                </div>
                            </div>
                            <div class="ml-4">
                                <a href="{{ route('objectifs-globaux.show', $objectif) }}" 
                                   class="text-blue-600 hover:text-blue-900 text-sm font-medium">
                                    Voir →
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-gray-500 text-center py-8">Aucun objectif global défini.</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>




