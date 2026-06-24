@extends('layouts.app')

@section('title','Modifier client')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('clients.index') }}">Clients</a></li>
    <li class="breadcrumb-item active">Modifier</li>
@endsection

@section('content')
<div class="row justify-content-center">
<div class="col-lg-6">

<div class="card">

    <div class="card-header">
        <i class="bi bi-pencil me-2 text-primary"></i>
        Modifier : {{ $client->nom }}
    </div>

    <div class="card-body">

        {{-- FORM PRINCIPAL --}}
        <form method="POST" action="{{ route('clients.update', $client) }}">
            @csrf
            @method('PUT')

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nom *</label>
                    <input type="text" name="nom" class="form-control"
                           value="{{ old('nom', $client->nom) }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Téléphone</label>
                    <input type="text" name="telephone" class="form-control"
                           value="{{ old('telephone', $client->telephone) }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email" class="form-control"
                           value="{{ old('email', $client->email) }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Adresse</label>
                    <input type="text" name="adresse" class="form-control"
                           value="{{ old('adresse', $client->adresse) }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Crédit / Dette</label>
                    <input type="number" name="credit" class="form-control"
                           value="{{ old('credit', $client->credit) }}"
                           min="0" step="0.01">
                </div>

            </div>

            <hr class="my-3">

            <div class="d-flex gap-2">
                <button class="btn btn-primary">
                    <i class="bi bi-check-lg me-1"></i> Mettre à jour
                </button>

                <a href="{{ route('clients.index') }}" class="btn btn-secondary">
                    Annuler
                </a>
            </div>

        </form>

        {{-- FORM: MARQUER COMME SOLDÉE --}}
        @if($client->credit > 0)
            <form method="POST"
                  action="{{ route('clients.update', $client) }}"
                  class="mt-3">

                @csrf
                @method('PUT')

                <input type="hidden" name="nom" value="{{ $client->nom }}">
                <input type="hidden" name="telephone" value="{{ $client->telephone }}">
                <input type="hidden" name="email" value="{{ $client->email }}">
                <input type="hidden" name="adresse" value="{{ $client->adresse }}">
                <input type="hidden" name="credit" value="0">

                <button class="btn btn-warning btn-sm">
                    <i class="bi bi-check-circle me-1"></i>
                    Marquer dette comme soldée
                </button>

            </form>
        @endif

    </div>

</div>

</div>
</div>
@endsection
