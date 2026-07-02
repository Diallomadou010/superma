@extends('admin.layout')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-slate-900">Produits</h1>
                <p class="text-sm text-slate-600">Gérez le catalogue de produits de la superette.</p>
            </div>
            <a href="{{ route('admin.produits.create') }}" class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800">Nouveau produit</a>
        </div>

        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full min-w-full divide-y divide-slate-200 text-left text-sm text-slate-700">
                <thead class="bg-slate-50 text-slate-500">
                    <tr>
                        <th class="px-6 py-4">Référence</th>
                        <th class="px-6 py-4">Nom</th>
                        <th class="px-6 py-4">Catégorie</th>
                        <th class="px-6 py-4">Fournisseur</th>
                        <th class="px-6 py-4">Stock</th>
                        <th class="px-6 py-4">Prix</th>
                        <th class="px-6 py-4">Expiration</th>
                        <th class="px-6 py-4">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($produits as $produit)
                        @php
                            $daysUntilExpiry = $produit->date_expiration ? (int)\Carbon\Carbon::now()->diffInDays($produit->date_expiration, false) : null;
                            $isExpired = $daysUntilExpiry !== null && $daysUntilExpiry < 0;
                            $isExpiringSoon = $daysUntilExpiry !== null && $daysUntilExpiry >= 0 && $daysUntilExpiry <= 7;
                        @endphp
                        <tr>
                            <td class="px-6 py-4 font-medium text-slate-900">{{ $produit->reference }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $produit->nom }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $produit->categorie?->nom ?? '—' }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $produit->fournisseur?->nom ?? '—' }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $produit->stock }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ number_format($produit->prix_vente, 2, ',', ' ') }} €</td>
                            <td class="px-6 py-4">
                                @if ($produit->date_expiration)
                                    @if ($isExpired)
                                        <span class="inline-flex items-center rounded-full bg-red-100 px-3 py-1 text-xs font-medium text-red-700">
                                            ✕ Expiré
                                        </span>
                                    @elseif ($isExpiringSoon)
                                        <span class="inline-flex items-center rounded-full bg-orange-100 px-3 py-1 text-xs font-medium text-orange-700">
                                            ⚠ {{ $daysUntilExpiry }} jour(s)
                                        </span>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                            ✓ {{ $produit->date_expiration->format('d/m/Y') }}
                                        </span>
                                    @endif
                                @else
                                    <span class="text-slate-400">—</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap gap-2">
                                    <a href="{{ route('admin.produits.edit', $produit) }}" class="rounded-md border border-slate-200 bg-slate-100 px-3 py-2 text-sm text-slate-700 hover:bg-slate-200">Modifier</a>
                                    <form action="{{ route('admin.produits.destroy', $produit) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-md border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-700 hover:bg-red-100">Supprimer</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center text-slate-500">Aucun produit trouvé.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
