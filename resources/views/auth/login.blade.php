<x-guest-layout>
    <div class="flex min-h-screen items-center justify-center px-4 py-12 sm:px-6 lg:px-8">
        <div class="w-full max-w-lg space-y-8 rounded-3xl bg-white/90 p-10 shadow-xl shadow-black/20 backdrop-blur">
            <div class="text-center">
                <p class="text-sm uppercase tracking-[0.4em] text-slate-500">Commission de la CEEAC</p>
                <h1 class="mt-2 text-3xl font-semibold text-slate-900">Accès à SUIVI-PAPA-CEEAC</h1>
                <p class="mt-1 text-sm text-slate-500">Connectez-vous avec votre compte institutionnel.</p>
            </div>

            <x-auth-session-status class="mx-auto w-full max-w-sm" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

                <div class="space-y-1">
                    <x-input-label for="email" :value="__('Email')" class="text-sm font-medium text-slate-600" />
                    <x-text-input id="email" class="block w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm shadow-sm transition focus:border-sky-500 focus:ring-2 focus:ring-sky-500/50 focus:outline-none" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-1 text-xs text-red-600" />
                </div>

                <div class="space-y-1">
                    <x-input-label for="password" :value="__('Mot de passe')" class="text-sm font-medium text-slate-600" />
                    <x-text-input id="password" class="block w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm shadow-sm transition focus:border-sky-500 focus:ring-2 focus:ring-sky-500/50 focus:outline-none"
                        type="password"
                        name="password"
                        required autocomplete="current-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-1 text-xs text-red-600" />
                </div>

                <div class="flex items-center justify-between text-sm text-slate-500">
                    <label for="remember_me" class="inline-flex items-center gap-2">
                        <input id="remember_me" type="checkbox" class="h-4 w-4 rounded border-slate-300 text-sky-600 shadow-sm focus:ring-sky-500" name="remember">
                        <span>{{ __('Se souvenir de moi') }}</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a class="underline transition hover:text-slate-900" href="{{ route('password.request') }}">
                            {{ __('Mot de passe oublié ?') }}
                        </a>
                    @endif
                </div>

                <x-primary-button class="w-full">
                    {{ __('Connexion') }}
                </x-primary-button>
            </form>
        </div>
    </div>
</x-guest-layout>
