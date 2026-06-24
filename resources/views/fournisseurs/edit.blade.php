@extends('layouts.app')
@section('title','Modifier fournisseur')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('fournisseurs.index') }}">Fournisseurs</a></li>
    <li class="breadcrumb-item active">Modifier</li>
@endsection
@section('content')
<div class="row justify-content-center"><div class="col-lg-7">
<div class="card">
    <div class="card-header"><i class="bi bi-pencil me-2 text-primary"></i>Modifier : {{ $fournisseur->nom }}</div>
    <div class="card-body">
        <form method="POST" action="{{ route('fournisseurs.update', $fournisseur) }}">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Nom <span class="text-danger">*</span></label>
                <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror"
                       value="{{ old('nom', $fournisseur->nom) }}">
                @error('nom')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Téléphone</label>
                <input type="text" name="telephone" class="form-control"
                       value="{{ old('telephone', $fournisseur->telephone) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email', $fournisseur->email) }}">
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Adresse</label>
                <input type="text" name="adresse" class="form-control"
                       value="{{ old('adresse', $fournisseur->adresse) }}">
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Produits associés</label>
                <div class="row g-2" style="max-height:200px;overflow-y:auto;border:1px solid #e2e8f0;border-radius:8px;padding:.75rem">
                    @foreach($products as $p)
                    <div class="col-md-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="products[]"
                                   value="{{ $p->id }}" id="fpe{{ $p->id }}"
                                   {{ in_array($p->id, old('products', $selectedProducts)) ? 'checked' : '' }}>
                            <label class="form-check-label" for="fpe{{ $p->id }}" style="font-size:.83rem">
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
            <button class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Mettre à jour</button>
            <a href="{{ route('fournisseurs.index') }}" class="btn btn-secondary">Annuler</a>
        </div>
        </form>
    </div>
</div>
</div></div>
@endsection
