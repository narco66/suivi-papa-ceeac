<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ $alerte->code }} - {{ $alerte->titre }}
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    @if($alerte->rattachable)
                        Rattaché à: {{ class_basename($alerte->rattachable) }} - {{ $alerte->rattachable->code ?? $alerte->rattachable->intitule }}
                    @else
                        Alerte autonome
                    @endif
                </p>
            </div>
            <div class="flex space-x-2">
                @can('alertes.edit')
                <a href="{{ route('alertes.edit', $alerte) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                    Modifier
                </a>
                @endcan
                <a href="{{ route('alertes.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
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
                        <p class="font-medium">{{ $alerte->code }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Statut</p>
                        <p class="font-medium">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                @if($alerte->statut === 'cloturee') bg-gray-100 text-gray-800
                                @elseif($alerte->statut === 'traitee') bg-green-100 text-green-800
                                @elseif($alerte->statut === 'escaladee') bg-red-100 text-red-800
                                @elseif($alerte->statut === 'notifiee') bg-blue-100 text-blue-800
                                @else bg-yellow-100 text-yellow-800
                                @endif">
                                {{ ucfirst($alerte->statut) }}
                            </span>
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Type</p>
                        <p class="font-medium">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">
                                {{ ucfirst(str_replace('_', ' ', $alerte->type)) }}
                            </span>
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Niveau de criticité</p>
                        <p class="font-medium">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                @if($alerte->niveau_criticite === 'critique') bg-red-100 text-red-800
                                @elseif($alerte->niveau_criticite === 'eleve') bg-orange-100 text-orange-800
                                @elseif($alerte->niveau_criticite === 'moyen') bg-yellow-100 text-yellow-800
                                @else bg-green-100 text-green-800
                                @endif">
                                {{ ucfirst($alerte->niveau_criticite) }}
                            </span>
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Détection</p>
                        <p class="font-medium">
                            @if($alerte->detection_automatique)
                            <span class="text-green-600">🤖 Automatique</span>
                            @else
                            <span class="text-blue-600">👤 Manuelle</span>
                            @endif
                        </p>
                    </div>
                    @if($alerte->niveau_escalade > 0)
                    <div>
                        <p class="text-sm text-gray-500">Niveau d'escalade</p>
                        <p class="font-medium text-red-600">Niveau {{ $alerte->niveau_escalade }}</p>
                    </div>
                    @endif
                    @if($alerte->rattachable)
                    <div>
                        <p class="text-sm text-gray-500">Rattachement</p>
                        <p class="font-medium">
                            @php
                                $routeName = match(class_basename($alerte->rattachable)) {
                                    'ObjectifGlobal' => 'objectifs-globaux.show',
                                    'AxeStrategique' => 'axes-strategiques.show',
                                    'ActionPrioritaire' => 'actions-prioritaires.show',
                                    'Activite' => 'activites.show',
                                    'Tache' => 'taches.show',
                                    'Kpi' => 'kpis.show',
                                    default => null,
                                };
                            @endphp
                            @if($routeName)
                                <a href="{{ route($routeName, $alerte->rattachable) }}" class="text-blue-600 hover:text-blue-900">
                                    {{ class_basename($alerte->rattachable) }}: {{ $alerte->rattachable->code ?? $alerte->rattachable->intitule }}
                                </a>
                            @else
                                {{ class_basename($alerte->rattachable) }}: {{ $alerte->rattachable->code ?? $alerte->rattachable->intitule }}
                            @endif
                        </p>
                    </div>
                    @endif
                    @if($alerte->auteur)
                    <div>
                        <p class="text-sm text-gray-500">Auteur</p>
                        <p class="font-medium">{{ $alerte->auteur->name }}</p>
                    </div>
                    @endif
                    @if($alerte->responsableTraitement)
                    <div>
                        <p class="text-sm text-gray-500">Responsable du traitement</p>
                        <p class="font-medium">{{ $alerte->responsableTraitement->name }}</p>
                    </div>
                    @endif
                    <div>
                        <p class="text-sm text-gray-500">Date de détection</p>
                        <p class="font-medium">{{ $alerte->date_detection->format('d/m/Y H:i') }}</p>
                    </div>
                    @if($alerte->date_notification)
                    <div>
                        <p class="text-sm text-gray-500">Date de notification</p>
                        <p class="font-medium">{{ $alerte->date_notification->format('d/m/Y H:i') }}</p>
                    </div>
                    @endif
                    @if($alerte->date_traitement)
                    <div>
                        <p class="text-sm text-gray-500">Date de traitement</p>
                        <p class="font-medium">{{ $alerte->date_traitement->format('d/m/Y H:i') }}</p>
                    </div>
                    @endif
                    @if($alerte->date_cloture)
                    <div>
                        <p class="text-sm text-gray-500">Date de clôture</p>
                        <p class="font-medium">{{ $alerte->date_cloture->format('d/m/Y H:i') }}</p>
                    </div>
                    @endif
                </div>
                <div class="mt-4">
                    <p class="text-sm text-gray-500 mb-1">Description</p>
                    <p class="text-gray-900">{{ $alerte->description }}</p>
                </div>
            </div>

            <!-- Action corrective -->
            @if($alerte->action_corrective)
            <div class="bg-white shadow-sm rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold mb-4">Action corrective</h3>
                <div class="p-4 bg-gray-50 rounded-lg">
                    <p class="text-gray-900">{{ $alerte->action_corrective }}</p>
                </div>
            </div>
            @endif

            <!-- Commentaire -->
            @if($alerte->commentaire)
            <div class="bg-white shadow-sm rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold mb-4">Commentaire</h3>
                <div class="p-4 bg-gray-50 rounded-lg">
                    <p class="text-gray-900">{{ $alerte->commentaire }}</p>
                </div>
            </div>
            @endif

            <!-- Actions -->
            @can('alertes.traiter')
            @if($alerte->statut !== 'cloturee')
            <div class="bg-white shadow-sm rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Actions</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Traiter -->
                    @if($alerte->statut !== 'traitee')
                    <form method="POST" action="{{ route('alertes.traiter', $alerte) }}" class="space-y-2">
                        @csrf
                        <label for="action_corrective" class="block text-sm font-medium text-gray-700 mb-1">
                            Action corrective <span class="text-red-500">*</span>
                        </label>
                        <textarea name="action_corrective" id="action_corrective" rows="3" required
                                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500"></textarea>
                        <label for="commentaire_traiter" class="block text-sm font-medium text-gray-700 mb-1">
                            Commentaire
                        </label>
                        <textarea name="commentaire" id="commentaire_traiter" rows="2"
                                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500"></textarea>
                        <button type="submit" class="w-full bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                            ✓ Traiter
                        </button>
                    </form>
                    @endif

                    <!-- Escalader -->
                    @if($alerte->statut !== 'escaladee')
                    <form method="POST" action="{{ route('alertes.escalader', $alerte) }}" class="space-y-2">
                        @csrf
                        <label for="commentaire_escalader" class="block text-sm font-medium text-gray-700 mb-1">
                            Commentaire <span class="text-red-500">*</span>
                        </label>
                        <textarea name="commentaire" id="commentaire_escalader" rows="3" required
                                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500"></textarea>
                        <label for="responsable_escalade" class="block text-sm font-medium text-gray-700 mb-1">
                            Nouveau responsable (optionnel)
                        </label>
                        <select name="responsable_traitement_id" id="responsable_escalade"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500">
                            <option value="">Conserver le responsable actuel</option>
                            @foreach(\App\Models\User::whereHas('roles', function ($q) {
                                $q->whereIn('name', ['Directeur', 'Commissaire', 'Secrétaire Général', 'Président', 'Vice-Président']);
                            })->get() as $responsable)
                            <option value="{{ $responsable->id }}">{{ $responsable->name }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="w-full bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                            ⚠ Escalader
                        </button>
                    </form>
                    @endif

                    <!-- Clôturer -->
                    @if($alerte->statut === 'traitee')
                    <form method="POST" action="{{ route('alertes.cloturer', $alerte) }}" class="space-y-2">
                        @csrf
                        <label for="commentaire_cloturer" class="block text-sm font-medium text-gray-700 mb-1">
                            Commentaire de clôture
                        </label>
                        <textarea name="commentaire" id="commentaire_cloturer" rows="3"
                                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500"></textarea>
                        <button type="submit" class="w-full bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            📋 Clôturer
                        </button>
                    </form>
                    @endif
                </div>
            </div>
            @endif
            @endcan
        </div>
    </div>
</x-app-layout>


