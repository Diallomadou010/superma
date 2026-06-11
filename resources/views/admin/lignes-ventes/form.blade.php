@extends('admin.layout')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-slate-900">{{ $title }}</h1>
                <p class="text-sm text-slate-600">Enregistrez ou modifiez une ligne de vente.</p>
            </div>
            <a href="{{ route('admin.lignes-ventes.index') }}" class="inline-flex items-center rounded-md border border-slate-200 bg-white px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Retour à la liste</a>
        </div>

        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <form action="{{ $action }}" method="POST" class="space-y-6">
                @csrf
                @if ($method !== 'POST')
                    @method($method)
                @endif

                <div class="grid gap-6 md:grid-cols-2">
                    <label class="block text-sm font-medium text-slate-700">
                        Vente
                        <select name="vente_id" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 shadow-sm focus:border-slate-400 focus:outline-none" required>
                            <option value="">Sélectionner</option>
                            @foreach ($ventes as $vente)
                                <option value="{{ $vente->id }}" @selected(old('vente_id', $ligneVente->vente_id) == $vente->id)>Vente #{{ $vente->id }} — {{ $vente->date?->format('d/m/Y') ?? 'Date' }}</option>
                            @endforeach
                        </select>
                        @error('vente_id')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror
                    </label>

                    <label class="block text-sm font-medium text-slate-700">
                        Produit
                        <select name="produit_id" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 shadow-sm focus:border-slate-400 focus:outline-none" required>
                            <option value="">Sélectionner</option>
                            @foreach ($produits as $produit)
                                <option value="{{ $produit->id }}" @selected(old('produit_id', $ligneVente->produit_id) == $produit->id)>{{ $produit->nom }}</option>
                            @endforeach
                        </select>
                        @error('produit_id')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror
                    </label>

                    <label class="block text-sm font-medium text-slate-700">
                        Quantité
                        <input type="number" name="quantite" value="{{ old('quantite', $ligneVente->quantite) }}" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 shadow-sm focus:border-slate-400 focus:outline-none" required>
                        @error('quantite')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror
                    </label>

                    <label class="block text-sm font-medium text-slate-700">
                        Prix unitaire
                        <input type="number" step="0.01" name="prix_unitaire" value="{{ old('prix_unitaire', $ligneVente->prix_unitaire) }}" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 shadow-sm focus:border-slate-400 focus:outline-none" required>
                        @error('prix_unitaire')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror
                    </label>

                    <label class="block text-sm font-medium text-slate-700">
                        Prix total
                        <input type="number" step="0.01" name="prix_total" value="{{ old('prix_total', $ligneVente->prix_total) }}" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 shadow-sm focus:border-slate-400 focus:outline-none" required>
                        @error('prix_total')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror
                    </label>

                    <label class="block text-sm font-medium text-slate-700">
                        Remise
                        <input type="number" step="0.01" name="remise" value="{{ old('remise', $ligneVente->remise) }}" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 shadow-sm focus:border-slate-400 focus:outline-none">
                        @error('remise')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror
                    </label>
                </div>

                <label class="block text-sm font-medium text-slate-700">
                    Notes
                    <textarea name="notes" rows="4" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 shadow-sm focus:border-slate-400 focus:outline-none">{{ old('notes', $ligneVente->notes) }}</textarea>
                    @error('notes')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror
                </label>

                <button type="submit" class="rounded-2xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white hover:bg-slate-800">Enregistrer</button>
            </form>
        </div>
    </div>
@endsection
