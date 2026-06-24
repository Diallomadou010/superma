{{-- resources/views/categories/index.blade.php --}}
@extends('layouts.app')
@section('title','Catégories')
@section('breadcrumb')
    <li class="breadcrumb-item active">Catégories</li>
@endsection
@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
    <h4 class="fw-bold mb-0"><i class="bi bi-tags me-2 text-primary"></i>Catégories</h4>
    <a href="{{ route('categories.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Nouvelle catégorie
    </a>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr>
                <th>#</th><th>Nom</th><th>Produits</th><th class="text-end">Actions</th>
            </tr></thead>
            <tbody>
            @forelse($categories as $cat)
                <tr>
                    <td class="text-muted" style="font-size:.75rem">{{ $cat->id }}</td>
                    <td class="fw-semibold">{{ $cat->nom }}</td>
                    <td><span class="badge bg-primary">{{ $cat->products_count }}</span></td>
                    <td class="text-end">
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('categories.show', $cat) }}" class="btn btn-outline-secondary">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('categories.edit', $cat) }}" class="btn btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST" action="{{ route('categories.destroy', $cat) }}" class="d-inline"
                                  onsubmit="return confirm('Supprimer cette catégorie ?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center py-5 text-muted">
                    <i class="bi bi-inbox fs-2 d-block mb-2"></i>Aucune catégorie.
                </td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $categories->links() }}</div>
</div>
@endsection
