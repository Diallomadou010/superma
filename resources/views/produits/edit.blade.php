@extends('layouts.app')
@section('title', 'Modifier produit')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('produits.index') }}">Produits</a></li>
    <li class="breadcrumb-item active">Modifier</li>
@endsection

@section('content')
<div class="row justify-content-center">
<div class="col-lg-8">
<div class="card">
    <div class="card-header">
        <i class="bi bi-pencil me-2 text-primary"></i>Modifier — {{ $produit->nom }}
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('produits.update', $produit) }}">
        @csrf @method('PUT')

        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label fw-semibold">Nom <span class="text-danger">*</span></label>
                <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror"
                       value="{{ old('nom', $produit->nom) }}">
                @error('nom')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Code-barre</label>
                <input type="text" name="code_barre"
                       class="form-control @error('code_barre') is-invalid @enderror"
                       value="{{ old('code_barre', $produit->code_barre) }}">
                @error('code_barre')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Catégorie <span class="text-danger">*</span></label>
                <select name="categorie_id" class="form-select @error('categorie_id') is-invalid @enderror">
                    <option value="">— Choisir —</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}"
                            {{ old('categorie_id', $produit->categorie_id) == $cat->id ? 'selected' : '' }}>
                            {{ $cat->nom }}
                        </option>
                    @endforeach
                </select>
                @error('categorie_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Unité <span class="text-danger">*</span></label>
                <select name="unite" class="form-select">
                    @foreach(['pièce','kg','g','litre','ml','sachet','carton','boîte','bouteille','paquet'] as $u)
                        <option value="{{ $u }}" {{ old('unite', $produit->unite) === $u ? 'selected' : '' }}>{{ $u }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Prix d'achat (FCFA)</label>
                <input type="number" name="prix_achat" step="1" min="0"
                       class="form-control @error('prix_achat') is-invalid @enderror"
                       value="{{ old('prix_achat', $produit->prix_achat) }}">
                @error('prix_achat')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Prix de vente (FCFA)</label>
                <input type="number" name="prix_vente" step="1" min="0"
                       class="form-control @error('prix_vente') is-invalid @enderror"
                       value="{{ old('prix_vente', $produit->prix_vente) }}">
                @error('prix_vente')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Stock</label>
                <input type="number" name="quantite_stock" step="1" min="0"
                       class="form-control @error('quantite_stock') is-invalid @enderror"
                       value="{{ old('quantite_stock', $produit->quantite_stock) }}">
                @error('quantite_stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            {{-- Fournisseurs --}}
            <div class="col-12">
                <label class="form-label fw-semibold">Fournisseurs associés</label>
                <div class="row g-2">
                    @foreach($fournisseurs as $f)
                    <div class="col-md-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="fournisseurs[]"
                                   value="{{ $f->id }}" id="fe{{ $f->id }}"
                                   {{ in_array($f->id, old('fournisseurs', $selectedFournisseurs)) ? 'checked' : '' }}>
                            <label class="form-check-label" for="fe{{ $f->id }}">{{ $f->nom }}</label>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="col-12">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="actif" id="actif" value="1"
                           {{ old('actif', $produit->actif) ? 'checked' : '' }}>
                    <label class="form-check-label fw-semibold" for="actif">Produit actif</label>
                </div>
            </div>
        </div>

        <hr class="my-4">
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg me-1"></i>Mettre à jour
            </button>
            <a href="{{ route('produits.index') }}" class="btn btn-secondary">Annuler</a>
        </div>
        </form>
    </div>
</div>
</div>
</div>
@endsection
