@extends('layouts.app')
@section('title', 'Produits')
@section('breadcrumb')
    <li class="breadcrumb-item active">Produits</li>
@endsection

@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
    <h4 class="fw-bold mb-0"><i class="bi bi-box-seam me-2 text-primary"></i>Produits</h4>
    <a href="{{ route('produits.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Nouveau produit
    </a>
</div>

{{-- Filtres --}}
<div class="card mb-3">
    <div class="card-body py-2">
        <form class="row g-2 align-items-end" method="GET">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Nom, code-barre…" value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="categorie_id" class="form-select form-select-sm">
                    <option value="">Toutes catégories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('categorie_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->nom }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="actif" class="form-select form-select-sm">
                    <option value="">Tous</option>
                    <option value="1" {{ request('actif') === '1' ? 'selected' : '' }}>Actifs</option>
                    <option value="0" {{ request('actif') === '0' ? 'selected' : '' }}>Inactifs</option>
                </select>
            </div>
            <div class="col-md-auto">
                <button class="btn btn-primary btn-sm"><i class="bi bi-search me-1"></i>Filtrer</button>
                <a href="{{ route('produits.index') }}" class="btn btn-secondary btn-sm ms-1">
                    <i class="bi bi-x-lg"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Produit</th>
                    <th>Catégorie</th>
                    <th>Code-barre</th>
                    <th>Prix Achat</th>
                    <th>Prix Vente</th>
                    <th>Stock</th>
                    <th>Statut</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse($products as $product)
                <tr>
                    <td class="text-muted" style="font-size:.75rem">{{ $product->id }}</td>
                    <td class="fw-semibold">{{ $product->nom }}</td>
                    <td>
                        <span class="badge bg-light text-dark border">
                            {{ $product->categorie->nom ?? '—' }}
                        </span>
                    </td>
                    <td><code style="font-size:.78rem">{{ $product->code_barre ?? '—' }}</code></td>
                    <td>{{ number_format($product->prix_achat, 0, ',', ' ') }} F</td>
                    <td class="text-primary fw-semibold">
                        {{ number_format($product->prix_vente, 0, ',', ' ') }} F
                    </td>
                    <td>
                        @if($product->quantite_stock == 0)
                            <span class="badge badge-stock-out">Rupture</span>
                        @elseif($product->quantite_stock <= 5)
                            <span class="badge badge-stock-low">
                                {{ $product->quantite_stock }} {{ $product->unite }}
                            </span>
                        @else
                            <span class="badge badge-stock-ok">
                                {{ $product->quantite_stock }} {{ $product->unite }}
                            </span>
                        @endif
                    </td>
                    <td>
                        @if($product->actif)
                            <span class="badge bg-success">Actif</span>
                        @else
                            <span class="badge bg-secondary">Inactif</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('produits.show', $product) }}" class="btn btn-outline-secondary" title="Voir">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('produits.edit', $product) }}" class="btn btn-outline-primary" title="Modifier">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST" action="{{ route('produits.toggle-actif', $product) }}" class="d-inline">
                                @csrf @method('PATCH')
                                <button class="btn btn-outline-{{ $product->actif ? 'warning' : 'success' }}"
                                        title="{{ $product->actif ? 'Désactiver' : 'Activer' }}">
                                    <i class="bi bi-{{ $product->actif ? 'toggle-on' : 'toggle-off' }}"></i>
                                </button>
                            </form>
                            <form method="POST" action="{{ route('produits.destroy', $product) }}">
    @csrf
    @method('DELETE')

    <button type="submit" style="background:red;color:white;padding:5px">
        SUPPRIMER
    </button>
</form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center text-muted py-5">
                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>Aucun produit trouvé.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white d-flex align-items-center justify-content-between py-2">
        <small class="text-muted">{{ $products->total() }} produit(s)</small>
        {{ $products->links() }}
    </div>
</div>
@endsection
