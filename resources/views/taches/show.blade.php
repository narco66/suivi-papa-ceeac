<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ $tache->code }} - {{ $tache->intitule }}
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Activité: {{ $tache->activite->code ?? 'N/A' }}
                    @if($tache->tacheParent)
                        | Sous-tâche de: {{ $tache->tacheParent->code }}
                    @endif
                </p>
            </div>
            <div class="flex space-x-2">
                @can('taches.edit')
                <a href="{{ route('taches.edit', $tache) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                    Modifier
                </a>
                @endcan
                <a href="{{ route('taches.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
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
                        <p class="font-medium">{{ $tache->code }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Statut</p>
                        <p class="font-medium">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                @if($tache->statut === 'achevee') bg-green-100 text-green-800
                                @elseif($tache->statut === 'en_cours') bg-blue-100 text-blue-800
                                @elseif($tache->statut === 'suspendue') bg-orange-100 text-orange-800
                                @else bg-yellow-100 text-yellow-800
                                @endif">
                                {{ ucfirst(str_replace('_', ' ', $tache->statut)) }}
                            </span>
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Activité</p>
                        <p class="font-medium">
                            <a href="{{ route('activites.show', $tache->activite) }}" class="text-blue-600 hover:text-blue-900">
                                {{ $tache->activite->code }} - {{ $tache->activite->intitule }}
                            </a>
                        </p>
                    </div>
                    @if($tache->tacheParent)
                    <div>
                        <p class="text-sm text-gray-500">Tâche Parent</p>
                        <p class="font-medium">
                            <a href="{{ route('taches.show', $tache->tacheParent) }}" class="text-blue-600 hover:text-blue-900">
                                {{ $tache->tacheParent->code }} - {{ $tache->tacheParent->intitule }}
                            </a>
                        </p>
                    </div>
                    @endif
                    @if($tache->responsable)
                    <div>
                        <p class="text-sm text-gray-500">Responsable</p>
                        <p class="font-medium">{{ $tache->responsable->name }}</p>
                    </div>
                    @endif
                    @if($tache->priorite)
                    <div>
                        <p class="text-sm text-gray-500">Priorité</p>
                        <p class="font-medium">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                @if($tache->priorite === 'elevee') bg-red-100 text-red-800
                                @elseif($tache->priorite === 'moyenne') bg-yellow-100 text-yellow-800
                                @else bg-green-100 text-green-800
                                @endif">
                                {{ ucfirst($tache->priorite) }}
                            </span>
                        </p>
                    </div>
                    @endif
                    <div>
                        <p class="text-sm text-gray-500">Avancement</p>
                        <div class="flex items-center">
                            <div class="w-32 bg-gray-200 rounded-full h-3 mr-2">
                                <div class="bg-blue-600 h-3 rounded-full transition-all" style="width: {{ $tache->avancement ?? 0 }}%"></div>
                            </div>
                            <span class="font-bold text-lg text-gray-900">{{ number_format($tache->avancement ?? 0, 1) }}%</span>
                        </div>
                    </div>
                    @if($tache->date_debut_prevu)
                    <div>
                        <p class="text-sm text-gray-500">Date de début prévue</p>
                        <p class="font-medium">{{ $tache->date_debut_prevu->format('d/m/Y') }}</p>
                    </div>
                    @endif
                    @if($tache->date_fin_prevu)
                    <div>
                        <p class="text-sm text-gray-500">Date de fin prévue</p>
                        <p class="font-medium">{{ $tache->date_fin_prevu->format('d/m/Y') }}</p>
                    </div>
                    @endif
                    @if($tache->duree_estimee_jours)
                    <div>
                        <p class="text-sm text-gray-500">Durée estimée</p>
                        <p class="font-medium">{{ $tache->duree_estimee_jours }} jours</p>
                    </div>
                    @endif
                </div>
                @if($tache->description)
                <div class="mt-4">
                    <p class="text-sm text-gray-500">Description</p>
                    <p class="text-gray-900">{{ $tache->description }}</p>
                </div>
                @endif
                @if($tache->commentaire)
                <div class="mt-4">
                    <p class="text-sm text-gray-500">Commentaire</p>
                    <p class="text-gray-700 bg-gray-50 p-3 rounded">{{ $tache->commentaire }}</p>
                </div>
                @endif
            </div>

            <!-- Mise à jour de l'avancement -->
            @can('taches.update-avancement')
            <div id="avancement" class="bg-white shadow-sm rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold mb-4">Mise à jour de l'avancement</h3>
                <form method="POST" action="{{ route('taches.update-avancement', $tache) }}">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="avancement" class="block text-sm font-medium text-gray-700 mb-1">
                                Avancement (%) <span class="text-red-500">*</span>
                            </label>
                            <input type="number" name="avancement" id="avancement" 
                                   value="{{ old('avancement', $tache->avancement) }}"
                                   min="0" max="100" step="0.1" required
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <div class="mt-2">
                                <input type="range" name="avancement_slider" id="avancement_slider" 
                                       value="{{ old('avancement', $tache->avancement) }}"
                                       min="0" max="100" step="0.1"
                                       oninput="document.getElementById('avancement').value = this.value"
                                       class="w-full">
                            </div>
                        </div>
                        <div>
                            <label for="commentaire" class="block text-sm font-medium text-gray-700 mb-1">
                                Commentaire
                            </label>
                            <textarea name="commentaire" id="commentaire" rows="3"
                                      placeholder="Commentaire sur l'avancement..."
                                      class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('commentaire', $tache->commentaire) }}</textarea>
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="bg-purple-500 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded">
                            Mettre à jour l'avancement
                        </button>
                        <p class="text-sm text-gray-500 mt-2">
                            La mise à jour de l'avancement consolidera automatiquement l'activité parente.
                        </p>
                    </div>
                </form>
            </div>
            @endcan

            <!-- Sous-tâches -->
            @if($tache->sousTaches->count() > 0)
            <div class="bg-white shadow-sm rounded-lg p-6 mb-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold">Sous-tâches</h3>
                    @can('taches.create')
                    <a href="{{ route('taches.create', ['activite_id' => $tache->activite_id, 'tache_parent_id' => $tache->id]) }}" 
                       class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm">
                        + Ajouter une Sous-tâche
                    </a>
                    @endcan
                </div>
                <div class="space-y-3">
                    @foreach($tache->sousTaches as $sousTache)
                    <div class="border-l-4 border-blue-500 bg-blue-50 p-4 rounded">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <div class="flex items-center space-x-2 mb-2">
                                    <span class="font-semibold text-gray-900">{{ $sousTache->code }}</span>
                                    <span class="text-sm text-gray-500">-</span>
                                    <span class="text-gray-700">{{ $sousTache->intitule }}</span>
                                </div>
                                <div class="flex items-center space-x-4 text-sm">
                                    <span class="text-gray-500">
                                        Avancement: <span class="font-medium">{{ number_format($sousTache->avancement ?? 0, 1) }}%</span>
                                    </span>
                                    <span class="text-gray-500">
                                        Statut: <span class="font-medium">{{ ucfirst(str_replace('_', ' ', $sousTache->statut)) }}</span>
                                    </span>
                                </div>
                            </div>
                            <div class="ml-4">
                                <a href="{{ route('taches.show', $sousTache) }}" 
                                   class="text-blue-600 hover:text-blue-900 text-sm font-medium">
                                    Voir →
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @else
            @can('taches.create')
            <div class="bg-white shadow-sm rounded-lg p-6 mb-6">
                <div class="text-center">
                    <p class="text-gray-500 mb-4">Aucune sous-tâche définie.</p>
                    <a href="{{ route('taches.create', ['activite_id' => $tache->activite_id, 'tache_parent_id' => $tache->id]) }}" 
                       class="inline-block bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        + Ajouter une Sous-tâche
                    </a>
                </div>
            </div>
            @endcan
            @endif
        </div>
    </div>
</x-app-layout>

