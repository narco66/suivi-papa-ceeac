<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Plans d\'Action Prioritaires Annuels (PAPA)') }}
            </h2>
            @can('papas.create')
            <a href="{{ route('papas.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                + Nouveau PAPA
            </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Filtres -->
            <div class="bg-white shadow-sm rounded-lg p-4 mb-6">
                <form method="GET" action="{{ route('papas.index') }}" class="flex flex-wrap gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Année</label>
                        <input type="number" name="annee" value="{{ request('annee') }}" 
                               class="rounded-md border-gray-300 shadow-sm" 
                               placeholder="Ex: 2025">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
                        <select name="statut" class="rounded-md border-gray-300 shadow-sm">
                            <option value="">Tous</option>
                            <option value="en_preparation" {{ request('statut') === 'en_preparation' ? 'selected' : '' }}>En préparation</option>
                            <option value="soumis_validation" {{ request('statut') === 'soumis_validation' ? 'selected' : '' }}>Soumis à validation</option>
                            <option value="valide" {{ request('statut') === 'valide' ? 'selected' : '' }}>Validé</option>
                            <option value="verrouille" {{ request('statut') === 'verrouille' ? 'selected' : '' }}>Verrouillé</option>
                            <option value="archive" {{ request('statut') === 'archive' ? 'selected' : '' }}>Archivé</option>
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Filtrer
                        </button>
                        <a href="{{ route('papas.index') }}" class="ml-2 bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                            Réinitialiser
                        </a>
                    </div>
                </form>
            </div>

            <!-- Liste des PAPA -->
            <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                @if($papas->count() > 0)
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Année</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Intitulé</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Version</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Créateur</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($papas as $papa)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $papa->annee }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $papa->intitule }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $papa->version }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    @if($papa->statut === 'valide') bg-green-100 text-green-800
                                    @elseif($papa->statut === 'verrouille') bg-blue-100 text-blue-800
                                    @elseif($papa->statut === 'en_preparation') bg-yellow-100 text-yellow-800
                                    @elseif($papa->statut === 'soumis_validation') bg-orange-100 text-orange-800
                                    @else bg-gray-100 text-gray-800
                                    @endif">
                                    {{ ucfirst(str_replace('_', ' ', $papa->statut)) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $papa->createur->name ?? 'N/A' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                <a href="{{ route('papas.show', $papa) }}" class="text-blue-600 hover:text-blue-900">Voir</a>
                                @can('papas.edit')
                                @if($papa->canBeModified())
                                <a href="{{ route('papas.edit', $papa) }}" class="text-green-600 hover:text-green-900">Modifier</a>
                                @endif
                                @endcan
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <!-- Pagination -->
                <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                    {{ $papas->links() }}
                </div>
                @else
                <div class="p-6 text-center text-gray-500">
                    <p>Aucun PAPA trouvé.</p>
                    @can('papas.create')
                    <a href="{{ route('papas.create') }}" class="mt-4 inline-block text-blue-600 hover:text-blue-900">
                        Créer le premier PAPA
                    </a>
                    @endcan
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>




