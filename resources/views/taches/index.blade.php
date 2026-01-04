<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Tâches') }}
            </h2>
            @can('taches.create')
            <a href="{{ route('taches.create', request()->only('activite_id')) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                + Nouvelle Tâche
            </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Filtres -->
            <div class="bg-white shadow-sm rounded-lg p-4 mb-6">
                <form method="GET" action="{{ route('taches.index') }}" class="flex flex-wrap gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Activité</label>
                        <select name="activite_id" class="rounded-md border-gray-300 shadow-sm">
                            <option value="">Toutes les activités</option>
                            @foreach(\App\Models\Activite::with('actionPrioritaire')->get() as $activite)
                            <option value="{{ $activite->id }}" {{ request('activite_id') == $activite->id ? 'selected' : '' }}>
                                {{ $activite->code }} - {{ $activite->intitule }}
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
                            <option value="achevee" {{ request('statut') === 'achevee' ? 'selected' : '' }}>Achevée</option>
                            <option value="suspendue" {{ request('statut') === 'suspendue' ? 'selected' : '' }}>Suspendue</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Responsable</label>
                        <select name="responsable_id" class="rounded-md border-gray-300 shadow-sm">
                            <option value="">Tous les responsables</option>
                            @foreach(\App\Models\User::all() as $user)
                            <option value="{{ $user->id }}" {{ request('responsable_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Filtrer
                        </button>
                        <a href="{{ route('taches.index') }}" class="ml-2 bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                            Réinitialiser
                        </a>
                    </div>
                </form>
            </div>

            <!-- Liste -->
            <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                @if($taches->count() > 0)
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Code</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Intitulé</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Activité</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Responsable</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Avancement</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($taches as $tache)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $tache->code }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">
                                @if($tache->tacheParent)
                                    <span class="text-gray-400">↳</span>
                                @endif
                                {{ Str::limit($tache->intitule, 50) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <a href="{{ route('activites.show', $tache->activite) }}" class="text-blue-600 hover:text-blue-900">
                                    {{ $tache->activite->code }}
                                </a>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $tache->responsable->name ?? 'N/A' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <div class="flex items-center">
                                    <div class="w-20 bg-gray-200 rounded-full h-2 mr-2">
                                        <div class="bg-blue-600 h-2 rounded-full transition-all" style="width: {{ $tache->avancement ?? 0 }}%"></div>
                                    </div>
                                    <span class="text-gray-700 font-medium">{{ number_format($tache->avancement ?? 0, 1) }}%</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    @if($tache->statut === 'achevee') bg-green-100 text-green-800
                                    @elseif($tache->statut === 'en_cours') bg-blue-100 text-blue-800
                                    @elseif($tache->statut === 'suspendue') bg-orange-100 text-orange-800
                                    @else bg-yellow-100 text-yellow-800
                                    @endif">
                                    {{ ucfirst(str_replace('_', ' ', $tache->statut)) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                <a href="{{ route('taches.show', $tache) }}" class="text-blue-600 hover:text-blue-900">Voir</a>
                                @can('taches.update-avancement')
                                <a href="{{ route('taches.show', $tache) }}#avancement" class="text-purple-600 hover:text-purple-900">Avancement</a>
                                @endcan
                                @can('taches.edit')
                                <a href="{{ route('taches.edit', $tache) }}" class="text-green-600 hover:text-green-900">Modifier</a>
                                @endcan
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                    {{ $taches->links() }}
                </div>
                @else
                <div class="p-6 text-center text-gray-500">
                    <p>Aucune tâche trouvée.</p>
                    @can('taches.create')
                    <a href="{{ route('taches.create') }}" class="mt-4 inline-block text-blue-600 hover:text-blue-900">
                        Créer la première tâche
                    </a>
                    @endcan
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>




