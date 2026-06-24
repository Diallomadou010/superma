@extends('layouts.app')
@section('title','Nouvelle catégorie')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('categories.index') }}">Catégories</a></li>
    <li class="breadcrumb-item active">Nouvelle</li>
@endsection
@section('content')
<div class="row justify-content-center"><div class="col-md-5">
<div class="card">
    <div class="card-header"><i class="bi bi-plus-circle me-2 text-primary"></i>Ajouter une catégorie</div>
    <div class="card-body">
        <form method="POST" action="{{ route('categories.store') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-semibold">Nom <span class="text-danger">*</span></label>
            <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror"
                   value="{{ old('nom') }}" autofocus placeholder="Ex : Produits laitiers">
            @error('nom')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Enregistrer</button>
            <a href="{{ route('categories.index') }}" class="btn btn-secondary">Annuler</a>
        </div>
        </form>
    </div>
</div>
</div></div>
@endsection
