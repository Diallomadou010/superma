@extends('layouts.app')
@section('title', $produit->nom)
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('produits.index') }}">Produits</a></li>
    <li class="breadcrumb-item active">{{ $produit->nom }}</li>
@endsection

@section('content')
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Fiche produit</span>
                @if($produit->actif)
                    <span class="badge bg-success">Actif</span>
                @else
                    <span class="badge bg-secondary">Inactif</span>
                @endif
            </div>
            <div class="card-body">
                <dl class="row mb-0" style="font-size:.875rem">
                    <dt class="col-5 text-muted">Catégorie</dt>
                    <dd class="col-7">{{ $produit->categorie->nom ?? '—' }}</dd>
                    <dt class="col-5 text-muted">Code-barre</dt>
                    <dd class="col-7"><code>{{ $produit->code_barre ?? '—' }}</code></dd>
                    <dt class="col-5 text-muted">Unité</dt>
                    <dd class="col-7">{{ $produit->unite }}</dd>
                    <dt class="col-5 text-muted">Prix achat</dt>
                    <dd class="col-7">{{ number_format($produit->prix_achat,0,',',' ') }} FCFA</dd>
                    <dt class="col-5 text-muted">Prix vente</dt>
                    <dd class="col-7 text-primary fw-bold">{{ number_format($produit->prix_vente,0,',',' ') }} FCFA</dd>
                    <dt class="col-5 text-muted">Marge</dt>
                    <dd class="col-7 text-success">
                        {{ number_format($produit->prix_vente - $produit->prix_achat, 0, ',', ' ') }} FCFA
                    </dd>
                    <dt class="col-5 text-muted">Stock</dt>
                    <dd class="col-7">
                        @if($produit->quantite_stock == 0)
                            <span class="badge badge-stock-out">Rupture</span>
                        @elseif($produit->quantite_stock <= 5)
                            <span class="badge badge-stock-low">{{ $produit->quantite_stock }} {{ $produit->unite }}</span>
                        @else
                            <span class="badge badge-stock-ok">{{ $produit->quantite_stock }} {{ $produit->unite }}</span>
                        @endif
                    </dd>
                </dl>

                @if($produit->fournisseurs->isNotEmpty())
                <hr>
                <p class="fw-semibold mb-1" style="font-size:.8rem">Fournisseurs</p>
                @foreach($produit->fournisseurs as $f)
                    <span class="badge bg-light text-dark border me-1">{{ $f->nom }}</span>
                @endforeach
                @endif
            </div>
            <div class="card-footer bg-white d-flex gap-2">
                <a href="{{ route('produits.edit', $produit) }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-pencil me-1"></i>Modifier
                </a>
                <form method="POST" action="{{ route('produits.toggle-actif', $produit) }}">
                    @csrf @method('PATCH')
                    <button class="btn btn-sm btn-outline-{{ $produit->actif ? 'warning' : 'success' }}">
                        <i class="bi bi-toggle-{{ $produit->actif ? 'on' : 'off' }} me-1"></i>
                        {{ $produit->actif ? 'Désactiver' : 'Activer' }}
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-clock-history me-2"></i>Dernières transactions
            </div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead><tr>
                        <th>Date</th>
                        <th>Type</th>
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
