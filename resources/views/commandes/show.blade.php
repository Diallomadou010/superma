@extends('layouts.app')
@section('title', 'Commande #'.str_pad($commande->id,4,'0',STR_PAD_LEFT))
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('commandes.index') }}">Commandes</a></li>
    <li class="breadcrumb-item active">#{{ str_pad($commande->id,4,'0',STR_PAD_LEFT) }}</li>
@endsection

@section('content')
<div class="row g-3">

    {{-- ── Colonne gauche : infos ── --}}
    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-info-circle me-2"></i>Détails</span>
                <span class="badge bg-{{ $commande->statut==='payé'?'success':($commande->statut==='partiel'?'warning text-dark':'danger') }} fs-6">
                    {{ $commande->statut }}
                </span>
            </div>
            <div class="card-body">
                <dl class="row mb-0" style="font-size:.875rem">
                    <dt class="col-5 text-muted">Référence</dt>
                    <dd class="col-7"><code>#{{ str_pad($commande->id,4,'0',STR_PAD_LEFT) }}</code></dd>

                    <dt class="col-5 text-muted">Type</dt>
                    <dd class="col-7">
                        <span class="badge bg-{{ $commande->type==='vente'?'primary':'success' }}">
                            {{ ucfirst($commande->type) }}
                        </span>
                    </dd>

                    <dt class="col-5 text-muted">Date</dt>
                    <dd class="col-7">{{ $commande->created_at->format('d/m/Y H:i') }}</dd>

                    <dt class="col-5 text-muted">Caissier</dt>
                    <dd class="col-7">{{ $commande->user->name ?? '—' }}</dd>

                    @if($commande->type === 'vente')
                    <dt class="col-5 text-muted">Client</dt>
                    <dd class="col-7">
                        @if($commande->client)
                            <a href="{{ route('clients.show', $commande->client) }}" class="text-decoration-none">
                                {{ $commande->client->nom }}
                            </a>
                        @else
                            <span class="text-muted">Anonyme</span>
                        @endif
                    </dd>
                    @else
                    <dt class="col-5 text-muted">Fournisseur</dt>
                    <dd class="col-7">{{ $commande->fournisseur->nom ?? '—' }}</dd>
                    @endif

                    <dt class="col-5 text-muted">Total</dt>
                    <dd class="col-7 fw-bold text-primary fs-6">
                        {{ number_format($commande->total,0,',',' ') }} FCFA
                    </dd>

                    <dt class="col-5 text-muted">Montant payé</dt>
                    <dd class="col-7 text-success fw-semibold">
                        {{ number_format($commande->montant_paye,0,',',' ') }} FCFA
                    </dd>

                    @if($commande->reste > 0)
                    <dt class="col-5 text-muted">Reste dû</dt>
                    <dd class="col-7 text-danger fw-bold">
                        {{ number_format($commande->reste,0,',',' ') }} FCFA
                    </dd>
                    @endif

                    @if($commande->note)
                    <dt class="col-5 text-muted">Note</dt>
                    <dd class="col-7">{{ $commande->note }}</dd>
                    @endif
                </dl>
            </div>
        </div>

        {{-- Mise à jour statut --}}
        <div class="card">
            <div class="card-header"><i class="bi bi-pencil-square me-2"></i>Mise à jour paiement</div>
            <div class="card-body">
                <form method="POST" action="{{ route('commandes.update', $commande) }}">
                @csrf @method('PUT')
                <div class="mb-2">
                    <label class="form-label fw-semibold" style="font-size:.82rem">Montant payé (FCFA)</label>
                    <input type="number" name="montant_paye" class="form-control form-control-sm"
                           value="{{ $commande->montant_paye }}" min="0" max="{{ $commande->total }}" step="1">
                </div>
                <div class="mb-2">
                    <label class="form-label fw-semibold" style="font-size:.82rem">Statut</label>
                    <select name="statut" class="form-select form-select-sm">
                        <option value="payé"    {{ $commande->statut==='payé'    ? 'selected':'' }}>Payé</option>
                        <option value="partiel" {{ $commande->statut==='partiel' ? 'selected':'' }}>Partiel</option>
                        <option value="impayé"  {{ $commande->statut==='impayé'  ? 'selected':'' }}>Impayé</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold" style="font-size:.82rem">Note</label>
                    <textarea name="note" class="form-control form-control-sm" rows="2">{{ $commande->note }}</textarea>
                </div>
                <button class="btn btn-primary btn-sm w-100">
                    <i class="bi bi-check-lg me-1"></i>Mettre à jour
                </button>
                </form>
            </div>
        </div>
    </div>

    {{-- ── Colonne droite : lignes + actions ── --}}
    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-list-ul me-2"></i>Articles ({{ $commande->products->count() }})</span>
                <a href="{{ route('commandes.ticket', $commande) }}"
                   class="btn btn-sm btn-outline-info" target="_blank">
                    <i class="bi bi-printer me-1"></i>Imprimer ticket PDF
                </a>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Produit</th>
                            <th class="text-center">Quantité</th>
                            <th class="text-end">Prix unit.</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($commande->products as $p)
                        <tr>
                            <td>
                                <a href="{{ route('produits.show', $p) }}" class="text-decoration-none fw-semibold">
                                    {{ $p->nom }}
                                </a>
                                <br>
                                <small class="text-muted">{{ $p->categorie->nom ?? '' }}</small>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-light text-dark border">
                                    {{ $p->pivot->quantite }} {{ $p->unite }}
                                </span>
                            </td>
                            <td class="text-end">{{ number_format($p->pivot->prix_unitaire,0,',',' ') }} F</td>
                            <td class="text-end fw-semibold text-primary">
                                {{ number_format($p->pivot->prix_total,0,',',' ') }} F
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="table-light">
                            <td colspan="3" class="text-end fw-bold">TOTAL</td>
                            <td class="text-end fw-bold text-primary fs-5">
                                {{ number_format($commande->total,0,',',' ') }} FCFA
                            </td>
                        </tr>
                        @if($commande->montant_paye < $commande->total)
                        <tr>
                            <td colspan="3" class="text-end text-success">Montant payé</td>
                            <td class="text-end text-success fw-semibold">
                                {{ number_format($commande->montant_paye,0,',',' ') }} FCFA
                            </td>
                        </tr>
                        <tr>
                            <td colspan="3" class="text-end text-danger">Reste dû</td>
                            <td class="text-end text-danger fw-bold">
                                {{ number_format($commande->reste,0,',',' ') }} FCFA
                            </td>
                        </tr>
                        @endif
                    </tfoot>
                </table>
            </div>
        </div>

        {{-- Danger zone --}}
        <div class="card border-danger">
            <div class="card-body py-2 d-flex align-items-center justify-content-between">
                <div>
                    <strong class="text-danger">Zone dangereuse</strong>
                    <small class="d-block text-muted">Annuler cette commande restaurera le stock.</small>
                </div>
                <form method="POST" action="{{ route('commandes.destroy', $commande) }}"
                      onsubmit="return confirm('Annuler définitivement cette commande ?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">
                        <i class="bi bi-x-circle me-1"></i>Annuler la commande
                    </button>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection
