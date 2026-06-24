@extends('layouts.app')
@section('title','Nouveau fournisseur')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('fournisseurs.index') }}">Fournisseurs</a></li>
    <li class="breadcrumb-item active">Nouveau</li>
@endsection
@section('content')
<div class="row justify-content-center"><div class="col-lg-7">
<div class="card">
    <div class="card-header"><i class="bi bi-truck me-2 text-primary"></i>Ajouter un fournisseur</div>
    <div class="card-body">
        <form method="POST" action="{{ route('fournisseurs.store') }}">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Nom <span class="text-danger">*</span></label>
                <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror"
                       value="{{ old('nom') }}">
                @error('nom')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Téléphone</label>
                <input type="text" name="telephone" class="form-control" value="{{ old('telephone') }}">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email') }}">
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Adresse</label>
                <input type="text" name="adresse" class="form-control" value="{{ old('adresse') }}">
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Produits associés</label>
                <div class="row g-2" style="max-height:200px;overflow-y:auto;border:1px solid #e2e8f0;border-radius:8px;padding:.75rem">
                    @foreach($products as $p)
                    <div class="col-md-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="products[]"
                                   value="{{ $p->id }}" id="fp{{ $p->id }}"
                                   {{ in_array($p->id, old('products',[])) ? 'checked' : '' }}>
                            <label class="form-check-label" for="fp{{ $p->id }}" style="font-size:.83rem">
                                {{ $p->nom }}
                            </label>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        <hr class="my-3">
        <div class="d-flex gap-2">
            <button class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Enregistrer</button>
            <a href="{{ route('fournisseurs.index') }}" class="btn btn-secondary">Annuler</a>
        </div>
        </form>
    </div>
</div>
</div></div>
@endsection
