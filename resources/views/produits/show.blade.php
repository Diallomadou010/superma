@extends('layouts.app')

@section('title', $produit->nom)

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8">

    <div class="mb-6">
        <a href="{{ route('produits.index') }}" class="text-blue-600 hover:text-blue-700 font-semibold">← Retour</a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- FICHE PRODUIT --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 bg-blue-50 border-b border-blue-200 rounded-t-lg flex justify-between items-center">
                    <h2 class="text-xl font-bold text-gray-900">📦 Fiche produit</h2>
                    @if($produit->actif)
                        <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm font-semibold">✓ Actif</span>
                    @else
                        <span class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-sm font-semibold">Inactif</span>
                    @endif
                </div>

                <div class="p-6 space-y-3">
                    <div>
                        <div class="text-xs font-semibold text-gray-500 uppercase">Catégorie</div>
                        <div class="text-lg font-semibold text-gray-900">{{ $produit->categorie->nom ?? '—' }}</div>
                    </div>

                    <div>
                        <div class="text-xs font-semibold text-gray-500 uppercase">Code-barre</div>
                        <code class="text-lg font-semibold text-gray-900 bg-gray-100 px-2 py-1 rounded">
                            {{ $produit->code_barre ?? '—' }}
                        </code>
                    </div>

                    <div>
                        <div class="text-xs font-semibold text-gray-500 uppercase">Unité</div>
                        <div class="text-lg font-semibold text-gray-900">{{ $produit->unite }}</div>
                    </div>

                    <hr class="my-4">

                    <div>
                        <div class="text-xs font-semibold text-gray-500 uppercase">Prix d'achat</div>
                        <div class="text-lg font-semibold text-gray-900">
                            {{ number_format($produit->prix_achat, 0, ',', ' ') }} F
                        </div>
                    </div>

                    <div>
                        <div class="text-xs font-semibold text-gray-500 uppercase">Prix de vente</div>
                        <div class="text-2xl font-bold text-green-600">
                            {{ number_format($produit->prix_vente, 0, ',', ' ') }} F
                        </div>
                    </div>

                    <div>
                        <div class="text-xs font-semibold text-gray-500 uppercase">Marge</div>
                        <div class="text-lg font-semibold text-blue-600">
                            {{ number_format($produit->prix_vente - $produit->prix_achat, 0, ',', ' ') }} F
                        </div>
                    </div>

                    <hr class="my-4">

                    <div>
                        <div class="text-xs font-semibold text-gray-500 uppercase">Stock</div>
                        @if($produit->quantite_stock == 0)
                            <span class="inline-block px-3 py-1 bg-red-100 text-red-700 rounded-full text-sm font-semibold">
                                ⚠️ Rupture
                            </span>
                        @elseif($produit->quantite_stock <= 5)
                            <span class="inline-block px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full text-sm font-semibold">
                                {{ $produit->quantite_stock }} {{ $produit->unite }}
                            </span>
                        @else
                            <span class="inline-block px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm font-semibold">
                                ✓ {{ $produit->quantite_stock }} {{ $produit->unite }}
                            </span>
                        @endif
                    </div>

                    {{-- Fournisseurs --}}
                    @if($produit->fournisseurs->isNotEmpty())
                        <hr class="my-4">
                        <div>
                            <div class="text-xs font-semibold text-gray-500 uppercase mb-2">Fournisseurs</div>
                            <div class="flex flex-wrap gap-2">
                                @foreach($produit->fournisseurs as $f)
                                    <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded text-xs font-semibold">
                                        {{ $f->nom }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 rounded-b-lg flex gap-2">
                    <a href="{{ route('produits.edit', $produit) }}"
                       class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-semibold text-center">
                        ✏️ Modifier
                    </a>
                    <form method="POST" action="{{ route('produits.toggle-actif', $produit) }}" class="flex-1">
                        @csrf @method('PATCH')
                        <button class="w-full px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 font-semibold">
                            {{ $produit->actif ? '🔴 Désactiver' : '🟢 Activer' }}
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- TRANSACTIONS --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 bg-gray-50 border-b border-gray-200 rounded-t-lg">
                    <h2 class="text-xl font-bold text-gray-900">📋 Informations supplémentaires</h2>
                </div>

                <div class="p-6 space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="p-4 bg-blue-50 rounded-lg">
                            <div class="text-xs font-semibold text-gray-600">ID Produit</div>
                            <div class="text-2xl font-bold text-blue-600">#{{ $produit->id }}</div>
                        </div>
                        <div class="p-4 bg-green-50 rounded-lg">
                            <div class="text-xs font-semibold text-gray-600">Créé le</div>
                            <div class="text-lg font-semibold text-gray-900">
                                {{ $produit->created_at?->format('d/m/Y') ?? '—' }}
                            </div>
                        </div>
                    </div>

                    <div class="p-4 bg-gray-50 rounded-lg">
                        <div class="text-sm font-semibold text-gray-700 mb-2">📝 Nom complet</div>
                        <div class="text-gray-900 font-semibold">{{ $produit->nom }}</div>
                    </div>

                    <div class="p-4 border-2 border-gray-200 rounded-lg">
                        <div class="text-sm font-semibold text-gray-700 mb-2">Profitabilité</div>
                        <div class="grid grid-cols-3 gap-2 text-center">
                            <div>
                                <div class="text-xs text-gray-600">Coût achat</div>
                                <div class="text-lg font-bold text-gray-900">
                                    {{ $produit->prix_achat > 0 ? ((($produit->prix_vente - $produit->prix_achat) / $produit->prix_achat * 100)|round(1)) : 0 }}%
                                </div>
                            </div>
                            <div>
                                <div class="text-xs text-gray-600">Marge brute</div>
                                <div class="text-lg font-bold text-green-600">
                                    {{ number_format($produit->prix_vente - $produit->prix_achat, 0) }} F
                                </div>
                            </div>
                            <div>
                                <div class="text-xs text-gray-600">Rentabilité</div>
                                <div class="text-lg font-bold text-blue-600">
                                    {{ $produit->prix_achat > 0 ? ((($produit->prix_vente - $produit->prix_achat) / $produit->prix_achat * 100)|round(1)) : 0 }}%
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection

                        <th>Qté</th>
                        <th>Prix unit.</th>
                        <th>Total</th>
                    </tr></thead>
                    <tbody>
                    @forelse($historique as $cmd)
                        <tr>
                            <td>{{ $cmd->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                @if($cmd->type === 'vente')
                                    <span class="badge bg-primary">Vente</span>
                                @else
                                    <span class="badge bg-success">Achat</span>
                                @endif
                            </td>
                            <td>{{ $cmd->pivot->quantite }}</td>
                            <td>{{ number_format($cmd->pivot->prix_unitaire, 0, ',', ' ') }} F</td>
                            <td>{{ number_format($cmd->pivot->prix_total, 0, ',', ' ') }} F</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Aucune transaction</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
