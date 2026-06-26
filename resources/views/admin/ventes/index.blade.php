@extends('admin.layout')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-slate-900">Ventes</h1>
                <p class="text-sm text-slate-600">Gérez les ventes enregistrées dans la superette.</p>
            </div>
            <a href="{{ route('admin.ventes.create') }}" class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800">Nouvelle vente</a>
        </div>

        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm text-slate-700">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-4 font-medium">#</th>
                        <th class="px-4 py-4 font-medium">Date</th>
                        <th class="px-4 py-4 font-medium">Client</th>
                        <th class="px-4 py-4 font-medium">Total</th>
                        <th class="px-4 py-4 font-medium">Paiement</th>
                        <th class="px-4 py-4 font-medium">Statut</th>
                        <th class="px-4 py-4 font-medium">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @forelse ($ventes as $vente)
                        <tr>
                            <td class="px-4 py-4">{{ $vente->id }}</td>
                            <td class="px-4 py-4">{{ $vente->date->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-4">{{ $vente->client?->nom ?? 'Client inconnu' }}</td>
                            <td class="px-4 py-4">{{ number_format($vente->total, 2, ',', ' ') }} €</td>
                            <td class="px-4 py-4">{{ ucfirst($vente->methode_paiement) }}</td>
                            <td class="px-4 py-4">{{ ucfirst($vente->statut) }}</td>
                            <td class="px-4 py-4">
                                <div class="flex flex-wrap gap-2">
                                    <a href="{{ route('admin.ventes.edit', $vente) }}" class="rounded-md border border-slate-200 bg-slate-100 px-3 py-2 text-xs text-slate-700 hover:bg-slate-200">Modifier</a>
                                    <a href="{{ route('admin.ventes.ticket', $vente) }}" target="_blank" class="rounded-md border border-slate-200 bg-slate-100 px-3 py-2 text-xs text-slate-700 hover:bg-slate-200">Ticket</a>
                                    <form action="{{ route('admin.ventes.destroy', $vente) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-md border border-red-200 bg-red-50 px-3 py-2 text-xs text-red-700 hover:bg-red-100" onclick="return confirm('Supprimer cette vente ?')">Supprimer</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-10 text-center text-sm text-slate-500">Aucune vente enregistrée.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
