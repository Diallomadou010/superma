@extends('layouts.app')
@section('title', $categorie->nom)
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('categories.index') }}">Catégories</a></li>
    <li class="breadcrumb-item active">{{ $categorie->nom }}</li>
@endsection
@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-tag me-2"></i>{{ $categorie->nom }}</span>
        <a href="{{ route('categories.edit', $categorie) }}" class="btn btn-sm btn-primary">
            <i class="bi bi-pencil me-1"></i>Modifier
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr>
                <th>Produit</th><th>Prix achat</th><th>Prix vente</th><th>Stock</th><th>Statut</th>
            </tr></thead>
            <tbody>
            @forelse($products as $p)
                <tr>
                    <td>
                        <a href="{{ route('produits.show', $p) }}" class="text-decoration-none fw-semibold">
                            {{ $p->nom }}
                        </a>
                    </td>
                    <td>{{ number_format($p->prix_achat,0,',',' ') }} F</td>
                    <td class="text-primary">{{ number_format($p->prix_vente,0,',',' ') }} F</td>
                    <td>{{ $p->quantite_stock }} {{ $p->unite }}</td>
                    <td>
                        <span class="badge bg-{{ $p->actif ? 'success' : 'secondary' }}">
                            {{ $p->actif ? 'Actif' : 'Inactif' }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center py-4 text-muted">Aucun produit dans cette catégorie.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $products->links() }}</div>
</div>
@endsection
