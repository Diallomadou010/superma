@extends('admin.layout')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-slate-900">{{ $title }}</h1>
                <p class="text-sm text-slate-600">Enregistrez ou modifiez un mouvement de stock.</p>
            </div>
            <a href="{{ route('admin.mouvements-stock.index') }}" class="inline-flex items-center rounded-md border border-slate-200 bg-white px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Retour à la liste</a>
        </div>

        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <form action="{{ $action }}" method="POST" class="space-y-6">
                @csrf
                @if ($method !== 'POST')
                    @method($method)
                @endif

                <div class="grid gap-6 md:grid-cols-2">
                    <label class="block text-sm font-medium text-slate-700">
                        Produit
                        <select name="produit_id" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 shadow-sm focus:border-slate-400 focus:outline-none" required>
                            <option value="">Sélectionner</option>
                            @foreach ($produits as $produit)
                                <option value="{{ $produit->id }}" @selected(old('produit_id', $mouvementStock->produit_id) == $produit->id)>{{ $produit->nom }}</option>
                            @endforeach
                        </select>
                        @error('produit_id')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror
                    </label>

                    <label class="block text-sm font-medium text-slate-700">
                        Type
                        <select name="type" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 shadow-sm focus:border-slate-400 focus:outline-none" required>
                            <option value="entree" @selected(old('type', $mouvementStock->type) == 'entree')>Entrée</option>
                            <option value="sortie" @selected(old('type', $mouvementStock->type) == 'sortie')>Sortie</option>
                            <option value="ajustement" @selected(old('type', $mouvementStock->type) == 'ajustement')>Ajustement</option>
                        </select>
                        @error('type')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror
                    </label>

                    <label class="block text-sm font-medium text-slate-700">
                        Quantité
                        <input type="number" name="quantite" value="{{ old('quantite', $mouvementStock->quantite) }}" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 shadow-sm focus:border-slate-400 focus:outline-none" required>
                        @error('quantite')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror
                    </label>

                    <label class="block text-sm font-medium text-slate-700">
                        Référence
                        <input type="text" name="reference" value="{{ old('reference', $mouvementStock->reference) }}" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 shadow-sm focus:border-slate-400 focus:outline-none">
                        @error('reference')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror
                    </label>
                </div>

                <label class="block text-sm font-medium text-slate-700">
                    Notes
                    <textarea name="notes" rows="4" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 shadow-sm focus:border-slate-400 focus:outline-none">{{ old('notes', $mouvementStock->notes) }}</textarea>
                    @error('notes')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror
                </label>

                <button type="submit" class="rounded-2xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white hover:bg-slate-800">Enregistrer</button>
            </form>
        </div>
    </div>
@endsection
