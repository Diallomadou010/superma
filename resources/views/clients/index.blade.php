@extends('layouts.app')

@section('title','Clients')

@section('breadcrumb')
    <li class="breadcrumb-item active">Clients</li>
@endsection

@section('content')

<div class="d-flex align-items-center justify-content-between mb-3">
    <h4 class="fw-bold mb-0">
        <i class="bi bi-people me-2 text-primary"></i>Clients
    </h4>

    <a href="{{ route('clients.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Nouveau client
    </a>
</div>

<div class="card mb-3">
    <div class="card-body py-2">
        <form class="d-flex gap-2" method="GET">
            <input type="text" name="search" class="form-control form-control-sm"
                   placeholder="Nom, tél, email…"
                   value="{{ request('search') }}"
                   style="max-width:280px">

            <button class="btn btn-primary btn-sm">
                <i class="bi bi-search me-1"></i>Rechercher
            </button>

            <a href="{{ route('clients.index') }}" class="btn btn-secondary btn-sm">
                <i class="bi bi-x-lg"></i>
            </a>
        </form>
    </div>
</div>

<div class="card">

    <div class="table-responsive">
        <table class="table table-hover mb-0">

            <thead>
                <tr>
                    <th>#</th>
                    <th>Nom</th>
                    <th>Téléphone</th>
                    <th>Email</th>
                    <th>Crédit dû</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>

            <tbody>

            @forelse($clients as $client)

                <tr>

                    <td class="text-muted" style="font-size:.75rem">
                        {{ $client->id }}
                    </td>

                    <td class="fw-semibold">
                        {{ $client->nom }}
                    </td>

                    <td>
                        {{ $client->telephone ?? '—' }}
                    </td>

                    <td>
                        {{ $client->email ?? '—' }}
                    </td>

                    <td>
                        @if($client->credit > 0)
                            <span class="badge bg-danger">
                                {{ number_format($client->credit,0,',',' ') }} F
                            </span>
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>

                    {{-- ACTIONS --}}
                    <td class="text-end">

                        <div class="btn-group btn-group-sm">

                            {{-- Voir --}}
                            <a href="{{ route('clients.show', $client) }}"
                               class="btn btn-outline-secondary">
                                <i class="bi bi-eye"></i>
                            </a>

                            {{-- Modifier --}}
                            <a href="{{ route('clients.edit', $client) }}"
                               class="btn btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>

                            {{-- Remboursement rapide --}}
                            @if($client->credit > 0)
                                <button type="button"
                                        class="btn btn-outline-success"
                                        onclick="document.getElementById('pay-{{ $client->id }}').classList.toggle('d-none')">
                                    <i class="bi bi-cash"></i>
                                </button>
                            @endif

                            {{-- Supprimer --}}
                            <form method="POST"
      action="{{ route('clients.destroy', $client) }}"
      onsubmit="return confirm('Supprimer ?')">

    @csrf
    @method('DELETE')

    <button type="submit" class="btn btn-danger btn-sm">
        SUPPRIMER
    </button>

</form>

                        </div>

                        {{-- FORM REMBOURSEMENT --}}
                        @if($client->credit > 0)

                            <form id="pay-{{ $client->id }}"
                                  method="POST"
                                  action="{{ route('clients.remboursement', $client) }}"
                                  class="mt-2 d-none">

                                @csrf

                                <div class="input-group input-group-sm mt-1">

                                    <input type="number"
                                           name="montant"
                                           class="form-control"
                                           placeholder="Montant"
                                           min="1"
                                           max="{{ $client->credit }}"
                                           required>

                                    <button class="btn btn-success">
                                        OK
                                    </button>

                                </div>

                            </form>

                        @endif

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                        Aucun client.
                    </td>
                </tr>

            @endforelse

            </tbody>

        </table>
    </div>

    <div class="card-footer bg-white d-flex justify-content-between align-items-center py-2">
        <small class="text-muted">{{ $clients->total() }} client(s)</small>
        {{ $clients->links() }}
    </div>

</div>

@endsection
