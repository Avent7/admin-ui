@php
    $ui = app('admin-ui');

    $appName = $ui->get('name', 'Admin');
    $brandRgb = $ui->brandRgb();

    $logoFull = $ui->assetUrl($ui->get('logo'));
    $logoMini = $ui->assetUrl($ui->get('logo_mini')) ?: $logoFull;
    $favicon = $ui->assetUrl($ui->get('favicon'));
    $headerAvatar = $ui->assetUrl($ui->get('user_avatar'));

    $menuData = $ui->get('menu', []) ?: [];
    $activeMenuIndex = $ui->activeMenuIndex($menuData);

    $dashboardUrl = $ui->route('dashboard') ?: url('/');
    $profileUrl = $ui->route('profile');
    $logoutUrl = $ui->route('logout');
    $logoutIsPost = strtolower((string) $ui->get('logout_method', 'post')) === 'post';
    $hasLang = (bool) $ui->get('routes.lang_switch');
    $hasThemeToggle = (bool) $ui->get('features.theme_toggle', true);
    $headerView = $ui->get('header_view');

    $cssUrl = $ui->assetUrl($ui->get('css'));
    $fontUrl = $ui->get('font_url');
    $iconsUrl = $ui->get('icons_url');
    $alpineUrl = $ui->get('alpine_url');
    $jqueryUrl = $ui->assetUrl($ui->get('jquery_url'));

    $topButton = 'inline-flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-xl border border-slate-200 text-slate-500 transition-colors hover:bg-slate-100 dark:border-slate-700 dark:text-slate-400 dark:hover:bg-slate-800';
    $menuItemClass = 'flex w-full items-center gap-3 rounded-lg px-3 py-2 text-left text-sm text-slate-600 transition-colors hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>{{ $appName }} | @yield('title')</title>

    {{-- Evita o flash de tema errado antes do CSS carregar --}}
    <script>
        try {
            if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            }
        } catch (e) {}
    </script>

    {{-- Menu recolhido: aplica antes do primeiro paint (sem "abrir e fechar" ao trocar de página) --}}
    <script>
        try {
            var htmlEl = document.documentElement;
            htmlEl.classList.add('sb-no-anim');
            if (localStorage.getItem('adminUiSidebarCollapsed') === '1') { htmlEl.classList.add('sb-collapsed'); }
        } catch (e) {}
    </script>
    <style>
        html.sb-no-anim aside, html.sb-no-anim aside * { transition: none !important; }
        .sb-badge { margin-left: auto; display: inline-flex; align-items: center; justify-content: center; min-width: 1.25rem; height: 1.25rem; padding: 0 .4rem; border-radius: 9999px;
                    font-size: 11px; font-weight: 600; line-height: 1; background: rgb(var(--brand-rgb)); color: #fff; }
        .sb-badge.on { background: #fff; color: rgb(var(--brand-rgb)); }
        @media (min-width: 768px) {
            html.sb-collapsed #admin-sidebar { width: 5.25rem; }
            html.sb-collapsed #admin-sidebar .sb-hide { display: none; }
            html.sb-collapsed #admin-sidebar .sb-show { display: block; }
            html.sb-collapsed #admin-sidebar .sb-logo { margin-left: auto; margin-right: auto; height: 2.75rem; width: 2.75rem; }
            html.sb-collapsed #admin-sidebar .sb-link { justify-content: center; padding-left: 0; padding-right: 0; }
        }
    </style>

    @if($favicon)
        <link rel="icon" href="{{ $favicon }}" />
    @endif

    @if($fontUrl)
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link href="{{ $fontUrl }}" rel="stylesheet">
    @endif
    @if($iconsUrl)
        <link rel="stylesheet" href="{{ $iconsUrl }}">
    @endif
    @if($cssUrl)
        <link rel="stylesheet" href="{{ $cssUrl }}" />
    @endif
    <style>:root { --brand-rgb: {{ $brandRgb }}; }</style>

    @yield('css')
    @stack('css')
    <style>
        /* Inputs de data/hora padronizados (iOS/Android renderizam o nativo com altura e largura próprias) */
        input[type="date"], input[type="time"], input[type="datetime-local"], input[type="month"], input.flatpickr-mobile {
            display: block; box-sizing: border-box; width: 100% !important; min-width: 0 !important; max-width: 100% !important; height: 2.375rem !important; padding: .5rem .75rem; margin: 0;
            font-size: .875rem; line-height: 1.25rem; -webkit-appearance: none; appearance: none;
        }
        input[type="date"]::-webkit-date-and-time-value, input[type="time"]::-webkit-date-and-time-value, input[type="datetime-local"]::-webkit-date-and-time-value {
            text-align: left; min-height: 1.25rem; margin: 0; padding: 0;
        }
    </style>

    <script>
        function storageGet(key) { try { return localStorage.getItem(key); } catch (e) { return null; } }
        function storageSet(key, value) { try { localStorage.setItem(key, value); } catch (e) {} }

        // Estado do shell: sidebar (colapsar/mobile) e tema.
        function adminShell() {
            return {
                collapsed: storageGet('adminUiSidebarCollapsed') === '1',
                mobileOpen: false,
                dark: document.documentElement.classList.contains('dark'),
                toggleSidebar() {
                    if (window.innerWidth < 768) {
                        this.mobileOpen = !this.mobileOpen;
                        return;
                    }
                    this.collapsed = !this.collapsed;
                    document.documentElement.classList.toggle('sb-collapsed', this.collapsed);
                    storageSet('adminUiSidebarCollapsed', this.collapsed ? '1' : '0');
                },
                toggleTheme() {
                    this.dark = !this.dark;
                    document.documentElement.classList.toggle('dark', this.dark);
                    storageSet('theme', this.dark ? 'dark' : 'light');
                },
            };
        }
    </script>
    @include('admin-ui::partials.ui-scripts')
    @if($alpineUrl)
        <script defer src="{{ $alpineUrl }}"></script>
    @endif
</head>
<body class="h-full bg-slate-100 font-sans text-slate-800 antialiased dark:bg-slate-950 dark:text-slate-200" x-data="adminShell()">

<div class="flex h-screen">

    {{-- Overlay (mobile) --}}
    <div x-show="mobileOpen" x-cloak @click="mobileOpen = false" class="fixed inset-0 z-30 bg-slate-900/50 md:hidden"></div>

    {{-- ===================== SIDEBAR ===================== --}}
    <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-40 flex w-72 -translate-x-full flex-shrink-0 flex-col p-3 transition-all duration-200 md:static md:w-64 md:translate-x-0"
           :class="mobileOpen && '!translate-x-0'">
        <div class="flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">

            {{-- Logo --}}
            <a href="{{ $dashboardUrl }}" class="sb-logo m-3 flex h-14 flex-shrink-0 items-center justify-center overflow-hidden rounded-xl bg-brand">
                @if($logoFull)
                    <img src="{{ $logoFull }}" alt="{{ $appName }}" class="sb-hide max-h-9 max-w-[10rem] object-contain">
                    <img src="{{ $logoMini }}" alt="" class="sb-show hidden max-h-7 max-w-[2rem] object-contain">
                @else
                    <span class="sb-hide truncate px-3 text-sm font-semibold text-white">{{ $appName }}</span>
                    <span class="sb-show hidden text-base font-bold text-white">{{ mb_strtoupper(mb_substr($appName, 0, 1)) }}</span>
                @endif
            </a>

            {{-- Menu --}}
            <nav class="flex-1 space-y-1 overflow-y-auto px-3 pb-4">
                @foreach($menuData as $menuIndex => $menuItem)
                    @if(($menuItem['type'] ?? null) === 'text')
                        <p class="sb-hide px-3 pb-1 pt-5 text-[11px] font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500">{{ $menuItem['name'] }}</p>
                        <hr class="sb-show my-3 hidden border-slate-200 dark:border-slate-800">
                    @elseif(in_array($menuItem['type'] ?? null, ['link', 'link-onclick'], true))
                        @php $isActive = $activeMenuIndex === $menuIndex; @endphp
                        <a href="{{ $menuItem['type'] === 'link-onclick' ? '#' : $menuItem['url'] }}"
                           @if($menuItem['type'] === 'link-onclick') onclick="{{ $menuItem['url'] }}" @endif
                           @if(!empty($menuItem['target'])) target="{{ $menuItem['target'] }}" @endif
                           title="{{ $menuItem['name'] }}"
                           class="sb-link flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-colors {{ $isActive ? 'bg-brand text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100 dark:text-slate-400 dark:hover:bg-slate-800' }}">
                            <i class="fa {{ $menuItem['icon'] ?? '' }} w-5 flex-shrink-0 text-center"></i>
                            <span class="sb-hide truncate">{{ $menuItem['name'] }}</span>
                            @if(!empty($menuItem['badge']))
                                <span class="sb-hide sb-badge {{ $isActive ? 'on' : '' }}" title="{{ $menuItem['badge'] }}">{{ $menuItem['badge'] > 99 ? '99+' : $menuItem['badge'] }}</span>
                            @endif
                        </a>
                    @endif
                @endforeach
            </nav>

            @yield('sidebar_footer')
        </div>
    </aside>

    {{-- ===================== MAIN ===================== --}}
    <div class="flex min-w-0 flex-1 flex-col overflow-hidden">

        {{-- Topbar --}}
        <header class="m-3 mb-0 flex h-14 flex-shrink-0 items-center gap-3 rounded-2xl border border-slate-200 bg-white px-3 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <button type="button" @click="toggleSidebar()" class="inline-flex h-9 w-9 items-center justify-center rounded-xl text-slate-500 transition-colors hover:bg-slate-100 dark:text-slate-400 dark:hover:bg-slate-800" title="{{ __('Recolher menu') }}">
                <i class="fa-solid fa-bars"></i>
            </button>

            <h1 class="min-w-[5rem] flex-1 truncate text-sm font-semibold text-slate-900 dark:text-slate-100">@yield('title')</h1>

            @yield('header_extra')

            {{-- Ações do topo (desktop) --}}
            <div class="hidden items-center gap-3 md:flex">
                @if($headerView)
                    @include($headerView)
                @endif

                @if($hasLang)
                    <x-ui.lang-switch />
                @endif

                @if($hasThemeToggle)
                    <button type="button" @click="toggleTheme()" class="{{ $topButton }}" title="{{ __('Alternar tema') }}">
                        <i class="fa-solid fa-moon text-sm" x-show="!dark"></i>
                        <svg x-show="dark" x-cloak viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/></svg>
                    </button>
                @endif

                @if($profileUrl)
                    <a href="{{ $profileUrl }}" class="{{ $topButton }} overflow-hidden !rounded-full" title="{{ __('Meus Dados') }}">
                        @if($headerAvatar)
                            <img src="{{ $headerAvatar }}" alt="" class="h-full w-full object-cover">
                        @else
                            <i class="fa-solid fa-user text-sm"></i>
                        @endif
                    </a>
                @endif

                @if($logoutUrl)
                    @if($logoutIsPost)
                        <form action="{{ $logoutUrl }}" method="POST" class="flex-shrink-0">
                            @csrf
                            <button type="submit" class="{{ $topButton }}" title="{{ __('Sair') }}"><i class="fa-solid fa-arrow-right-from-bracket text-sm"></i></button>
                        </form>
                    @else
                        <a href="{{ $logoutUrl }}" class="{{ $topButton }}" title="{{ __('Sair') }}"><i class="fa-solid fa-arrow-right-from-bracket text-sm"></i></a>
                    @endif
                @endif
            </div>

            {{-- Ações do topo (mobile): menu único --}}
            <div class="relative flex-shrink-0 md:hidden" x-data="{ moreOpen: false }" @click.outside="moreOpen = false" @keydown.escape.window="moreOpen = false">
                <button type="button" @click="moreOpen = !moreOpen" class="{{ $topButton }}" title="{{ __('Mais opções') }}" :aria-expanded="moreOpen">
                    <i class="fa-solid fa-ellipsis-vertical text-sm"></i>
                </button>
                <div x-show="moreOpen" x-cloak x-transition.opacity class="absolute right-0 top-full z-50 mt-2 w-64 max-w-[calc(100vw-2.5rem)] space-y-1 rounded-xl border border-slate-200 bg-white p-2 shadow-lg dark:border-slate-700 dark:bg-slate-900">
                    @if($hasLang)
                        <x-ui.lang-switch class="!h-10 w-full [&>a]:flex-1 [&>a]:justify-center" />
                    @endif

                    @if($hasThemeToggle)
                        <button type="button" @click="toggleTheme()" class="{{ $menuItemClass }}">
                            <span class="inline-flex w-4 items-center justify-center"><i class="fa-solid" :class="dark ? 'fa-sun' : 'fa-moon'"></i></span>
                            <span>{{ __('Alternar tema') }}</span>
                        </button>
                    @endif

                    @if($profileUrl)
                        <a href="{{ $profileUrl }}" class="{{ $menuItemClass }}">
                            @if($headerAvatar)
                                <span class="inline-flex w-4 items-center justify-center"><img src="{{ $headerAvatar }}" alt="" class="h-5 w-5 rounded-full object-cover"></span>
                            @else
                                <i class="fa-solid fa-user w-4 text-center"></i>
                            @endif
                            <span>{{ __('Meus Dados') }}</span>
                        </a>
                    @endif

                    @if($logoutUrl)
                        @if($logoutIsPost)
                            <form action="{{ $logoutUrl }}" method="POST">
                                @csrf
                                <button type="submit" class="{{ $menuItemClass }}"><i class="fa-solid fa-arrow-right-from-bracket w-4 text-center"></i><span>{{ __('Sair') }}</span></button>
                            </form>
                        @else
                            <a href="{{ $logoutUrl }}" class="{{ $menuItemClass }}"><i class="fa-solid fa-arrow-right-from-bracket w-4 text-center"></i><span>{{ __('Sair') }}</span></a>
                        @endif
                    @endif
                </div>
            </div>
        </header>

        {{-- Conteúdo --}}
        <main class="flex-1 overflow-y-auto px-3 pb-6 pt-4">
            @hasSection('content_header')
                <div class="admin-content-header mb-4">
                    @yield('content_header')
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</div>

@if($jqueryUrl)
    <script src="{{ $jqueryUrl }}"></script>
@endif
@yield('js')
@stack('js')
@include('admin-ui::partials.toast')
<script>
    // Depois do primeiro paint, reativa as transições do menu.
    requestAnimationFrame(function () {
        requestAnimationFrame(function () { document.documentElement.classList.remove('sb-no-anim'); });
    });
</script>
</body>
</html>
