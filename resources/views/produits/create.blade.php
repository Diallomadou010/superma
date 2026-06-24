@extends('layouts.app')
@section('title', 'Nouveau produit')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('produits.index') }}">Produits</a></li>
    <li class="breadcrumb-item active">Nouveau</li>
@endsection

@section('content')
<div class="row justify-content-center">
<div class="col-lg-8">

<div class="card">
    <div class="card-header">
        <i class="bi bi-plus-circle me-2 text-primary"></i>Ajouter un produit
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('produits.store') }}">
        @csrf

        <div class="row g-3">
            {{-- Nom --}}
            <div class="col-md-8">
                <label class="form-label fw-semibold">Nom du produit <span class="text-danger">*</span></label>
                <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror"
                       value="{{ old('nom') }}" placeholder="Ex : Huile végétale 1L">
                @error('nom')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            {{-- Code-barre --}}
            <div class="col-md-4">
                <label class="form-label fw-semibold">Code-barre</label>
                <input type="text" name="code_barre" class="form-control @error('code_barre') is-invalid @enderror"
                       value="{{ old('code_barre') }}" placeholder="Ex : 6001234567890">
                @error('code_barre')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            {{-- Catégorie --}}
            <div class="col-md-6">
                <label class="form-label fw-semibold">Catégorie <span class="text-danger">*</span></label>
                <select name="categorie_id" class="form-select @error('categorie_id') is-invalid @enderror">
                    <option value="">— Choisir —</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('categorie_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->nom }}
                        </option>
                    @endforeach
                </select>
                @error('categorie_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            {{-- Unité --}}
            <div class="col-md-6">
                <label class="form-label fw-semibold">Unité <span class="text-danger">*</span></label>
                <select name="unite" class="form-select @error('unite') is-invalid @enderror">
                    @foreach(['pièce','kg','g','litre','ml','sachet','carton','boîte','bouteille','paquet'] as $u)
                        <option value="{{ $u }}" {{ old('unite','pièce') === $u ? 'selected' : '' }}>{{ $u }}</option>
                    @endforeach
                </select>
                @error('unite')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            {{-- Prix achat --}}
            <div class="col-md-4">
                <label class="form-label fw-semibold">Prix d'achat (FCFA) <span class="text-danger">*</span></label>
                <input type="number" name="prix_achat" step="1" min="0"
                       class="form-control @error('prix_achat') is-invalid @enderror"
                       value="{{ old('prix_achat', 0) }}">
                @error('prix_achat')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            {{-- Prix vente --}}
            <div class="col-md-4">
                <label class="form-label fw-semibold">Prix de vente (FCFA) <span class="text-danger">*</span></label>
                <input type="number" name="prix_vente" step="1" min="0"
                       class="form-control @error('prix_vente') is-invalid @enderror"
                       value="{{ old('prix_vente', 0) }}">
                @error('prix_vente')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            {{-- Stock --}}
            <div class="col-md-4">
                <label class="form-label fw-semibold">Stock initial <span class="text-danger">*</span></label>
                <input type="number" name="quantite_stock" step="1" min="0"
                       class="form-control @error('quantite_stock') is-invalid @enderror"
                       value="{{ old('quantite_stock', 0) }}">
                @error('quantite_stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            {{-- Fournisseurs --}}
            <div class="col-12">
                <label class="form-label fw-semibold">Fournisseurs associés</label>
                <div class="row g-2">
                    @foreach($fournisseurs as $f)
                    <div class="col-md-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox"
                                   name="fournisseurs[]" value="{{ $f->id }}"
                                   id="f{{ $f->id }}"
                                   {{ in_array($f->id, old('fournisseurs', [])) ? 'checked' : '' }}>
                            <label class="form-check-label" for="f{{ $f->id }}">{{ $f->nom }}</label>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Actif --}}
            <div class="col-12">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="actif" id="actif" value="1"
                           {{ old('actif', true) ? 'checked' : '' }}>
                    <label class="form-check-label fw-semibold" for="actif">Produit actif</label>
                </div>
            </div>
        </div>

        <hr class="my-4">
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg me-1"></i>Enregistrer
            </button>
            <a href="{{ route('produits.index') }}" class="btn btn-secondary">Annuler</a>
        </div>

        </form>
    </div>
</div>

</div>
</div>
@endsection
