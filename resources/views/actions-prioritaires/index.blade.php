<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Actions Prioritaires') }}
            </h2>
            @can('actions-prioritaires.create')
            <a href="{{ route('actions-prioritaires.create', request()->only('axe_strategique_id')) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                + Nouvelle Action
            </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Filtres -->
            <div class="bg-white shadow-sm rounded-lg p-4 mb-6">
                <form method="GET" action="{{ route('actions-prioritaires.index') }}" class="flex flex-wrap gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Axe Stratégique</label>
                        <select name="axe_strategique_id" class="rounded-md border-gray-300 shadow-sm">
                            <option value="">Tous les axes</option>
                            @foreach(\App\Models\AxeStrategique::with('objectifGlobal')->get() as $axe)
                            <option value="{{ $axe->id }}" {{ request('axe_strategique_id') == $axe->id ? 'selected' : '' }}>
                                {{ $axe->code }} - {{ $axe->intitule }} ({{ $axe->objectifGlobal->code }})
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
                            <option value="validee" {{ request('statut') === 'validee' ? 'selected' : '' }}>Validée</option>
                            <option value="en_cours" {{ request('statut') === 'en_cours' ? 'selected' : '' }}>En cours</option>
                            <option value="achevee" {{ request('statut') === 'achevee' ? 'selected' : '' }}>Achevée</option>
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Filtrer
                        </button>
                        <a href="{{ route('actions-prioritaires.index') }}" class="ml-2 bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                            Réinitialiser
                        </a>
                    </div>
                </form>
            </div>

            <!-- Liste -->
            <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                @if($actions->count() > 0)
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Code</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Intitulé</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Axe Stratégique</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Priorité</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Avancement</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($actions as $action)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $action->code }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ Str::limit($action->intitule, 50) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <a href="{{ route('axes-strategiques.show', $action->axeStrategique) }}" class="text-blue-600 hover:text-blue-900">
                                    {{ $action->axeStrategique->code }}
                                </a>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                @if($action->priorite)
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    @if($action->priorite === 'elevee') bg-red-100 text-red-800
                                    @elseif($action->priorite === 'moyenne') bg-yellow-100 text-yellow-800
                                    @else bg-green-100 text-green-800
                                    @endif">
                                    {{ ucfirst($action->priorite) }}
                                </span>
                                @else
                                <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <div class="flex items-center">
                                    <div class="w-16 bg-gray-200 rounded-full h-2 mr-2">
                                        <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $action->avancement_physique ?? 0 }}%"></div>
                                    </div>
                                    <span class="text-gray-700">{{ number_format($action->avancement_physique ?? 0, 1) }}%</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    @if($action->statut === 'achevee') bg-green-100 text-green-800
                                    @elseif($action->statut === 'en_cours') bg-blue-100 text-blue-800
                                    @elseif($action->statut === 'validee') bg-purple-100 text-purple-800
                                    @else bg-yellow-100 text-yellow-800
                                    @endif">
                                    {{ ucfirst(str_replace('_', ' ', $action->statut)) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                <a href="{{ route('actions-prioritaires.show', $action) }}" class="text-blue-600 hover:text-blue-900">Voir</a>
                                @can('actions-prioritaires.edit')
                                <a href="{{ route('actions-prioritaires.edit', $action) }}" class="text-green-600 hover:text-green-900">Modifier</a>
                                @endcan
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                    {{ $actions->links() }}
                </div>
                @else
                <div class="p-6 text-center text-gray-500">
                    <p>Aucune action prioritaire trouvée.</p>
                    @can('actions-prioritaires.create')
                    <a href="{{ route('actions-prioritaires.create') }}" class="mt-4 inline-block text-blue-600 hover:text-blue-900">
                        Créer la première action prioritaire
                    </a>
                    @endcan
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>




