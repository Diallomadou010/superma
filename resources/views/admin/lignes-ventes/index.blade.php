@extends('admin.layout')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-slate-900">Lignes de vente</h1>
                <p class="text-sm text-slate-600">Gérez les lignes de vente associées aux ventes.</p>
            </div>
            <a href="{{ route('admin.lignes-ventes.create') }}" class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800">Nouvelle ligne</a>
        </div>

        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm text-slate-700">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-4 font-medium">#</th>
                        <th class="px-4 py-4 font-medium">Vente</th>
                        <th class="px-4 py-4 font-medium">Produit</th>
                        <th class="px-4 py-4 font-medium">Quantité</th>
                        <th class="px-4 py-4 font-medium">Prix unitaire</th>
                        <th class="px-4 py-4 font-medium">Prix total</th>
                        <th class="px-4 py-4 font-medium">Remise</th>
                        <th class="px-4 py-4 font-medium">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @forelse ($lignesVente as $ligneVente)
                        <tr>
                            <td class="px-4 py-4">{{ $ligneVente->id }}</td>
                            <td class="px-4 py-4">{{ $ligneVente->vente?->id ?? 'N/A' }}</td>
                            <td class="px-4 py-4">{{ $ligneVente->produit?->nom ?? 'Produit supprimé' }}</td>
                            <td class="px-4 py-4">{{ $ligneVente->quantite }}</td>
                            <td class="px-4 py-4">{{ number_format($ligneVente->prix_unitaire, 2, ',', ' ') }} €</td>
                            <td class="px-4 py-4">{{ number_format($ligneVente->prix_total, 2, ',', ' ') }} €</td>
                            <td class="px-4 py-4">{{ number_format($ligneVente->remise ?? 0, 2, ',', ' ') }} €</td>
                            <td class="px-4 py-4">
                                <div class="flex flex-wrap gap-2">
                                    <a href="{{ route('admin.lignes-ventes.edit', $ligneVente) }}" class="rounded-md border border-slate-200 bg-slate-100 px-3 py-2 text-xs text-slate-700 hover:bg-slate-200">Modifier</a>
                                    <form action="{{ route('admin.lignes-ventes.destroy', $ligneVente) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-md border border-red-200 bg-red-50 px-3 py-2 text-xs text-red-700 hover:bg-red-100" onclick="return confirm('Supprimer cette ligne de vente ?')">Supprimer</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-10 text-center text-sm text-slate-500">Aucune ligne de vente enregistrée.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
