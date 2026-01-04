<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', 'Tableau de bord') - {{ config('app.name', 'SUIVI-PAPA-CEEAC') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @stack('scripts')
    </head>
    <body class="font-sans antialiased bg-gradient-dashboard">
        <div class="flex min-h-screen">
            <!-- Sidebar -->
            @include('partials.sidebar')
            
            <!-- Main Content -->
            <div class="flex-1 ml-sidebar flex flex-col">
                <!-- Topbar -->
                @include('partials.topbar', [
                    'title' => $title ?? 'Tableau de bord',
                    'showExport' => $showExport ?? true,
                    'showDateSelector' => $showDateSelector ?? true,
                ])
                
                <!-- Page Content -->
                <main class="flex-1 p-6">
                    {{ $slot }}
                </main>
                
                <!-- Footer -->
                @include('partials.footer', ['source' => $source ?? null])
            </div>
        </div>
        
        <!-- Alpine.js pour les interactions -->
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    </body>
</html>
