@extends('layouts.app')

@section('title', $client->nom)

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('clients.index') }}">Clients</a>
    </li>
    <li class="breadcrumb-item active">{{ $client->nom }}</li>
@endsection

@section('content')
<div class="row g-3">

    <div class="col-md-4">
        <div class="card">

            <div class="card-header">
                <i class="bi bi-person me-2"></i>Informations
            </div>

            <div class="card-body">

                <dl class="row mb-0" style="font-size:.875rem">

                    <dt class="col-5 text-muted">Nom</dt>
                    <dd class="col-7 fw-semibold">{{ $client->nom }}</dd>

                    <dt class="col-5 text-muted">Téléphone</dt>
                    <dd class="col-7">{{ $client->telephone ?? '—' }}</dd>

                    <dt class="col-5 text-muted">Email</dt>
                    <dd class="col-7">{{ $client->email ?? '—' }}</dd>

                    <dt class="col-5 text-muted">Adresse</dt>
                    <dd class="col-7">{{ $client->adresse ?? '—' }}</dd>

                    <dt class="col-5 text-muted">Crédit dû</dt>
                    <dd class="col-7">
                        @if($client->credit > 0)
                            <span class="badge bg-danger fs-6">
                                {{ number_format($client->credit, 0, ',', ' ') }} FCFA
                            </span>
                        @else
                            <span class="text-success fw-semibold">
                                Aucun crédit
                            </span>
                        @endif
                    </dd>

                </dl>

                <div class="mt-3">
                    <a href="{{ route('clients.edit', $client) }}"
                       class="btn btn-primary btn-sm">
                        <i class="bi bi-pencil me-1"></i>
                        Modifier la dette
                    </a>
                </div>

            </div>

            @if($client->credit > 0)
                <div class="card-footer bg-white">

                    <p class="fw-semibold mb-2">
                        Encaisser un remboursement
                    </p>

                    <form method="POST"
                          action="{{ route('clients.remboursement', $client) }}">

                        @csrf

                        <div class="input-group">

                            <input
                                type="number"
                                name="montant"
                                class="form-control"
                                min="1"
                                max="{{ $client->credit }}"
                                step="1"
                                placeholder="Montant (FCFA)"
                                required
                            >

                            <button type="submit"
                                    class="btn btn-success">
                                <i class="bi bi-cash me-1"></i>
                                Encaisser
                            </button>

                        </div>

                    </form>

                </div>
            @endif

        </div>
    </div>

    <div class="col-md-8">
        {{-- Garde ici ton historique des achats actuel --}}
    </div>

</div>
@endsection
