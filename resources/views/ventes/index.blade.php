@extends('layouts.app')

@section('content')
<div class="p-6">

    <div class="flex justify-between mb-4">
        <h1 class="text-2xl font-bold">📊 Historique des ventes</h1>

        <a href="{{ route('pos') }}"
           class="bg-green-600 text-white px-4 py-2 rounded">
            🧾 Ouvrir POS
        </a>
    </div>

    <table class="w-full bg-white shadow rounded">
        <thead class="bg-gray-200">
            <tr>
                <th class="p-2">Produit</th>
                <th>Quantité</th>
                <th>Prix</th>
                <th>Total</th>
                <th>Date</th>
            </tr>
        </thead>

        <tbody>
            @foreach($ventes as $v)
            <tr class="border-b">
                <td class="p-2">{{ $v->produit->name ?? '-' }}</td>
                <td>{{ $v->quantite }}</td>
                <td>{{ $v->prix_unitaire }}</td>
                <td>{{ $v->quantite * $v->prix_unitaire }}</td>
                <td>{{ $v->date_vente }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endsection
