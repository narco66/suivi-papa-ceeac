@php
    $currentRoute = request()->route()->getName();
    $alertesNonTraitees = \App\Models\Alerte::whereIn('statut', ['detectee', 'notifiee', 'analyse', 'escaladee'])->count();
    $planItems = [
        [
            'label' => 'PAPAs annuels',
            'route' => 'papas.index',
            'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2-2 2 2m-2-2v8m5-8h3v10a2 2 0 01-2 2h-4m-6 0H6a2 2 0 01-2-2V6a2 2 0 012-2h3l3 4z"/></svg>',
            'permission' => 'papas.view',
        ],
        [
            'label' => 'Objectifs globaux',
            'route' => 'objectifs-globaux.index',
            'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M10 14h10M4 18h16"/></svg>',
            'permission' => 'objectifs-globaux.view',
        ],
        [
            'label' => 'Axes stratégiques',
            'route' => 'axes-strategiques.index',
            'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6l-6 6 6 6 6-6-6-6zm0 6.5V4"/></svg>',
            'permission' => 'axes-strategiques.view',
        ],
        [
            'label' => 'Actions prioritaires',
            'route' => 'actions-prioritaires.index',
            'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V5h6v14h-6zm3-4h.01"/></svg>',
            'permission' => 'actions-prioritaires.view',
        ],
        [
            'label' => 'Activités opérationnelles',
            'route' => 'activites.index',
            'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8l7-5 7 5v8l-7 5-7-5z"/></svg>',
            'permission' => 'activites.view',
        ],
        [
            'label' => 'Tâches & sous-tâches',
            'route' => 'taches.index',
            'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 7h14M5 12h9m-9 5h14"/></svg>',
            'permission' => 'taches.view',
        ],
        [
            'label' => 'Indicateurs KPI',
            'route' => 'kpis.index',
            'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h3l3 8h4l3-16h4"/></svg>',
            'permission' => 'kpis.view',
        ],
        [
            'label' => 'Alertes & risques',
            'route' => 'alertes.index',
            'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856C21.3 19 22 17.333 21.232 16L13.232 3C12.461 1.667 10.538 1.667 9.768 3L2.768 16C2 17.333 2.7 19 4.062 19z"/></svg>',
            'permission' => 'alertes.view',
            'badge' => $alertesNonTraitees,
        ],
        [
            'label' => 'Preuves & GED',
            'route' => 'preuves.index',
            'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h5m-5 4h10M5 6a2 2 0 00-2 2v8a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2H5z"/></svg>',
            'permission' => 'preuves.view',
        ],
        [
            'label' => 'Documents GED',
            'route' => 'documents.index',
            'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>',
            'permission' => 'documents.view',
        ],
        [
            'label' => 'Validations & audit',
            'route' => 'validations.index',
            'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5l7 7-7 7m7-7H5"/></svg>',
            'permission' => 'validations.view',
        ],
    ];
    $dashboardItems = [
        [
            'label' => 'Tableau de bord général',
            'route' => 'dashboard',
            'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>',
            'permission' => null,
        ],
        [
            'label' => 'Stratégique (Présidence)',
            'route' => 'dashboard.strategic',
            'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M10 14h10M4 18h16"/></svg>',
            'permission' => null,
        ],
        [
            'label' => 'Sectoriel (Commissaires)',
            'route' => 'dashboard.sectoral',
            'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l7-7 7 7"/></svg>',
            'permission' => null,
        ],
        [
            'label' => 'Administratif (SG)',
            'route' => 'dashboard.administrative',
            'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M5 14h14M7 18h10"/></svg>',
            'permission' => null,
        ],
        [
            'label' => 'Opérationnel (Directions)',
            'route' => 'dashboard.operational',
            'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 11V5m0 10v-2m0 4v-2m0 4v-2"/></svg>',
            'permission' => null,
        ],
        [
            'label' => 'Contrôle & audit',
            'route' => 'dashboard.control',
            'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>',
            'permission' => null,
        ],
        [
            'label' => 'Présidence & Cabinet',
            'route' => 'dashboard.presidence',
            'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4l4 4-4 4-4-4 4-4zM4 18l4-4 4 4-4 4-4-4z"/></svg>',
            'permission' => null,
        ],
        [
            'label' => 'Secrétariat Général',
            'route' => 'dashboard.sg',
            'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v18m9-9H3"/></svg>',
            'permission' => null,
        ],
        [
            'label' => 'Directions & services',
            'route' => 'dashboard.direction',
            'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12h18M12 3v18"/></svg>',
            'permission' => null,
        ],
        [
            'label' => 'Structures rattachées',
            'route' => 'dashboard.audit',
            'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v8m-4-4h8"/></svg>',
            'permission' => null,
        ],
        [
            'label' => 'Suivi des actions',
            'route' => 'dashboard.suivi-actions',
            'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l4 4 6-8"/></svg>',
            'permission' => null,
        ],
        [
            'label' => 'Diagramme de Gantt',
            'route' => 'dashboard.gantt',
            'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>',
            'permission' => null,
        ],
        [
            'label' => 'Reporting institutionnel',
            'route' => 'reporting.index',
            'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>',
            'permission' => null,
        ],
    ];
    $adminItems = [
        [
            'label' => 'Utilisateurs',
            'route' => '#',
            'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>',
            'permission' => 'users.view',
        ],
        [
            'label' => 'Rôles & Permissions',
            'route' => '#',
            'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>',
            'permission' => 'roles.view',
        ],
        [
            'label' => 'Structures',
            'route' => '#',
            'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>',
            'permission' => 'structures.view',
        ],
        [
            'label' => 'Paramètres',
            'route' => '#',
            'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>',
            'permission' => null,
        ],
        [
            'label' => 'Journal d\'audit',
            'route' => '#',
            'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>',
            'permission' => 'audit-logs.view',
        ],
        [
            'label' => 'Santé système',
            'route' => '#',
            'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
            'permission' => null,
        ],
    ];
    $resolveActive = fn ($route) => $route !== '#' && str_starts_with($currentRoute, str_replace('.index', '', $route));
