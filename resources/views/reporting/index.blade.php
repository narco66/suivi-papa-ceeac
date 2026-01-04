<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col space-y-1">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Reporting institutionnel normé') }}
            </h2>
            <p class="text-sm text-gray-500">
                Conformité aux sections 17 et 19 du cahier des charges : production automatisée, traçabilité, preuves et annexes GED.
            </p>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white shadow-sm rounded-lg p-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Statistiques clés</p>
                        <h3 class="text-lg font-semibold text-gray-900">Panorama global du PAPA</h3>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    @foreach($stats as $stat)
                        <div class="rounded-lg border border-gray-100 bg-gray-50 p-4">
                            <p class="text-3xl font-bold text-ceeac-600">{{ number_format($stat['value']) }}</p>
                            <p class="text-sm text-gray-500">{{ $stat['label'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="bg-white shadow-sm rounded-lg p-6 space-y-6">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Modèles de rapports</p>
                    <h3 class="text-lg font-semibold text-gray-900">Normes institutionnelles</h3>
                </div>
                <div class="grid gap-4 md:grid-cols-2">
                    @foreach($templates as $template)
                        <div class="border border-gray-200 rounded-lg p-4">
                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">{{ $template['level'] }}</p>
                            <h4 class="mt-1 text-lg font-semibold text-gray-800">{{ $template['title'] }}</h4>
                            <p class="mt-2 text-sm text-gray-600">{{ $template['details'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="bg-white shadow-sm rounded-lg p-6">
                <div class="text-sm text-gray-700 space-y-2">
                    <p><span class="font-semibold text-gray-900">Automatisation des exports :</span> Les rapports sont horodatés, signés et archivés dans la GED avec liens vers les preuves validées.</p>
                    <p><span class="font-semibold text-gray-900">Formats disponibles :</span> PDF institutionnel, Excel d’analyse, Word pour comités, exportable depuis la page {{ __('Reporting institutionnel') }}.</p>
                    <p><span class="font-semibold text-gray-900">Sécurité :</span> accès selon rôle/périmètre, confidentialité des annexes et traçabilité complète (journal + notification).</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
