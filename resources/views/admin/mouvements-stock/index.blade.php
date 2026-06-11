@extends('admin.layout')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-slate-900">Mouvements de stock</h1>
                <p class="text-sm text-slate-600">Suivez les entrées, sorties et ajustements de stock.</p>
            </div>
            <a href="{{ route('admin.mouvements-stock.create') }}" class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800">Nouveau mouvement</a>
        </div>

        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm text-slate-700">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-4 font-medium">#</th>
                        <th class="px-4 py-4 font-medium">Produit</th>
                        <th class="px-4 py-4 font-medium">Type</th>
                        <th class="px-4 py-4 font-medium">Quantité</th>
                        <th class="px-4 py-4 font-medium">Référence</th>
                        <th class="px-4 py-4 font-medium">Utilisateur</th>
                        <th class="px-4 py-4 font-medium">Date</th>
                        <th class="px-4 py-4 font-medium">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @forelse ($mouvementsStock as $mouvementStock)
                        <tr>
                            <td class="px-4 py-4">{{ $mouvementStock->id }}</td>
                            <td class="px-4 py-4">{{ $mouvementStock->produit?->nom ?? 'Produit supprimé' }}</td>
                            <td class="px-4 py-4">{{ ucfirst($mouvementStock->type) }}</td>
                            <td class="px-4 py-4">{{ $mouvementStock->quantite }}</td>
                            <td class="px-4 py-4">{{ $mouvementStock->reference ?? '—' }}</td>
                            <td class="px-4 py-4">{{ $mouvementStock->user?->name ?? 'Utilisateur inconnu' }}</td>
                            <td class="px-4 py-4">{{ $mouvementStock->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-4">
                                <div class="flex flex-wrap gap-2">
                                    <a href="{{ route('admin.mouvements-stock.edit', $mouvementStock) }}" class="rounded-md border border-slate-200 bg-slate-100 px-3 py-2 text-xs text-slate-700 hover:bg-slate-200">Modifier</a>
                                    <form action="{{ route('admin.mouvements-stock.destroy', $mouvementStock) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-md border border-red-200 bg-red-50 px-3 py-2 text-xs text-red-700 hover:bg-red-100" onclick="return confirm('Supprimer ce mouvement de stock ?')">Supprimer</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-10 text-center text-sm text-slate-500">Aucun mouvement de stock enregistré.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
