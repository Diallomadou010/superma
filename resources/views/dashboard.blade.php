<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-slate-900 leading-tight">
            Tableau de bord
        </h2>
    </x-slot>

    <div class="py-2xl">
        <div class="max-w-7xl mx-auto px-lg">
            <div class="bg-gradient-to-br from-primary-50 to-primary-100 rounded-2xl shadow-lg p-2xl border border-primary-200">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-3xl font-bold text-slate-900 mb-md">
                            Bienvenue dans {{ config('app.name') }}!
                        </h3>
                        <p class="text-lg text-slate-700 mb-2xl">
                            Votre plateforme de gestion de supérette est prête à être utilisée.
                        </p>
                        <div class="flex gap-md flex-wrap">
                            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-sm px-lg py-md bg-primary-600 hover:bg-primary-700 text-white font-semibold rounded-lg transition shadow-md">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                                Accéder à l'administration
                            </a>
                            <a href="{{ route('admin.ventes.caisse') }}" class="inline-flex items-center gap-sm px-lg py-md bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-lg transition shadow-md">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Ouvrir la caisse
                            </a>
                        </div>
                    </div>
                    <div class="hidden lg:block">
                        <svg class="w-64 h-64 text-primary-200 opacity-50" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm3.5-9c.83 0 1.5-.67 1.5-1.5S16.33 8 15.5 8 14 8.67 14 9.5s.67 1.5 1.5 1.5zm-7 0c.83 0 1.5-.67 1.5-1.5S9.33 8 8.5 8 7 8.67 7 9.5 7.67 11 8.5 11zm3.5 6.5c2.33 0 4.31-1.46 5.11-3.5H6.89c.8 2.04 2.78 3.5 5.11 3.5z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="grid md:grid-cols-4 gap-lg mt-2xl">
                <div class="bg-white rounded-xl p-lg shadow-sm border border-slate-200 hover:shadow-md transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-slate-600 mb-xs">Produits actifs</p>
                            <p class="text-2xl font-bold text-slate-900">6</p>
                        </div>
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m0 0v10l8 4m0-4v10M4 7l8 4"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl p-lg shadow-sm border border-slate-200 hover:shadow-md transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-slate-600 mb-xs">Ventes</p>
                            <p class="text-2xl font-bold text-slate-900">3</p>
                        </div>
                        <div class="w-12 h-12 bg-emerald-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl p-lg shadow-sm border border-slate-200 hover:shadow-md transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-slate-600 mb-xs">Clients</p>
                            <p class="text-2xl font-bold text-slate-900">3</p>
                        </div>
                        <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.856-1.487M15 10a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl p-lg shadow-sm border border-slate-200 hover:shadow-md transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-slate-600 mb-xs">Catégories</p>
                            <p class="text-2xl font-bold text-slate-900">4</p>
                        </div>
                        <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="mt-2xl">
                <h4 class="text-xl font-bold text-slate-900 mb-lg">Accès rapide</h4>
                <div class="grid md:grid-cols-2 gap-lg">
                    <a href="{{ route('admin.ventes.caisse') }}" class="bg-white rounded-xl p-lg shadow-sm border border-slate-200 hover:shadow-lg hover:border-emerald-300 transition">
                        <h5 class="font-semibold text-slate-900 mb-sm flex items-center gap-sm">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Caisse
                        </h5>
                        <p class="text-sm text-slate-600">Créez une nouvelle vente et générez les tickets</p>
                    </a>
                    <a href="{{ route('admin.produits.index') }}" class="bg-white rounded-xl p-lg shadow-sm border border-slate-200 hover:shadow-lg hover:border-blue-300 transition">
                        <h5 class="font-semibold text-slate-900 mb-sm flex items-center gap-sm">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m0 0v10l8 4m0-4v10M4 7l8 4"/>
                            </svg>
                            Gestion des produits
                        </h5>
                        <p class="text-sm text-slate-600">Consultez et gérez votre catalogue</p>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
