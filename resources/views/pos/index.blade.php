@extends('layouts.app')

@section('title', 'Caisse POS')

@section('content')

<div class="min-h-screen bg-gray-50 py-4" x-data="posApp()">

    {{-- HEADER --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 mb-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">🧾 Caisse POS</h1>
                <p class="text-gray-500 mt-1">{{ auth()->user()->name }} • {{ now()->format('d/m/Y H:i') }}</p>
            </div>

            <div class="flex gap-3">
                <a href="{{ route('ventes.index') }}" class="flex items-center gap-2 px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-700">
                    📊 Historique
                </a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="flex items-center gap-2 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                        🚪 Déconnexion
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- PRODUITS --}}
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow">
                    <div class="p-4 border-b border-gray-200">
                        <input type="text"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="🔍 Rechercher un produit..."
                               x-model="search">
                    </div>

                    <div class="p-4" style="max-height: 70vh; overflow-y: auto;">
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                            @foreach($produits as $p)
                                <div class="border border-gray-200 rounded-lg p-3 hover:shadow-lg cursor-pointer transition transform hover:scale-105"
                                     x-show="'{{ strtolower($p->nom) }}'.includes(search.toLowerCase())"
                                     @click="add({{ $p->id }}, '{{ $p->nom }}', {{ $p->prix_vente }}, {{ $p->quantite_stock }})">

                                    <div class="font-semibold text-sm text-gray-900 truncate">
                                        {{ $p->nom }}
                                    </div>

                                    <div class="text-xs text-gray-500 mt-1">
                                        Stock:
                                        <span class="{{ $p->quantite_stock <= 3 ? 'text-red-600 font-bold' : 'text-green-600' }}">
                                            {{ $p->quantite_stock }}
                                        </span>
                                    </div>

                                    <div class="text-green-600 font-bold text-lg mt-2">
                                        {{ number_format($p->prix_vente, 0, ',', ' ') }} F
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        @if($produits->isEmpty())
                            <div class="text-center py-8 text-gray-500">
                                Aucun produit disponible
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- SIDEBAR: PANIER + DERNIER TICKET --}}
            <div class="lg:col-span-1">

                {{-- DERNIER TICKET --}}
                @if($lastTicket)
                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-lg border-2 border-blue-200 p-4 mb-4">
                    <h3 class="font-bold text-gray-900 mb-2">🎫 Dernier ticket</h3>
                    <div class="text-sm text-gray-600 space-y-1 mb-3">
                        <div><strong>Réf:</strong> {{ $lastTicket->reference ?? '#' . $lastTicket->id }}</div>
                        <div><strong>Total:</strong> <span class="text-green-600 font-bold">{{ number_format($lastTicket->total, 0, ',', ' ') }} F</span></div>
                        <div><strong>Temps:</strong> {{ $lastTicket->created_at?->format('H:i:s') ?? '-' }}</div>
                    </div>
                    <a href="{{ route('pos.receipt', $lastTicket->id) }}"
                       target="_blank"
                       class="w-full flex items-center justify-center gap-2 px-3 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm font-semibold">
                        🖨 Réimprimer
                    </a>
                </div>
                @endif

                {{-- PANIER --}}
                <div class="bg-white rounded-lg shadow sticky top-6">
                    <div class="p-4 bg-gray-900 text-white font-bold rounded-t-lg">
                        🛒 Panier (<span x-text="cart.length"></span>)
                    </div>

                    <div class="p-4" style="max-height: 40vh; overflow-y: auto;">

                        {{-- LISTE --}}
                        <template x-for="(item, index) in cart" :key="index">
                            <div class="flex justify-between items-center border-b border-gray-200 py-2">
                                <div class="flex-1">
                                    <div class="font-semibold text-sm text-gray-900" x-text="item.name"></div>
                                    <small class="text-gray-500" x-text="'@ ' + item.price + ' F'"></small>
                                </div>

                                <div class="flex items-center gap-1">
                                    <button class="px-2 py-1 bg-red-100 text-red-600 rounded hover:bg-red-200 text-sm font-semibold"
                                            @click="decrease(index)">
                                        −
                                    </button>
                                    <span class="font-bold w-6 text-center" x-text="item.qty"></span>
                                    <button class="px-2 py-1 bg-green-100 text-green-600 rounded hover:bg-green-200 text-sm font-semibold"
                                            @click="increase(index)">
                                        +
                                    </button>
                                </div>
                            </div>
                        </template>

                        @if('<template x-for...')
                            <div class="text-center py-8 text-gray-500" x-show="cart.length === 0">
                                Panier vide
                            </div>
                        @endif
                    </div>

                    {{-- TOTAL + PAIEMENT --}}
                    <div class="p-4 border-t border-gray-200 space-y-3">

                        <div class="flex justify-between items-center text-lg font-bold text-gray-900">
                            <span>Total:</span>
                            <span class="text-green-600" x-text="total().toLocaleString() + ' F'"></span>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">💵 Montant payé</label>
                            <input type="number"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                   x-model.number="paid"
                                   placeholder="0">
                        </div>

                        <div class="bg-blue-50 p-2 rounded" x-show="paid > 0">
                            <div class="text-xs text-gray-600">Monnaie:</div>
                            <div class="text-lg font-bold" :class="change() >= 0 ? 'text-green-600' : 'text-red-600'"
                                 x-text="change().toLocaleString() + ' F'"></div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">👤 Client (optionnel)</label>
                            <select name="client_id" x-ref="clientSelect" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="">-- Aucun --</option>
                                @foreach(\App\Models\Client::all() as $c)
                                    <option value="{{ $c->id }}">{{ $c->nom }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- CHECKOUT --}}
                        <form method="POST" action="{{ route('pos.checkout') }}" class="space-y-2">
                            @csrf

                            <input type="hidden" name="cart" :value="JSON.stringify(cart)">
                            <input type="hidden" name="montant_paye" :value="paid">
                            <input type="hidden" name="client_id" :value="$refs.clientSelect.value">

                            <button type="submit"
                                    class="w-full py-3 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-lg hover:from-green-600 hover:to-green-700 font-bold text-lg transition"
                                    :disabled="cart.length === 0 || paid < total()">

                                💳 Valider vente
                            </button>

                        </form>

                        <button class="w-full py-2 border-2 border-red-300 text-red-600 rounded-lg hover:bg-red-50 font-semibold"
                                @click="cart = []">
                            🗑 Vider panier
                        </button>

                    </div>

                </div>

            </div>

        </div>
    </div>

</div>

{{-- ALPINE JS --}}
<script>
function posApp() {
    return {
        search: '',
        cart: [],
        paid: 0,

        add(id, name, price, stock) {
            let item = this.cart.find(i => i.id === id);

            if (item) {
                if (item.qty >= stock) {
                    alert('Stock insuffisant');
                    return;
                }
                item.qty++;
            } else {
                this.cart.push({
                    id,
                    name,
                    price,
                    qty: 1,
                    stock
                });
            }
        },

        increase(index) {
            if (this.cart[index].qty < this.cart[index].stock) {
                this.cart[index].qty++;
            } else {
                alert('Stock insuffisant pour: ' + this.cart[index].name);
            }
        },

        decrease(index) {
            if (this.cart[index].qty > 1) {
                this.cart[index].qty--;
            } else {
                this.cart.splice(index, 1);
            }
        },

        total() {
            return this.cart.reduce((sum, i) => {
                return sum + (i.price * i.qty);
            }, 0);
        },

        change() {
            let rest = this.paid - this.total();
            return rest;
        }
    }
}
</script>

@endsection
