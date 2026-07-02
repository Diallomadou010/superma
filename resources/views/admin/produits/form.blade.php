@extends('admin.layout')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-slate-900">{{ $title }}</h1>
                <p class="text-sm text-slate-600">Complétez les informations de produit.</p>
            </div>
            <a href="{{ route('admin.produits.index') }}" class="inline-flex items-center rounded-md border border-slate-200 bg-white px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Retour à la liste</a>
        </div>

        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <form action="{{ $action }}" method="POST" class="space-y-6">
                @csrf
                @if ($method !== 'POST')
                    @method($method)
                @endif

                <div class="grid gap-6 md:grid-cols-2">
                    <label class="block text-sm font-medium text-slate-700">
                        Référence
                        <input type="text" name="reference" value="{{ old('reference', $produit->reference) }}" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 shadow-sm focus:border-slate-400 focus:outline-none" required>
                        @error('reference')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror
                    </label>
                    <label class="block text-sm font-medium text-slate-700">
                        Nom
                        <input type="text" name="nom" value="{{ old('nom', $produit->nom) }}" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 shadow-sm focus:border-slate-400 focus:outline-none" required>
                        @error('nom')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror
                    </label>
                    <label class="block text-sm font-medium text-slate-700">
                        Catégorie
                        <select name="categorie_id" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 shadow-sm focus:border-slate-400 focus:outline-none" required>
                            <option value="">Sélectionner</option>
                            @foreach ($categories as $categorie)
                                <option value="{{ $categorie->id }}" @selected(old('categorie_id', $produit->categorie_id) == $categorie->id)>{{ $categorie->nom }}</option>
                            @endforeach
                        </select>
                        @error('categorie_id')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror
                    </label>
                    <label class="block text-sm font-medium text-slate-700">
                        Fournisseur
                        <select name="fournisseur_id" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 shadow-sm focus:border-slate-400 focus:outline-none" required>
                            <option value="">Sélectionner</option>
                            @foreach ($fournisseurs as $fournisseur)
                                <option value="{{ $fournisseur->id }}" @selected(old('fournisseur_id', $produit->fournisseur_id) == $fournisseur->id)>{{ $fournisseur->nom }}</option>
                            @endforeach
                        </select>
                        @error('fournisseur_id')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror
                    </label>
                    <label class="block text-sm font-medium text-slate-700">
                        Prix d'achat
                        <input type="number" step="0.01" name="prix_achat" value="{{ old('prix_achat', $produit->prix_achat) }}" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 shadow-sm focus:border-slate-400 focus:outline-none" required>
                        @error('prix_achat')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror
                    </label>
                    <label class="block text-sm font-medium text-slate-700">
                        Prix de vente
                        <input type="number" step="0.01" name="prix_vente" value="{{ old('prix_vente', $produit->prix_vente) }}" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 shadow-sm focus:border-slate-400 focus:outline-none" required>
                        @error('prix_vente')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror
                    </label>
                    <label class="block text-sm font-medium text-slate-700">
                        Stock
                        <input type="number" name="stock" value="{{ old('stock', $produit->stock) }}" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 shadow-sm focus:border-slate-400 focus:outline-none" required>
                        @error('stock')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror
                    </label>
                    <label class="block text-sm font-medium text-slate-700">
                        Stock minimum
                        <input type="number" name="stock_minimum" value="{{ old('stock_minimum', $produit->stock_minimum) }}" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 shadow-sm focus:border-slate-400 focus:outline-none">
                        @error('stock_minimum')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror
                    </label>
                    <label class="block text-sm font-medium text-slate-700">
                        Code-barres
                        <input type="text" name="code_barres" value="{{ old('code_barres', $produit->code_barres) }}" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 shadow-sm focus:border-slate-400 focus:outline-none">
                        @error('code_barres')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror
                    </label>
                    <label class="block text-sm font-medium text-slate-700">
                        Date d'expiration
                        <input type="date" name="date_expiration" value="{{ old('date_expiration', $produit->date_expiration?->format('Y-m-d')) }}" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 shadow-sm focus:border-slate-400 focus:outline-none">
                        <p class="mt-1 text-xs text-slate-500">Optionnel. Aujourd'hui: {{ now()->format('d/m/Y') }}</p>
                        @error('date_expiration')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror
                    </label>
                    <label class="flex items-center gap-3 text-sm font-medium text-slate-700">
                        <input type="hidden" name="actif" value="0">
                        <input type="checkbox" name="actif" value="1" @checked(old('actif', $produit->actif)) class="h-5 w-5 rounded border-slate-200 text-slate-900 focus:ring-slate-900">
                        Actif
                    </label>
                </div>

                <label class="block text-sm font-medium text-slate-700">
                    Description
                    <textarea name="description" rows="4" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 shadow-sm focus:border-slate-400 focus:outline-none">{{ old('description', $produit->description) }}</textarea>
                    @error('description')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror
                </label>

                <button type="submit" class="rounded-2xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white hover:bg-slate-800">Enregistrer</button>
            </form>
        </div>
    </div>
@endsection
