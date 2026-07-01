@extends('layouts.app')

@section('title', 'Nouveau produit')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 py-8">

    <div class="mb-6">
        <a href="{{ route('produits.index') }}" class="text-blue-600 hover:text-blue-700 font-semibold">← Retour</a>
    </div>

    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 bg-blue-50 border-b border-blue-200 rounded-t-lg">
            <h1 class="text-2xl font-bold text-gray-900">➕ Ajouter un produit</h1>
        </div>

        <div class="p-6">
            <form method="POST" action="{{ route('produits.store') }}" class="space-y-6">
                @csrf

                {{-- Nom et Code-barre --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nom du produit *</label>
                        <input type="text" name="nom"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('nom') border-red-500 @enderror"
                               value="{{ old('nom') }}"
                               placeholder="Ex : Huile végétale 1L">
                        @error('nom') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Code-barre</label>
                        <input type="text" name="code_barre"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('code_barre') border-red-500 @enderror"
                               value="{{ old('code_barre') }}"
                               placeholder="6001234567890">
                        @error('code_barre') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>

                {{-- Catégorie et Unité --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Catégorie *</label>
                        <select name="categorie_id"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('categorie_id') border-red-500 @enderror">
                            <option value="">— Sélectionner une catégorie —</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('categorie_id') == $cat->id ? 'selected' : '' }}>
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
                                <option value="{{ $u }}" {{ old('unite', 'pièce') === $u ? 'selected' : '' }}>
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
                               value="{{ old('prix_achat', 0) }}">
                        @error('prix_achat') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Prix de vente (FCFA) *</label>
                        <input type="number" name="prix_vente" step="1" min="0"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('prix_vente') border-red-500 @enderror"
                               value="{{ old('prix_vente', 0) }}">
                        @error('prix_vente') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Stock initial *</label>
                        <input type="number" name="quantite_stock" step="1" min="0"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('quantite_stock') border-red-500 @enderror"
                               value="{{ old('quantite_stock', 0) }}">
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
                                       {{ in_array($f->id, old('fournisseurs', [])) ? 'checked' : '' }}>
                                <span class="ml-3 text-gray-900 font-medium">{{ $f->nom }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- Boutons --}}
                <div class="flex gap-3 pt-4 border-t border-gray-200">
                    <button type="submit" class="flex-1 px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-semibold">
                        ✅ Créer le produit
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

                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Actif --}}
            <div class="col-12">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="actif" id="actif" value="1"
                           {{ old('actif', true) ? 'checked' : '' }}>
                    <label class="form-check-label fw-semibold" for="actif">Produit actif</label>
                </div>
            </div>
        </div>

        <hr class="my-4">
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg me-1"></i>Enregistrer
            </button>
            <a href="{{ route('produits.index') }}" class="btn btn-secondary">Annuler</a>
        </div>

        </form>
    </div>
</div>

</div>
</div>
@endsection
