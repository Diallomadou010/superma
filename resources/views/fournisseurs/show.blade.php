@extends('layouts.app')
@section('title', $fournisseur->nom)
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('fournisseurs.index') }}">Fournisseurs</a></li>
    <li class="breadcrumb-item active">{{ $fournisseur->nom }}</li>
@endsection
@section('content')
<div class="row g-3">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header"><i class="bi bi-truck me-2"></i>Informations</div>
            <div class="card-body">
                <dl class="row mb-0" style="font-size:.875rem">
                    <dt class="col-5 text-muted">Nom</dt>
                    <dd class="col-7 fw-semibold">{{ $fournisseur->nom }}</dd>
                    <dt class="col-5 text-muted">Téléphone</dt>
                    <dd class="col-7">{{ $fournisseur->telephone ?? '—' }}</dd>
                    <dt class="col-5 text-muted">Email</dt>
                    <dd class="col-7">{{ $fournisseur->email ?? '—' }}</dd>
                    <dt class="col-5 text-muted">Adresse</dt>
                    <dd class="col-7">{{ $fournisseur->adresse ?? '—' }}</dd>
                </dl>
                @if($fournisseur->products->isNotEmpty())
                <hr>
                <p class="fw-semibold mb-2" style="font-size:.8rem">Produits fournis</p>
                @foreach($fournisseur->products as $p)
                    <a href="{{ route('produits.show', $p) }}"
                       class="badge bg-light text-dark border text-decoration-none me-1 mb-1">
                        {{ $p->nom }}
                    </a>
                @endforeach
                @endif
            </div>
            <div class="card-footer bg-white">
                <a href="{{ route('fournisseurs.edit', $fournisseur) }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-pencil me-1"></i>Modifier
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-header"><i class="bi bi-bag-check me-2"></i>Historique des achats</div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Date</th><th>Réf.</th><th>Total</th><th>Statut</th><th></th></tr></thead>
                    <tbody>
                    @forelse($commandes as $c)
                        <tr>
                            <td>{{ $c->created_at->format('d/m/Y') }}</td>
                            <td><code>#{{ str_pad($c->id,4,'0',STR_PAD_LEFT) }}</code></td>
                            <td class="fw-semibold">{{ number_format($c->total,0,',',' ') }} F</td>
                            <td><span class="badge bg-{{ $c->statut === 'payé' ? 'success' : ($c->statut === 'partiel' ? 'warning text-dark' : 'danger') }}">{{ $c->statut }}</span></td>
                            <td><a href="{{ route('commandes.show', $c) }}" class="btn btn-xs btn-outline-secondary" style="font-size:.75rem;padding:.2rem .5rem">Voir</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center py-4 text-muted">Aucun achat enregistré.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white">{{ $commandes->links() }}</div>
        </div>
    </div>
</div>
@endsection
