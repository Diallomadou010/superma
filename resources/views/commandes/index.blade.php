@extends('layouts.app')
@section('title','Commandes')
@section('breadcrumb')
    <li class="breadcrumb-item active">Commandes</li>
@endsection
@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
    <h4 class="fw-bold mb-0">
        <i class="bi bi-{{ request('type')==='achat' ? 'bag-check' : 'cart-check' }} me-2 text-primary"></i>
        {{ request('type') === 'achat' ? 'Achats / Approvisionnements' : 'Ventes' }}
    </h4>
    <a href="{{ route('commandes.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Nouvelle {{ request('type')==='achat' ? 'commande' : 'vente' }}
    </a>
</div>

{{-- Filtres --}}
<div class="card mb-3">
    <div class="card-body py-2">
        <form class="row g-2 align-items-end" method="GET">
            <div class="col-auto">
                <select name="type" class="form-select form-select-sm">
                    <option value="">Tous types</option>
                    <option value="vente"  {{ request('type')==='vente'  ? 'selected':'' }}>Vente</option>
                    <option value="achat"  {{ request('type')==='achat'  ? 'selected':'' }}>Achat</option>
                </select>
            </div>
            <div class="col-auto">
                <select name="statut" class="form-select form-select-sm">
                    <option value="">Tous statuts</option>
                    <option value="payé"   {{ request('statut')==='payé'   ? 'selected':'' }}>Payé</option>
                    <option value="partiel"{{ request('statut')==='partiel'? 'selected':'' }}>Partiel</option>
                    <option value="impayé" {{ request('statut')==='impayé' ? 'selected':'' }}>Impayé</option>
                </select>
            </div>
            <div class="col-auto">
                <input type="date" name="date_debut" class="form-control form-control-sm"
                       value="{{ request('date_debut') }}">
            </div>
            <div class="col-auto">
                <input type="date" name="date_fin" class="form-control form-control-sm"
                       value="{{ request('date_fin') }}">
            </div>
            <div class="col-auto">
                <button class="btn btn-primary btn-sm"><i class="bi bi-funnel me-1"></i>Filtrer</button>
                <a href="{{ route('commandes.index') }}" class="btn btn-secondary btn-sm ms-1">
                    <i class="bi bi-x-lg"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr>
                <th>Réf.</th><th>Date</th><th>Type</th><th>Client / Fourn.</th>
                <th>Total</th><th>Payé</th><th>Reste</th><th>Statut</th>
                <th class="text-end">Actions</th>
            </tr></thead>
            <tbody>
            @forelse($commandes as $cmd)
                <tr>
                    <td><code>#{{ str_pad($cmd->id,4,'0',STR_PAD_LEFT) }}</code></td>
                    <td>{{ $cmd->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        <span class="badge bg-{{ $cmd->type==='vente' ? 'primary' : 'success' }}">
                            {{ ucfirst($cmd->type) }}
                        </span>
                    </td>
                    <td>
                        @if($cmd->type==='vente' && $cmd->client)
                            <a href="{{ route('clients.show', $cmd->client) }}" class="text-decoration-none">
                                {{ $cmd->client->nom }}
                            </a>
                        @elseif($cmd->fournisseur)
                            {{ $cmd->fournisseur->nom }}
                        @else
                            <span class="text-muted">Anonyme</span>
                        @endif
                    </td>
                    <td class="fw-semibold">{{ number_format($cmd->total,0,',',' ') }} F</td>
                    <td class="text-success">{{ number_format($cmd->montant_paye,0,',',' ') }} F</td>
                    <td class="{{ $cmd->reste>0?'text-danger fw-semibold':'text-muted' }}">
                        {{ $cmd->reste>0 ? number_format($cmd->reste,0,',',' ').' F' : '—' }}
                    </td>
                    <td>
                        <span class="badge bg-{{ $cmd->statut==='payé'?'success':($cmd->statut==='partiel'?'warning text-dark':'danger') }}">
                            {{ $cmd->statut }}
                        </span>
                    </td>
                    <td class="text-end">
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('commandes.show', $cmd) }}" class="btn btn-outline-secondary" title="Détail">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('commandes.ticket', $cmd) }}" class="btn btn-outline-info"
                               title="Ticket PDF" target="_blank">
                                <i class="bi bi-printer"></i>
                            </a>
                            <form method="POST" action="{{ route('commandes.destroy', $cmd) }}" class="d-inline"
                                  onsubmit="return confirm('Annuler cette commande et restaurer le stock ?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-outline-danger" title="Annuler">
                                    <i class="bi bi-x-circle"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="9" class="text-center py-5 text-muted">
                    <i class="bi bi-inbox fs-2 d-block mb-2"></i>Aucune commande trouvée.
                </td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white d-flex justify-content-between align-items-center py-2">
        <small class="text-muted">{{ $commandes->total() }} commande(s)</small>
        {{ $commandes->links() }}
    </div>
</div>
@endsection
