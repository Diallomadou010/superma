@extends('layouts.app')
@section('title','Fournisseurs')
@section('breadcrumb')
    <li class="breadcrumb-item active">Fournisseurs</li>
@endsection
@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
    <h4 class="fw-bold mb-0"><i class="bi bi-truck me-2 text-primary"></i>Fournisseurs</h4>
    <a href="{{ route('fournisseurs.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Nouveau fournisseur
    </a>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr>
                <th>#</th><th>Nom</th><th>Téléphone</th><th>Email</th><th>Produits</th>
                <th class="text-end">Actions</th>
            </tr></thead>
            <tbody>
            @forelse($fournisseurs as $f)
                <tr>
                      <td class="text-end">
    <div class="btn-group btn-group-sm">
        <a href="{{ route('fournisseurs.show', $f) }}"
           class="btn btn-outline-secondary">
            Voir
        </a>

        <a href="{{ route('fournisseurs.edit', $f) }}"
           class="btn btn-primary">
            Modifier
        </a>

        <form method="POST"
              action="{{ route('fournisseurs.destroy', $f) }}"
              class="d-inline"
              onsubmit="return confirm('Supprimer ce fournisseur ?')">
            @csrf
            @method('DELETE')

            <button class="btn btn-danger">
                Supprimer
            </button>
        </form>
    </div>
</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center py-5 text-muted">
                    <i class="bi bi-inbox fs-2 d-block mb-2"></i>Aucun fournisseur.
                </td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $fournisseurs->links() }}</div>
</div>
@endsection
