<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Tableau de Bord Opérationnel') }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('dashboard') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Tableau de bord général
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Statistiques principales -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-blue-500 rounded-md p-3">
                                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Tâches Assignées</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ $stats['taches_assignees'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-green-500 rounded-md p-3">
                                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Tâches Achevées</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ $stats['taches_achevees'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-red-500 rounded-md p-3">
                                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Tâches en Retard</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ $stats['taches_en_retard'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-purple-500 rounded-md p-3">
                                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Avancement Moyen</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ number_format($stats['avancement_moyen'], 1) }}%</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tâches assignées -->
            @if($tachesAssignees->count() > 0)
            <div class="bg-white shadow-sm rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold mb-4">Mes Tâches</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Code</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Intitulé</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Activité</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date Fin Prévue</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Avancement</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($tachesAssignees as $tache)
                            <tr class="{{ $tache->statut === 'en_retard' ? 'bg-red-50' : '' }}">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $tache->code }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ Str::limit($tache->intitule, 50) }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <a href="{{ route('activites.show', $tache->activite) }}" class="text-blue-600 hover:text-blue-900">
                                        {{ $tache->activite->code }}
                                    </a>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    @if($tache->date_fin_prevu)
                                        {{ $tache->date_fin_prevu->format('d/m/Y') }}
                                    @else
                                        <span class="text-gray-400">N/A</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <div class="flex items-center">
                                        <div class="w-24 bg-gray-200 rounded-full h-2 mr-2">
                                            <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $tache->avancement ?? 0 }}%"></div>
                                        </div>
                                        <span class="text-gray-700">{{ number_format($tache->avancement ?? 0, 1) }}%</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                        @if($tache->statut === 'achevee') bg-green-100 text-green-800
                                        @elseif($tache->statut === 'en_retard') bg-red-100 text-red-800
                                        @elseif($tache->statut === 'en_cours') bg-blue-100 text-blue-800
                                        @else bg-yellow-100 text-yellow-800
                                        @endif">
                                        {{ ucfirst(str_replace('_', ' ', $tache->statut)) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="{{ route('taches.show', $tache) }}" class="text-blue-600 hover:text-blue-900">Voir</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

            <!-- Preuves à compléter -->
            @if($preuvesACompleter->count() > 0)
            <div class="bg-white shadow-sm rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold mb-4 text-yellow-600">⚠️ Preuves à Compléter</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Intitulé</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Rattachement</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($preuvesACompleter as $preuve)
                            <tr class="bg-yellow-50">
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ Str::limit($preuve->intitule, 50) }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    @if($preuve->rattachable)
                                        {{ class_basename($preuve->rattachable) }}
                                    @else
                                        <span class="text-gray-400">Non rattaché</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                        {{ ucfirst($preuve->statut) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="{{ route('preuves.show', $preuve) }}" class="text-blue-600 hover:text-blue-900">Voir</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

            <!-- Alertes assignées -->
            @if($alertesAssignees->count() > 0)
            <div class="bg-white shadow-sm rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Mes Alertes</h3>
                <div class="space-y-4">
                    @foreach($alertesAssignees as $alerte)
                    <div class="border-l-4 {{ $alerte->niveau_criticite === 'critique' ? 'border-red-500 bg-red-50' : ($alerte->niveau_criticite === 'eleve' ? 'border-orange-500 bg-orange-50' : 'border-yellow-500 bg-yellow-50') }} p-4 rounded">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <h4 class="font-semibold {{ $alerte->niveau_criticite === 'critique' ? 'text-red-900' : ($alerte->niveau_criticite === 'eleve' ? 'text-orange-900' : 'text-yellow-900') }}">
                                    {{ $alerte->titre }}
                                </h4>
                                <p class="text-sm {{ $alerte->niveau_criticite === 'critique' ? 'text-red-700' : ($alerte->niveau_criticite === 'eleve' ? 'text-orange-700' : 'text-yellow-700') }} mt-1">
                                    {{ Str::limit($alerte->description, 100) }}
                                </p>
                                <div class="flex items-center space-x-4 mt-2 text-xs {{ $alerte->niveau_criticite === 'critique' ? 'text-red-600' : ($alerte->niveau_criticite === 'eleve' ? 'text-orange-600' : 'text-yellow-600') }}">
                                    <span>{{ ucfirst($alerte->type) }}</span>
                                    <span>•</span>
                                    <span>{{ ucfirst($alerte->statut) }}</span>
                                    <span>•</span>
                                    <span>{{ $alerte->date_detection->format('d/m/Y H:i') }}</span>
                                </div>
                            </div>
                            <a href="{{ route('alertes.show', $alerte) }}" class="ml-4 bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Voir
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>

