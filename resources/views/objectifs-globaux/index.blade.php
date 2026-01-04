<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Objectifs Globaux') }}
            </h2>
            @can('objectifs-globaux.create')
            <a href="{{ route('objectifs-globaux.create', request()->only('papa_id')) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                + Nouvel Objectif
            </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Filtres -->
            <div class="bg-white shadow-sm rounded-lg p-4 mb-6">
                <form method="GET" action="{{ route('objectifs-globaux.index') }}" class="flex flex-wrap gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">PAPA</label>
                        <select name="papa_id" class="rounded-md border-gray-300 shadow-sm">
                            <option value="">Tous les PAPA</option>
                            @foreach(\App\Models\Papa::all() as $papa)
                            <option value="{{ $papa->id }}" {{ request('papa_id') == $papa->id ? 'selected' : '' }}>
                                {{ $papa->annee }} - {{ $papa->intitule }}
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
                        <a href="{{ route('objectifs-globaux.index') }}" class="ml-2 bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                            Réinitialiser
                        </a>
                    </div>
                </form>
            </div>

            <!-- Liste -->
            <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                @if($objectifs->count() > 0)
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Code</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Intitulé</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">PAPA</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Avancement</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($objectifs as $objectif)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $objectif->code }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ Str::limit($objectif->intitule, 60) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $objectif->papa->annee ?? 'N/A' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <div class="flex items-center">
                                    <div class="w-16 bg-gray-200 rounded-full h-2 mr-2">
                                        <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $objectif->avancement_physique ?? 0 }}%"></div>
                                    </div>
                                    <span class="text-gray-700">{{ number_format($objectif->avancement_physique ?? 0, 1) }}%</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    @if($objectif->statut === 'valide') bg-green-100 text-green-800
                                    @else bg-yellow-100 text-yellow-800
                                    @endif">
                                    {{ ucfirst($objectif->statut) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                <a href="{{ route('objectifs-globaux.show', $objectif) }}" class="text-blue-600 hover:text-blue-900">Voir</a>
                                @can('objectifs-globaux.edit')
                                <a href="{{ route('objectifs-globaux.edit', $objectif) }}" class="text-green-600 hover:text-green-900">Modifier</a>
                                @endcan
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                    {{ $objectifs->links() }}
                </div>
                @else
                <div class="p-6 text-center text-gray-500">
                    <p>Aucun objectif global trouvé.</p>
                    @can('objectifs-globaux.create')
                    <a href="{{ route('objectifs-globaux.create') }}" class="mt-4 inline-block text-blue-600 hover:text-blue-900">
                        Créer le premier objectif global
                    </a>
                    @endcan
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>




