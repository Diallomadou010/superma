@extends('layouts.app')

@section('title', 'Produits')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-8">

    {{-- HEADER --}}
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900">📦 Produits</h1>
        <a href="{{ route('produits.create') }}" class="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-semibold">
            ➕ Nouveau produit
        </a>
    </div>

    {{-- FILTRES --}}
    <div class="bg-white rounded-lg shadow p-4 mb-6">
        <form method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-4">
            <div>
                <input type="text" name="search"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                       placeholder="Rechercher..."
                       value="{{ request('search') }}">
            </div>
            <div>
                <select name="categorie_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Toutes catégories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('categorie_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->nom }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <select name="actif" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Tous les statuts</option>
                    <option value="1" {{ request('actif') === '1' ? 'selected' : '' }}>Actifs</option>
                    <option value="0" {{ request('actif') === '0' ? 'selected' : '' }}>Inactifs</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-3 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-semibold">
                    🔍 Filtrer
                </button>
                <a href="{{ route('produits.index') }}" class="px-3 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 font-semibold">
                    ↻
                </a>
            </div>
        </form>
    </div>

    {{-- TABLE --}}
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produit</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Catégorie</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Code-barre</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Prix Achat</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Prix Vente</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Stock</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Statut</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($products as $product)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="font-semibold text-gray-900">{{ $product->nom }}</div>
                                <div class="text-sm text-gray-500">ID: {{ $product->id }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium">
                                    {{ $product->categorie->nom ?? '—' }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <code class="text-sm bg-gray-100 px-2 py-1 rounded">{{ $product->code_barre ?? '—' }}</code>
                            </td>
                            <td class="px-6 py-4 text-right text-gray-900">
                                {{ number_format($product->prix_achat, 0, ',', ' ') }} F
                            </td>
                            <td class="px-6 py-4 text-right font-semibold text-green-600">
                                {{ number_format($product->prix_vente, 0, ',', ' ') }} F
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($product->quantite_stock == 0)
                                    <span class="px-3 py-1 bg-red-100 text-red-700 rounded-full text-sm font-semibold">Rupture</span>
                                @elseif($product->quantite_stock <= 5)
                                    <span class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full text-sm font-semibold">
                                        {{ $product->quantite_stock }} {{ $product->unite }}
                                    </span>
                                @else
                                    <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm font-semibold">
                                        {{ $product->quantite_stock }} {{ $product->unite }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($product->actif)
                                    <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm font-semibold">Actif</span>
                                @else
                                    <span class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-sm font-semibold">Inactif</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('produits.show', $product) }}" class="px-3 py-1 bg-blue-100 text-blue-600 rounded hover:bg-blue-200" title="Voir">
                                        👁
                                    </a>
                                    <a href="{{ route('produits.edit', $product) }}" class="px-3 py-1 bg-yellow-100 text-yellow-600 rounded hover:bg-yellow-200" title="Modifier">
                                        ✏️
                                    </a>
                                    <form method="POST" action="{{ route('produits.toggle-actif', $product) }}" class="inline">
                                        @csrf @method('PATCH')
                                        <button class="px-3 py-1 bg-purple-100 text-purple-600 rounded hover:bg-purple-200" title="Toggle">
                                            🔄
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('produits.destroy', $product) }}" class="inline" onsubmit="return confirm('Confirmer la suppression ?')">
                                        @csrf @method('DELETE')
                                        <button class="px-3 py-1 bg-red-100 text-red-600 rounded hover:bg-red-200" title="Supprimer">
                                            🗑️
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-10 text-center text-gray-500">
                                <div class="text-3xl mb-2">📭</div>
                                Aucun produit trouvé
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-between items-center">
            <div class="text-sm text-gray-600">
                Total: <span class="font-semibold">{{ $products->total() }}</span> produit(s)
            </div>
            <div>
                {{ $products->links() }}
            </div>
        </div>
    </div>

</div>
@endsection
