@extends('layouts.app')

@section('title', 'Clients')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-8">

    {{-- HEADER --}}
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900">👥 Clients</h1>
        <a href="{{ route('clients.create') }}" class="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-semibold">
            ➕ Nouveau client
        </a>
    </div>

    {{-- FILTRES --}}
    <div class="bg-white rounded-lg shadow p-4 mb-6">
        <form method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-4">
            <div>
                <input type="text" name="search"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                       placeholder="Rechercher..."
                       value="{{ request('search') }}">
            </div>
            <div>
                <select name="credit_status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Tous les statuts</option>
                    <option value="positif" {{ request('credit_status') === 'positif' ? 'selected' : '' }}>Avec crédit</option>
                    <option value="zero" {{ request('credit_status') === 'zero' ? 'selected' : '' }}>Pas de crédit</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-3 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-semibold">
                    🔍 Filtrer
                </button>
                <a href="{{ route('clients.index') }}" class="px-3 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 font-semibold">
                    ↻
                </a>
            </div>
        </form>
    </div>

    {{-- TABLE --}}
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nom</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Téléphone</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Crédit dû</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Adresse</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($clients as $client)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="font-semibold text-gray-900">{{ $client->nom }}</div>
                                <div class="text-sm text-gray-500">ID: {{ $client->id }}</div>
                            </td>
                            <td class="px-6 py-4">
                                {{ $client->telephone ?? '—' }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $client->email ?? '—' }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                @if($client->credit > 0)
                                    <span class="px-3 py-1 bg-red-100 text-red-700 rounded-full text-sm font-semibold">
                                        {{ number_format($client->credit, 0, ',', ' ') }} F
                                    </span>
                                @else
                                    <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm font-semibold">—</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center text-sm text-gray-600">
                                {{ $client->adresse ?? '—' }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('clients.show', $client) }}" class="px-3 py-1 bg-blue-100 text-blue-600 rounded hover:bg-blue-200" title="Voir">
                                        👁
                                    </a>
                                    <a href="{{ route('clients.edit', $client) }}" class="px-3 py-1 bg-yellow-100 text-yellow-600 rounded hover:bg-yellow-200" title="Modifier">
                                        ✏️
                                    </a>
                                    @if($client->credit > 0)
                                        <button type="button" onclick="togglePayment({{ $client->id }})" class="px-3 py-1 bg-green-100 text-green-600 rounded hover:bg-green-200" title="Rembourser">
                                            💳
                                        </button>
                                    @endif
                                    <form method="POST" action="{{ route('clients.destroy', $client) }}" class="inline" onsubmit="return confirm('Confirmer la suppression ?')">
                                        @csrf @method('DELETE')
                                        <button class="px-3 py-1 bg-red-100 text-red-600 rounded hover:bg-red-200" title="Supprimer">
                                            🗑️
                                        </button>
                                    </form>
                                </div>

                                {{-- FORM REMBOURSEMENT CACHÉ --}}
                                @if($client->credit > 0)
                                    <form id="payment-{{ $client->id }}" method="POST" action="{{ route('clients.remboursement', $client) }}" class="hidden mt-3 p-3 bg-gray-50 rounded border border-gray-200">
                                        @csrf
                                        <div class="flex gap-2">
                                            <input type="number" name="montant" placeholder="Montant" min="1" max="{{ $client->credit }}" class="flex-1 px-2 py-1 border border-gray-300 rounded text-sm" required>
                                            <button type="submit" class="px-3 py-1 bg-green-600 text-white rounded hover:bg-green-700 text-sm font-semibold">OK</button>
                                            <button type="button" onclick="togglePayment({{ $client->id }})" class="px-3 py-1 bg-gray-300 text-gray-700 rounded hover:bg-gray-400 text-sm font-semibold">Annuler</button>
                                        </div>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-gray-500">
                                <div class="text-3xl mb-2">👥</div>
                                Aucun client trouvé
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-between items-center">
            <div class="text-sm text-gray-600">
                Total: <span class="font-semibold">{{ $clients->total() }}</span> client(s)
            </div>
            <div>
                {{ $clients->links() }}
            </div>
        </div>
    </div>

</div>

<script>
function togglePayment(clientId) {
    const form = document.getElementById('payment-' + clientId);
    form.classList.toggle('hidden');
}
</script>
@endsection
