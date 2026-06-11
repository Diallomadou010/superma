@extends('admin.layout')

@section('content')
    <div class="space-y-6">
        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <h1 class="text-2xl font-semibold text-slate-900">Tableau de bord</h1>
            <p class="mt-2 text-sm text-slate-600">Bienvenue dans l’administration de votre superette. Commencez par gérer les catégories et les produits.</p>
        </div>

        <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm text-slate-500">Catégories</p>
                <p class="mt-4 text-3xl font-semibold text-slate-900">{{ $categoriesCount }}</p>
                <a href="{{ route('admin.categories.index') }}" class="mt-4 inline-flex text-sm font-medium text-slate-700 hover:text-slate-900">Voir les catégories</a>
            </div>
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm text-slate-500">Produits</p>
                <p class="mt-4 text-3xl font-semibold text-slate-900">{{ $produitsCount }}</p>
                <a href="{{ route('admin.produits.index') }}" class="mt-4 inline-flex text-sm font-medium text-slate-700 hover:text-slate-900">Voir les produits</a>
            </div>
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm text-slate-500">Clients</p>
                <p class="mt-4 text-3xl font-semibold text-slate-900">{{ $clientsCount }}</p>
                <a href="{{ route('admin.clients.index') }}" class="mt-4 inline-flex text-sm font-medium text-slate-700 hover:text-slate-900">Voir les clients</a>
            </div>
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm text-slate-500">Fournisseurs</p>
                <p class="mt-4 text-3xl font-semibold text-slate-900">{{ $fournisseursCount }}</p>
                <a href="{{ route('admin.fournisseurs.index') }}" class="mt-4 inline-flex text-sm font-medium text-slate-700 hover:text-slate-900">Voir les fournisseurs</a>
            </div>
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm text-slate-500">Ventes</p>
                <p class="mt-4 text-3xl font-semibold text-slate-900">{{ $ventesCount }}</p>
                <a href="{{ route('admin.ventes.index') }}" class="mt-4 inline-flex text-sm font-medium text-slate-700 hover:text-slate-900">Voir les ventes</a>
            </div>
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm text-slate-500">Lignes de vente</p>
                <p class="mt-4 text-3xl font-semibold text-slate-900">{{ $lignesVenteCount ?? 0 }}</p>
                <a href="{{ route('admin.lignes-ventes.index') }}" class="mt-4 inline-flex text-sm font-medium text-slate-700 hover:text-slate-900">Voir les lignes</a>
            </div>
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm text-slate-500">Mouvements</p>
                <p class="mt-4 text-3xl font-semibold text-slate-900">{{ $mouvementsStockCount }}</p>
                <a href="{{ route('admin.mouvements-stock.index') }}" class="mt-4 inline-flex text-sm font-medium text-slate-700 hover:text-slate-900">Voir les mouvements</a>
            </div>
        </div>
    </div>
@endsection