@endphp

<aside class="fixed left-0 top-0 h-full w-sidebar bg-surface-sidebar shadow-sidebar z-40 flex flex-col">
    <!-- Logo et nom de l'application -->
    <div class="flex items-center px-6 py-5 border-b border-ceeac-600">
        <a href="{{ route('dashboard') }}" class="flex items-center space-x-3">
            <img src="{{ asset('logo-ceeac.jpg') }}" alt="CEEAC" class="h-10 w-10 rounded-full object-cover">
            <div>
                <div class="text-sm font-bold text-white">SUIVI-PAPA CEEAC</div>
                <div class="text-xs text-white/70">Commission de la CEEAC</div>
            </div>
        </a>
    </div>
    
    <!-- Menu principal -->
    <nav class="flex-1 overflow-y-auto px-4 py-4 space-y-1">
        <div class="px-4 py-2 text-xs font-semibold text-white/60 uppercase tracking-wider">
            Planification
        </div>
        @foreach($planItems as $item)
            @if(!$item['permission'] || auth()->user()->can($item['permission']))
                <a
                    href="{{ $item['route'] === '#' ? '#' : route($item['route']) }}"
                    class="sidebar-link {{ $resolveActive($item['route']) ? 'sidebar-link-active' : '' }}"
                >
                    <span class="mr-3">{!! $item['icon'] !!}</span>
                    <span class="flex-1">{{ $item['label'] }}</span>
                    @if(isset($item['badge']) && $item['badge'] > 0)
                        <span class="ml-2 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white bg-status-danger rounded-full">
                            {{ $item['badge'] }}
                        </span>
                    @endif
                </a>
            @endif
        @endforeach

        <div class="pt-4 mt-4 border-t border-ceeac-600">
            <div class="px-4 py-2 text-xs font-semibold text-white/60 uppercase tracking-wider">
                Pilotage & reporting
            </div>
        </div>

        @foreach($dashboardItems as $item)
            @if(!$item['permission'] || auth()->user()->can($item['permission']))
                <a
                    href="{{ $item['route'] === '#' ? '#' : route($item['route']) }}"
                    class="sidebar-link {{ $resolveActive($item['route']) ? 'sidebar-link-active' : '' }}"
                >
                    <span class="mr-3">{!! $item['icon'] !!}</span>
                    <span class="flex-1">{{ $item['label'] }}</span>
                </a>
            @endif
        @endforeach

        <div class="pt-4 mt-4 border-t border-ceeac-600">
            <div class="px-4 py-2 text-xs font-semibold text-white/60 uppercase tracking-wider">
                Administration
            </div>
        </div>

        @foreach($adminItems as $item)
            @if(!$item['permission'] || auth()->user()->can($item['permission']))
                <a
                    href="{{ $item['route'] === '#' ? '#' : route($item['route']) }}"
                    class="sidebar-link {{ $resolveActive($item['route']) ? 'sidebar-link-active' : '' }}"
                >
                    <span class="mr-3">{!! $item['icon'] !!}</span>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endif
        @endforeach
    </nav>
    
    <!-- Footer sidebar -->
    <div class="px-4 py-3 border-t border-ceeac-600">
        <div class="flex items-center text-xs text-white/50">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
            </svg>
            <span>Document interne - Ne pas diffuser sans autorisation</span>
        </div>
    </div>
</aside>
