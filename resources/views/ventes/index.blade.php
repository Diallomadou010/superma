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
                <th class="p-2">Réf. Vente</th>
                <th>Client</th>
                <th>Caissier</th>
                <th>Total</th>
                <th>Statut</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach($ventes as $v)
            <tr class="border-b">
                <td class="p-2 font-mono text-sm">{{ $v->reference }}</td>
                <td>{{ $v->client?->nom ?? 'Client anonyme' }}</td>
                <td>{{ $v->user?->name ?? '-' }}</td>
                <td class="font-bold">{{ number_format($v->total, 0, ',', ' ') }} FCFA</td>
                <td>
                    <span class="px-2 py-1 rounded text-white text-sm
                        {{ $v->statut === 'payee' ? 'bg-green-500' : 'bg-yellow-500' }}">
                        {{ ucfirst($v->statut) }}
                    </span>
                </td>
                <td>{{ $v->date_vente?->format('d/m/Y H:i') ?? '-' }}</td>
                <td class="p-2">
                    <a href="{{ route('pos.ticket', $v) }}"
                       target="_blank"
                       class="inline-block bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700">
                        🎫 Ticket
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    @if($ventes->isEmpty())
    <div class="text-center p-6 text-gray-500">
        Aucune vente enregistrée
    </div>
    @endif

</div>
@endsection
