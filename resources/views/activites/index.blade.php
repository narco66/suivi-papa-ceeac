<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Activités') }}
            </h2>
            @can('activites.create')
            <a href="{{ route('activites.create', request()->only('action_prioritaire_id')) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                + Nouvelle Activité
            </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Filtres -->
            <div class="bg-white shadow-sm rounded-lg p-4 mb-6">
                <form method="GET" action="{{ route('activites.index') }}" class="flex flex-wrap gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Action Prioritaire</label>
                        <select name="action_prioritaire_id" class="rounded-md border-gray-300 shadow-sm">
                            <option value="">Toutes les actions</option>
                            @foreach(\App\Models\ActionPrioritaire::with('axeStrategique')->get() as $action)
                            <option value="{{ $action->id }}" {{ request('action_prioritaire_id') == $action->id ? 'selected' : '' }}>
                                {{ $action->code }} - {{ $action->intitule }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Direction</label>
                        <select name="direction_id" class="rounded-md border-gray-300 shadow-sm">
                            <option value="">Toutes les directions</option>
                            @foreach(\App\Models\Structure::where('type', 'direction')->get() as $structure)
                            <option value="{{ $structure->id }}" {{ request('direction_id') == $structure->id ? 'selected' : '' }}>
                                {{ $structure->nom }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
                        <select name="statut" class="rounded-md border-gray-300 shadow-sm">
                            <option value="">Tous</option>
                            <option value="non_demarree" {{ request('statut') === 'non_demarree' ? 'selected' : '' }}>Non démarrée</option>
                            <option value="en_cours" {{ request('statut') === 'en_cours' ? 'selected' : '' }}>En cours</option>
                            <option value="en_retard" {{ request('statut') === 'en_retard' ? 'selected' : '' }}>En retard</option>
                            <option value="achevee" {{ request('statut') === 'achevee' ? 'selected' : '' }}>Achevée</option>
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Filtrer
                        </button>
                        <a href="{{ route('activites.index') }}" class="ml-2 bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                            Réinitialiser
                        </a>
                    </div>
                </form>
            </div>

            <!-- Liste -->
            <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                @if($activites->count() > 0)
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Code</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Intitulé</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Action Prioritaire</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Direction</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Coût Estimé</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Avancement</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($activites as $activite)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $activite->code }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ Str::limit($activite->intitule, 50) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <a href="{{ route('actions-prioritaires.show', $activite->actionPrioritaire) }}" class="text-blue-600 hover:text-blue-900">
                                    {{ $activite->actionPrioritaire->code }}
                                </a>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $activite->direction->nom ?? 'N/A' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                @if($activite->cout_estime_total)
                                    {{ number_format($activite->cout_estime_total, 0, ',', ' ') }} {{ $activite->devise ?? 'FCFA' }}
                                @else
                                    <span class="text-gray-400">Non chiffré</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <div class="flex items-center">
                                    <div class="w-16 bg-gray-200 rounded-full h-2 mr-2">
                                        <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $activite->avancement_physique ?? 0 }}%"></div>
                                    </div>
                                    <span class="text-gray-700">{{ number_format($activite->avancement_physique ?? 0, 1) }}%</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    @if($activite->statut === 'achevee') bg-green-100 text-green-800
                                    @elseif($activite->statut === 'en_cours') bg-blue-100 text-blue-800
                                    @elseif($activite->statut === 'en_retard') bg-red-100 text-red-800
                                    @else bg-yellow-100 text-yellow-800
                                    @endif">
                                    {{ ucfirst(str_replace('_', ' ', $activite->statut)) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                <a href="{{ route('activites.show', $activite) }}" class="text-blue-600 hover:text-blue-900">Voir</a>
                                @can('activites.edit')
                                <a href="{{ route('activites.edit', $activite) }}" class="text-green-600 hover:text-green-900">Modifier</a>
                                @endcan
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                    {{ $activites->links() }}
                </div>
                @else
                <div class="p-6 text-center text-gray-500">
                    <p>Aucune activité trouvée.</p>
                    @can('activites.create')
                    <a href="{{ route('activites.create') }}" class="mt-4 inline-block text-blue-600 hover:text-blue-900">
                        Créer la première activité
                    </a>
                    @endcan
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>




