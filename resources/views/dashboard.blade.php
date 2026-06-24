@extends('layouts.app')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Statistiques rapides -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
            <!-- Produits -->
            <div class="bg-gray-900 overflow-hidden shadow rounded-lg p-5">
                <div class="text-sm font-medium text-gray-400">Produits</div>
                <div class="mt-2 text-2xl font-bold text-white">{{ \App\Models\Product::count() }}</div>
                <div class="text-xs text-gray-500 mt-1">Total des produits</div>
            </div>

            <!-- Clients -->
            <div class="bg-gray-900 overflow-hidden shadow rounded-lg p-5">
                <div class="text-sm font-medium text-gray-400">Crédits</div>
                <div class="mt-2 text-2xl font-bold text-white">{{ \App\Models\Client::count() }}</div>
                <div class="text-xs text-gray-500 mt-1">Total des crédits</div>
            </div>

            <!-- Fournisseurs -->
            <div class="bg-gray-900 overflow-hidden shadow rounded-lg p-5">
                <div class="text-sm font-medium text-gray-400">Fournisseurs</div>
                <div class="mt-2 text-2xl font-bold text-white">{{ \App\Models\Fournisseur::count() }}</div>
                <div class="text-xs text-gray-500 mt-1">Total des fournisseurs</div>
            </div>

            <!-- Ventes -->
            <div class="bg-gray-900 overflow-hidden shadow rounded-lg p-5">
                <div class="text-sm font-medium text-gray-400">Ventes</div>
                <div class="mt-2 text-2xl font-bold text-white">{{ \App\Models\Vente::count() }}</div>
                <div class="text-xs text-gray-500 mt-1">Total des ventes</div>
            </div>
        </div>

        <!-- Alertes stock faible -->
        <div class="bg-gray-900 shadow overflow-hidden sm:rounded-lg mb-6">
            <div class="px-4 py-5 sm:px-6">
                <h3 class="text-lg leading-6 font-medium text-white">Produits en stock faible</h3>
                <p class="mt-1 max-w-2xl text-sm text-gray-400">Produits avec moins de 5 unités en stock</p>
            </div>
            <div class="border-t border-gray-700">
                <dl>
                    @forelse(\App\Models\Product::stockFaible()->get() as $product)
                        <div class="bg-gray-800 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-300">{{ $product->nom }}</dt>
                            <dd class="mt-1 text-sm text-gray-200 sm:mt-0 sm:col-span-2">
                                Stock restant : {{ $product->quantite_stock }}
                            </dd>
                        </div>
                    @empty
                        <div class="px-4 py-5 text-gray-400">Aucun produit en stock faible.</div>
                    @endforelse
                </dl>
            </div>
        </div>

        <!-- Menu rapide -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6">
            <a href="{{ route('produits.index') }}" class="bg-gray-800 hover:bg-gray-700 text-white rounded-lg shadow p-4 text-center">Produits</a>
            <a href="{{ route('clients.index') }}" class="bg-gray-800 hover:bg-gray-700 text-white rounded-lg shadow p-4 text-center">Crédits</a>
            <a href="{{ route('fournisseurs.index') }}" class="bg-gray-800 hover:bg-gray-700 text-white rounded-lg shadow p-4 text-center">Fournisseurs</a>
            <a href="{{ route('ventes.index') }}" class="bg-gray-800 hover:bg-gray-700 text-white rounded-lg shadow p-4 text-center">Ventes</a>
            <a href="{{ route('users.index') }}" class="bg-gray-800 hover:bg-gray-700 text-white rounded-lg shadow p-4 text-center">Utilisateurs</a>

            <a href="{{ route('categories.index') }}" class="bg-gray-800 hover:bg-gray-700 text-white rounded-lg shadow p-4 text-center">Categories</a>

        </div>
    </div>
</div>
@endsection
