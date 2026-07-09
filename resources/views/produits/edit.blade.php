@extends('layouts.app')

@section('title', 'Modifier - ' . $produit->nom)

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 py-8">

    <div class="mb-6">
        <a href="{{ route('produits.index') }}" class="text-blue-600 hover:text-blue-700 font-semibold">← Retour</a>
    </div>

    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 bg-yellow-50 border-b border-yellow-200 rounded-t-lg">
            <h1 class="text-2xl font-bold text-gray-900">✏️ Modifier — {{ $produit->nom }}</h1>
        </div>

        <div class="p-6">
            <form method="POST" action="{{ route('produits.update', $produit) }}" class="space-y-6">
                @csrf @method('PUT')

                {{-- Nom et Code-barre --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nom du produit *</label>
                        <input type="text" name="nom"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('nom') border-red-500 @enderror"
                               value="{{ old('nom', $produit->nom) }}">
                        @error('nom') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Code-barre</label>
                        <input type="text" name="code_barre"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('code_barre') border-red-500 @enderror"
                               value="{{ old('code_barre', $produit->code_barre) }}">
                        @error('code_barre') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>

                {{-- Catégorie et Unité --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Catégorie *</label>
                        <select name="categorie_id"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('categorie_id') border-red-500 @enderror">
                            <option value="">— Sélectionner —</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('categorie_id', $produit->categorie_id) == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->nom }}
                                </option>
                            @endforeach
                        </select>
                        @error('categorie_id') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Unité *</label>
                        <select name="unite"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            @foreach(['pièce','kg','g','litre','ml','sachet','carton','boîte','bouteille','paquet'] as $u)
                                <option value="{{ $u }}" {{ old('unite', $produit->unite) === $u ? 'selected' : '' }}>
                                    {{ ucfirst($u) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Prix --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Prix d'achat (FCFA) *</label>
                        <input type="number" name="prix_achat" step="1" min="0"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('prix_achat') border-red-500 @enderror"
                               value="{{ old('prix_achat', $produit->prix_achat) }}">
                        @error('prix_achat') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Prix de vente (FCFA) *</label>
                        <input type="number" name="prix_vente" step="1" min="0"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('prix_vente') border-red-500 @enderror"
                               value="{{ old('prix_vente', $produit->prix_vente) }}">
                        @error('prix_vente') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Stock *</label>
                        <input type="number" name="quantite_stock" step="1" min="0"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('quantite_stock') border-red-500 @enderror"
                               value="{{ old('quantite_stock', $produit->quantite_stock) }}">
                        @error('quantite_stock') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>

                {{-- Fournisseurs --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-3">Fournisseurs associés</label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                        @foreach($fournisseurs as $f)
                            <label class="flex items-center p-3 border border-gray-300 rounded-lg hover:bg-gray-50 cursor-pointer">
                                <input type="checkbox" name="fournisseurs[]" value="{{ $f->id }}"
                                       class="w-4 h-4 text-blue-600 rounded focus:ring-2 focus:ring-blue-500"
                                       {{ in_array($f->id, old('fournisseurs', $selectedFournisseurs ?? [])) ? 'checked' : '' }}>
                                <span class="ml-3 text-gray-900 font-medium">{{ $f->nom }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- Statut --}}
                <div class="flex items-center">
                    <input type="checkbox" name="actif" id="actif" value="1"
                           class="w-5 h-5 text-green-600 rounded focus:ring-2 focus:ring-green-500"
                           {{ old('actif', $produit->actif) ? 'checked' : '' }}>
                    <label for="actif" class="ml-3 text-sm font-semibold text-gray-700">✅ Produit actif</label>
                </div>

                {{-- Boutons --}}
                <div class="flex gap-3 pt-4 border-t border-gray-200">
                    <button type="submit" class="flex-1 px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-semibold">
                        ✅ Mettre à jour
                    </button>
                    <a href="{{ route('produits.index') }}" class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 font-semibold">
                        Annuler
                    </a>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection

