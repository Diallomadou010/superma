<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Superette') }} — Administration</title>
        @fonts

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="min-h-screen bg-slate-50 text-slate-900">
        <div class="border-b bg-white shadow-sm">
            <div class="mx-auto flex flex-col gap-4 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
                <div>
                    <a href="{{ route('admin.dashboard') }}" class="text-xl font-semibold text-slate-900">{{ config('app.name', 'Superette') }}</a>
                    <p class="text-sm text-slate-500">Interface d’administration</p>
                </div>
                <nav class="flex flex-wrap items-center gap-2 text-sm">
                    <a href="{{ route('admin.dashboard') }}" class="rounded-md border border-slate-200 bg-slate-100 px-3 py-2 text-slate-700 transition hover:bg-slate-200">Dashboard</a>
                    <a href="{{ route('admin.categories.index') }}" class="rounded-md border border-slate-200 bg-white px-3 py-2 text-slate-700 transition hover:bg-slate-50">Catégories</a>
                    <a href="{{ route('admin.produits.index') }}" class="rounded-md border border-slate-200 bg-white px-3 py-2 text-slate-700 transition hover:bg-slate-50">Produits</a>
                    <a href="{{ route('admin.clients.index') }}" class="rounded-md border border-slate-200 bg-white px-3 py-2 text-slate-700 transition hover:bg-slate-50">Clients</a>
                    <a href="{{ route('admin.fournisseurs.index') }}" class="rounded-md border border-slate-200 bg-white px-3 py-2 text-slate-700 transition hover:bg-slate-50">Fournisseurs</a>
                    <a href="{{ route('admin.ventes.index') }}" class="rounded-md border border-slate-200 bg-white px-3 py-2 text-slate-700 transition hover:bg-slate-50">Ventes</a>
                    <a href="{{ route('admin.lignes-ventes.index') }}" class="rounded-md border border-slate-200 bg-white px-3 py-2 text-slate-700 transition hover:bg-slate-50">Lignes de vente</a>
                    <a href="{{ route('admin.mouvements-stock.index') }}" class="rounded-md border border-slate-200 bg-white px-3 py-2 text-slate-700 transition hover:bg-slate-50">Mouvements de stock</a>
                </nav>
            </div>
        </div>

        <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')
        </main>
    </body>
</html>
