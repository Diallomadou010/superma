@extends('layouts.app')

@section('title', 'Fournisseurs')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-8">

    {{-- HEADER --}}
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900">🚚 Fournisseurs</h1>
        <a href="{{ route('fournisseurs.create') }}" class="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-semibold">
            ➕ Nouveau fournisseur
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
            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-3 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-semibold">
                    🔍 Filtrer
                </button>
                <a href="{{ route('fournisseurs.index') }}" class="px-3 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 font-semibold">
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
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Adresse</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Produits</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($fournisseurs as $fournisseur)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="font-semibold text-gray-900">{{ $fournisseur->nom }}</div>
                                <div class="text-sm text-gray-500">ID: {{ $fournisseur->id }}</div>
                            </td>
                            <td class="px-6 py-4">
                                {{ $fournisseur->telephone ?? '—' }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $fournisseur->email ?? '—' }}
                            </td>
                            <td class="px-6 py-4 text-center text-sm text-gray-600">
                                {{ $fournisseur->adresse ?? '—' }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="px-3 py-1 bg-purple-100 text-purple-700 rounded-full text-sm font-semibold">
                                    {{ $fournisseur->products_count ?? 0 }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('fournisseurs.show', $fournisseur) }}" class="px-3 py-1 bg-blue-100 text-blue-600 rounded hover:bg-blue-200" title="Voir">
                                        👁
                                    </a>
                                    <a href="{{ route('fournisseurs.edit', $fournisseur) }}" class="px-3 py-1 bg-yellow-100 text-yellow-600 rounded hover:bg-yellow-200" title="Modifier">
                                        ✏️
                                    </a>
                                    <form method="POST" action="{{ route('fournisseurs.destroy', $fournisseur) }}" class="inline" onsubmit="return confirm('Confirmer la suppression ?')">
                                        @csrf @method('DELETE')
                                        <button class="px-3 py-1 bg-red-100 text-red-600 rounded hover:bg-red-200" title="Supprimer">
                                            🗑️
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-gray-500">
                                <div class="text-3xl mb-2">🚚</div>
                                Aucun fournisseur trouvé
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-between items-center">
            <div class="text-sm text-gray-600">
                Total: <span class="font-semibold">{{ $fournisseurs->total() }}</span> fournisseur(s)
            </div>
            <div>
                {{ $fournisseurs->links() }}
            </div>
        </div>
    </div>

</div>
@endsection
