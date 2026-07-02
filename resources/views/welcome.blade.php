<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name') }} — Gestion de Supérette</title>
        @fonts
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="antialiased bg-gradient-to-br from-slate-50 to-slate-100 text-slate-900">
        <!-- Navigation -->
        <nav class="bg-white border-b border-slate-200 shadow-sm">
            <div class="max-w-7xl mx-auto px-lg py-md flex justify-between items-center">
                <div class="flex items-center gap-lg">
                    <h1 class="text-2xl font-bold text-primary-600">{{ config('app.name') }}</h1>
                    <p class="text-sm text-slate-500">Gestion professionnelle de supérette</p>
                </div>
                <div class="flex gap-md">
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="px-md py-sm bg-primary-600 hover:bg-primary-700 text-white font-medium rounded-lg transition">
                            Administration
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="px-md py-sm text-slate-600 hover:text-slate-900 font-medium">
                                Déconnexion
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="px-md py-sm text-slate-600 hover:text-slate-900 font-medium">
                            Connexion
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-md py-sm bg-primary-600 hover:bg-primary-700 text-white font-medium rounded-lg transition">
                                Inscription
                            </a>
                        @endif
                    @endauth
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="py-2xl md:py-4xl">
            <div class="max-w-7xl mx-auto px-lg text-center">
                <h2 class="text-5xl md:text-6xl font-bold text-slate-900 mb-md">
                    Gérez votre supérette<br>
                    <span class="text-primary-600">facilement et efficacement</span>
                </h2>
                <p class="text-xl text-slate-600 mb-2xl max-w-2xl mx-auto">
                    Plate-forme complète de gestion des stocks, ventes et clients pour votre commerce de détail.
                </p>
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="inline-block px-xl py-md bg-primary-600 hover:bg-primary-700 text-white font-semibold text-lg rounded-lg transition shadow-lg">
                        Accéder à l'administration
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-block px-xl py-md bg-primary-600 hover:bg-primary-700 text-white font-semibold text-lg rounded-lg transition shadow-lg">
                        Se connecter
                    </a>
                @endauth
            </div>
        </section>

        <!-- Features Section -->
        <section class="py-2xl md:py-4xl bg-white border-t border-slate-200">
            <div class="max-w-7xl mx-auto px-lg">
                <h3 class="text-3xl font-bold text-slate-900 mb-2xl text-center">Fonctionnalités principales</h3>
                <div class="grid md:grid-cols-3 gap-lg">
                    <!-- Feature 1 -->
                    <div class="bg-slate-50 rounded-xl p-lg shadow-sm border border-slate-200 hover:shadow-md transition">
                        <div class="w-12 h-12 bg-primary-100 rounded-lg flex items-center justify-center mb-md">
                            <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m0 0v10l8 4m0-4v10M4 7l8 4"/>
                            </svg>
                        </div>
                        <h4 class="text-lg font-semibold text-slate-900 mb-sm">Gestion du Stock</h4>
                        <p class="text-slate-600">Suivez vos stocks en temps réel avec alertes d'expiration et de minimum.</p>
                    </div>

                    <!-- Feature 2 -->
                    <div class="bg-slate-50 rounded-xl p-lg shadow-sm border border-slate-200 hover:shadow-md transition">
                        <div class="w-12 h-12 bg-emerald-100 rounded-lg flex items-center justify-center mb-md">
                            <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h4 class="text-lg font-semibold text-slate-900 mb-sm">Caisse (POS)</h4>
                        <p class="text-slate-600">Interface de caisse moderne avec génération automatique de tickets PDF.</p>
                    </div>

                    <!-- Feature 3 -->
                    <div class="bg-slate-50 rounded-xl p-lg shadow-sm border border-slate-200 hover:shadow-md transition">
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-md">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </div>
                        <h4 class="text-lg font-semibold text-slate-900 mb-sm">Rapports & Logs</h4>
                        <p class="text-slate-600">Suivez toutes vos transactions et actions avec un système de logging détaillé.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-slate-900 text-white py-xl mt-2xl">
            <div class="max-w-7xl mx-auto px-lg text-center">
                <p class="text-slate-400">
                    © {{ date('Y') }} {{ config('app.name') }}. Tous droits réservés.
                </p>
                <p class="text-xs text-slate-500 mt-sm">
                    Plate-forme de gestion pour commerces de détail
                </p>
            </div>
        </footer>
    </body>
</html>
