<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Créer un nouveau PAPA') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">
                <form method="POST" action="{{ route('papas.store') }}">
                    @csrf

                    <div class="mb-4">
                        <label for="annee" class="block text-sm font-medium text-gray-700 mb-1">
                            Année <span class="text-red-500">*</span>
                        </label>
                        <input type="number" 
                               name="annee" 
                               id="annee" 
                               value="{{ old('annee', date('Y')) }}"
                               min="2020" 
                               max="2100"
                               required
                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('annee') border-red-500 @enderror">
                        @error('annee')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="version" class="block text-sm font-medium text-gray-700 mb-1">
                            Version
                        </label>
                        <input type="text" 
                               name="version" 
                               id="version" 
                               value="{{ old('version', '0.1') }}"
                               placeholder="Ex: 0.1, 1.0"
                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('version') border-red-500 @enderror">
                        @error('version')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-sm text-gray-500">Version du PAPA (par défaut: 0.1)</p>
                    </div>

                    <div class="mb-4">
                        <label for="intitule" class="block text-sm font-medium text-gray-700 mb-1">
                            Intitulé <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="intitule" 
                               id="intitule" 
                               value="{{ old('intitule') }}"
                               required
                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('intitule') border-red-500 @enderror">
                        @error('intitule')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">
                            Description
                        </label>
                        <textarea name="description" 
                                  id="description" 
                                  rows="4"
                                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('description') border-red-500 @enderror">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-end space-x-4">
                        <a href="{{ route('papas.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Annuler
                        </a>
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Créer le PAPA
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>




