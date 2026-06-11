@extends('admin.layout')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-slate-900">{{ $title }}</h1>
                <p class="text-sm text-slate-600">Enregistrez ou modifiez une vente.</p>
            </div>
            <a href="{{ route('admin.ventes.index') }}" class="inline-flex items-center rounded-md border border-slate-200 bg-white px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Retour à la liste</a>
        </div>

        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <form action="{{ $action }}" method="POST" class="space-y-6">
                @csrf
                @if ($method !== 'POST')
                    @method($method)
                @endif

                <div class="grid gap-6 md:grid-cols-2">
                    <label class="block text-sm font-medium text-slate-700">
                        Client
                        <select name="client_id" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 shadow-sm focus:border-slate-400 focus:outline-none">
                            <option value="">Aucun</option>
                            @foreach ($clients as $client)
                                <option value="{{ $client->id }}" @selected(old('client_id', $vente->client_id) == $client->id)>{{ $client->nom }}</option>
                            @endforeach
                        </select>
                        @error('client_id')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror
                    </label>

                    <label class="block text-sm font-medium text-slate-700">
                        Date
                        <input type="datetime-local" name="date" value="{{ old('date', optional($vente->date)->format('Y-m-d\TH:i') ?? now()->format('Y-m-d\TH:i')) }}" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 shadow-sm focus:border-slate-400 focus:outline-none" required>
                        @error('date')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror
                    </label>

                    <label class="block text-sm font-medium text-slate-700">
                        Sous-total
                        <input type="number" step="0.01" name="sous_total" value="{{ old('sous_total', $vente->sous_total) }}" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 shadow-sm focus:border-slate-400 focus:outline-none" required>
                        @error('sous_total')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror
                    </label>

                    <label class="block text-sm font-medium text-slate-700">
                        Taxe
                        <input type="number" step="0.01" name="taxe" value="{{ old('taxe', $vente->taxe) }}" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 shadow-sm focus:border-slate-400 focus:outline-none">
                        @error('taxe')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror
                    </label>

                    <label class="block text-sm font-medium text-slate-700">
                        Remise
                        <input type="number" step="0.01" name="remise" value="{{ old('remise', $vente->remise) }}" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 shadow-sm focus:border-slate-400 focus:outline-none">
                        @error('remise')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror
                    </label>

                    <label class="block text-sm font-medium text-slate-700">
                        Total
                        <input type="number" step="0.01" name="total" value="{{ old('total', $vente->total) }}" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 shadow-sm focus:border-slate-400 focus:outline-none" required>
                        @error('total')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror
                    </label>

                    <label class="block text-sm font-medium text-slate-700">
                        Méthode de paiement
                        <input type="text" name="methode_paiement" value="{{ old('methode_paiement', $vente->methode_paiement ?? 'espece') }}" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 shadow-sm focus:border-slate-400 focus:outline-none">
                        @error('methode_paiement')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror
                    </label>

                    <label class="block text-sm font-medium text-slate-700">
                        Statut
                        <input type="text" name="statut" value="{{ old('statut', $vente->statut ?? 'terminee') }}" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 shadow-sm focus:border-slate-400 focus:outline-none">
                        @error('statut')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror
                    </label>
                </div>

                <label class="block text-sm font-medium text-slate-700">
                    Notes
                    <textarea name="notes" rows="4" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 shadow-sm focus:border-slate-400 focus:outline-none">{{ old('notes', $vente->notes) }}</textarea>
                    @error('notes')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror
                </label>

                <button type="submit" class="rounded-2xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white hover:bg-slate-800">Enregistrer</button>
            </form>
        </div>
    </div>
@endsection
