<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Axes Stratégiques') }}
            </h2>
            @can('axes-strategiques.create')
            <a href="{{ route('axes-strategiques.create', request()->only('objectif_global_id')) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                + Nouvel Axe
            </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Filtres -->
            <div class="bg-white shadow-sm rounded-lg p-4 mb-6">
                <form method="GET" action="{{ route('axes-strategiques.index') }}" class="flex flex-wrap gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Objectif Global</label>
                        <select name="objectif_global_id" class="rounded-md border-gray-300 shadow-sm">
                            <option value="">Tous les objectifs</option>
                            @foreach(\App\Models\ObjectifGlobal::with('papa')->get() as $objectif)
                            <option value="{{ $objectif->id }}" {{ request('objectif_global_id') == $objectif->id ? 'selected' : '' }}>
                                {{ $objectif->code }} - {{ $objectif->intitule }} (PAPA {{ $objectif->papa->annee }})
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Structure</label>
                        <select name="structure_id" class="rounded-md border-gray-300 shadow-sm">
                            <option value="">Toutes les structures</option>
                            @foreach(\App\Models\Structure::all() as $structure)
                            <option value="{{ $structure->id }}" {{ request('structure_id') == $structure->id ? 'selected' : '' }}>
                                {{ $structure->nom }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
                        <select name="statut" class="rounded-md border-gray-300 shadow-sm">
                            <option value="">Tous</option>
                            <option value="brouillon" {{ request('statut') === 'brouillon' ? 'selected' : '' }}>Brouillon</option>
                            <option value="valide" {{ request('statut') === 'valide' ? 'selected' : '' }}>Validé</option>
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Filtrer
                        </button>
                        <a href="{{ route('axes-strategiques.index') }}" class="ml-2 bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                            Réinitialiser
                        </a>
                    </div>
                </form>
            </div>

            <!-- Liste -->
            <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                @if($axes->count() > 0)
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Code</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Intitulé</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Objectif Global</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Structure</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Avancement</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($axes as $axe)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $axe->code }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ Str::limit($axe->intitule, 50) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <a href="{{ route('objectifs-globaux.show', $axe->objectifGlobal) }}" class="text-blue-600 hover:text-blue-900">
                                    {{ $axe->objectifGlobal->code }}
                                </a>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $axe->structure->nom ?? 'N/A' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <div class="flex items-center">
                                    <div class="w-16 bg-gray-200 rounded-full h-2 mr-2">
                                        <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $axe->avancement_physique ?? 0 }}%"></div>
                                    </div>
                                    <span class="text-gray-700">{{ number_format($axe->avancement_physique ?? 0, 1) }}%</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    @if($axe->statut === 'valide') bg-green-100 text-green-800
                                    @else bg-yellow-100 text-yellow-800
                                    @endif">
                                    {{ ucfirst($axe->statut) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                <a href="{{ route('axes-strategiques.show', $axe) }}" class="text-blue-600 hover:text-blue-900">Voir</a>
                                @can('axes-strategiques.edit')
                                <a href="{{ route('axes-strategiques.edit', $axe) }}" class="text-green-600 hover:text-green-900">Modifier</a>
                                @endcan
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                    {{ $axes->links() }}
                </div>
                @else
                <div class="p-6 text-center text-gray-500">
                    <p>Aucun axe stratégique trouvé.</p>
                    @can('axes-strategiques.create')
                    <a href="{{ route('axes-strategiques.create') }}" class="mt-4 inline-block text-blue-600 hover:text-blue-900">
                        Créer le premier axe stratégique
                    </a>
                    @endcan
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>




