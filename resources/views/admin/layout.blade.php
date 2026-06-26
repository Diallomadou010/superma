<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name') }} — Administration</title>
        @fonts
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="antialiased bg-slate-50 text-slate-900">
        <div class="flex h-screen overflow-hidden">
            <!-- Sidebar -->
            <aside class="w-64 bg-slate-900 text-white shadow-xl hidden md:flex flex-col">
                <div class="flex h-16 items-center border-b border-slate-800 px-lg gap-md">
                    <div class="flex-1">
                        <h2 class="text-lg font-bold">{{ config('app.name') }}</h2>
                        <p class="text-xs text-slate-400">Admin</p>
                    </div>
                </div>

                <nav class="flex-1 overflow-y-auto px-md py-lg space-y-xs">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-md px-md py-sm rounded-lg transition {{ request()->routeIs('admin.dashboard') ? 'bg-primary-600' : 'hover:bg-slate-800' }}">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zm0 6a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zm11-4a1 1 0 10-2 0v5a1 1 0 102 0V6z"></path></svg>
                        <span class="text-sm font-medium">Dashboard</span>
                    </a>

                    <div class="border-t border-slate-800 my-md pt-md">
                        <p class="px-md text-xs font-semibold text-slate-400 uppercase tracking-wider">Catalogue</p>
                    </div>
                    <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-md px-md py-sm rounded-lg transition hover:bg-slate-800 {{ request()->routeIs('admin.categories.*') ? 'bg-primary-600' : '' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                        <span class="text-sm">Catégories</span>
                    </a>
                    <a href="{{ route('admin.produits.index') }}" class="flex items-center gap-md px-md py-sm rounded-lg transition hover:bg-slate-800 {{ request()->routeIs('admin.produits.*') ? 'bg-primary-600' : '' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m0 0v10l8 4m0-4v10M4 7l8 4"></path></svg>
                        <span class="text-sm">Produits</span>
                    </a>

                    <div class="border-t border-slate-800 my-md pt-md">
                        <p class="px-md text-xs font-semibold text-slate-400 uppercase tracking-wider">Ventes</p>
                    </div>
                    <a href="{{ route('admin.ventes.caisse') }}" class="flex items-center gap-md px-md py-sm rounded-lg transition bg-emerald-600 hover:bg-emerald-700 {{ request()->routeIs('admin.ventes.caisse*') ? 'ring-2 ring-emerald-300' : '' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span class="text-sm font-semibold">Caisse (POS)</span>
                    </a>
                    <a href="{{ route('admin.ventes.index') }}" class="flex items-center gap-md px-md py-sm rounded-lg transition hover:bg-slate-800 {{ request()->routeIs('admin.ventes.index') ? 'bg-primary-600' : '' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        <span class="text-sm">Ventes</span>
                    </a>
                    <a href="{{ route('admin.lignes-ventes.index') }}" class="flex items-center gap-md px-md py-sm rounded-lg transition hover:bg-slate-800 {{ request()->routeIs('admin.lignes-ventes.*') ? 'bg-primary-600' : '' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                        <span class="text-sm">Lignes</span>
                    </a>
                    <a href="{{ route('admin.mouvements-stock.index') }}" class="flex items-center gap-md px-md py-sm rounded-lg transition hover:bg-slate-800 {{ request()->routeIs('admin.mouvements-stock.*') ? 'bg-primary-600' : '' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                        <span class="text-sm">Stock</span>
                    </a>

                    <div class="border-t border-slate-800 my-md pt-md">
                        <p class="px-md text-xs font-semibold text-slate-400 uppercase tracking-wider">Données</p>
                    </div>
                    <a href="{{ route('admin.clients.index') }}" class="flex items-center gap-md px-md py-sm rounded-lg transition hover:bg-slate-800 {{ request()->routeIs('admin.clients.*') ? 'bg-primary-600' : '' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.856-1.487M15 10a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        <span class="text-sm">Clients</span>
                    </a>
                    <a href="{{ route('admin.fournisseurs.index') }}" class="flex items-center gap-md px-md py-sm rounded-lg transition hover:bg-slate-800 {{ request()->routeIs('admin.fournisseurs.*') ? 'bg-primary-600' : '' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z"></path></svg>
                        <span class="text-sm">Fournisseurs</span>
                    </a>
                </nav>

                <div class="border-t border-slate-800 p-md space-y-xs">
                    <div class="text-xs text-slate-400">
                        <p class="font-medium">{{ Auth::user()->name ?? 'User' }}</p>
                        <p class="text-slate-500">{{ Auth::user()->email ?? 'email@example.com' }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <button type="submit" class="w-full text-left px-md py-sm text-sm rounded-lg hover:bg-slate-800 transition text-slate-300">
                            Déconnexion
                        </button>
                    </form>
                </div>
            </aside>

            <!-- Main content -->
            <main class="flex-1 flex flex-col overflow-hidden">
                <!-- Top header bar -->
                <header class="bg-white border-b border-slate-200 shadow-sm">
                    <div class="flex h-16 items-center justify-between px-lg md:px-xl">
                        <h1 class="text-xl font-bold text-slate-900">@yield('page_title', 'Dashboard')</h1>
                        <div class="flex items-center gap-md"></div>
                    </div>
                </header>

                <!-- Content area -->
                <div class="flex-1 overflow-y-auto bg-slate-50">
                    <div class="max-w-7xl mx-auto px-lg md:px-xl py-lg">
                        @if (session('success'))
                            <div class="mb-lg p-md rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium shadow-xs">
                                ✓ {{ session('success') }}
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="mb-lg p-md rounded-lg bg-red-50 border border-red-200 text-red-800 text-sm font-medium shadow-xs">
                                ✕ {{ session('error') }}
                            </div>
                        @endif

                        @if (session('ticket_url'))
                            <div class="mb-lg p-md rounded-lg bg-primary-50 border border-primary-200 text-primary-800 text-sm shadow-xs flex justify-between items-center">
                                <span>✓ Ticket généré</span>
                                <a href="{{ session('ticket_url') }}" target="_blank" class="font-semibold text-primary-700 hover:text-primary-900 underline">
                                    Télécharger
                                </a>
                            </div>
                        @endif

                        @yield('content')
                    </div>
                </div>
            </main>
        </div>
    </body>
</html>
