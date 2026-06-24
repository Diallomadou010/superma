@extends('layouts.app')

@section('title', 'Caisse POS')

@section('content')

<div class="container-fluid py-3" x-data="posApp()">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold">🧾 Caisse POS</h3>

        <a href="{{ route('ventes.index') }}" class="btn btn-dark">
            📊 Historique ventes
        </a>
    </div>

    <div class="row g-3">

        {{-- PRODUITS --}}
        <div class="col-md-7">

            <div class="card shadow-sm">

                <div class="card-header bg-white">
                    <input type="text"
                           class="form-control"
                           placeholder="🔍 Rechercher un produit..."
                           x-model="search">
                </div>

                <div class="card-body">

                    <div class="row g-2" style="max-height:75vh; overflow-y:auto;">

                        @foreach($produits as $p)
                            <div class="col-md-4"
                                 x-show="'{{ strtolower($p->nom) }}'.includes(search.toLowerCase())">

                                <div class="border rounded p-2 h-100 shadow-sm product-card"
                                     @click="add(
                                        {{ $p->id }},
                                        '{{ $p->nom }}',
                                        {{ $p->prix_vente }},
                                        {{ $p->quantite_stock }}
                                     )">

                                    <div class="fw-bold text-truncate">
                                        {{ $p->nom }}
                                    </div>

                                    <small class="text-muted">
                                        Stock:
                                        <span class="{{ $p->quantite_stock <= 3 ? 'text-danger' : '' }}">
                                            {{ $p->quantite_stock }}
                                        </span>
                                    </small>

                                    <div class="text-success fw-bold mt-1">
                                        {{ number_format($p->prix_vente,0,',',' ') }} FCFA
                                    </div>

                                </div>

                            </div>
                        @endforeach

                    </div>

                </div>
            </div>

        </div>

        {{-- PANIER --}}
        <div class="col-md-5">

            <div class="card shadow-sm">

                <div class="card-header bg-dark text-white fw-bold">
                    🧾 Panier
                </div>

                <div class="card-body">

                    {{-- LISTE --}}
                    <template x-for="(item, index) in cart" :key="index">

                        <div class="d-flex justify-content-between align-items-center border-bottom py-2">

                            <div>
                                <div class="fw-bold" x-text="item.name"></div>
                                <small class="text-muted" x-text="item.price + ' FCFA'"></small>
                            </div>

                            <div class="d-flex align-items-center gap-2">

                                <button class="btn btn-sm btn-danger"
                                        @click="decrease(index)">
                                    -
                                </button>

                                <span class="fw-bold" x-text="item.qty"></span>

                                <button class="btn btn-sm btn-success"
                                        @click="increase(index)">
                                    +
                                </button>

                            </div>

                        </div>

                    </template>

                    {{-- TOTAL --}}
                    <div class="mt-3 fs-5 fw-bold">
                        Total: <span x-text="total().toLocaleString()"></span> FCFA
                    </div>

                    {{-- PAIEMENT --}}
                    <div class="mt-2">

                        <label class="form-label">💵 Montant payé</label>

                        <input type="number"
                               class="form-control"
                               x-model.number="paid">

                        <div class="mt-2 fw-bold text-primary">
                            Monnaie:
                            <span x-text="change().toLocaleString()"></span> FCFA
                        </div>

                    </div>

                    {{-- CLIENT --}}
                    <div class="mt-3">

                        <label class="form-label">👤 Client (optionnel)</label>

                        <select name="client_id" class="form-control">
                            <option value="">-- Aucun --</option>
                            @foreach(\App\Models\Client::all() as $c)
                                <option value="{{ $c->id }}">{{ $c->nom }}</option>
                            @endforeach
                        </select>

                    </div>

                    {{-- CHECKOUT --}}
                    <form method="POST" action="{{ route('pos.checkout') }}" class="mt-3">
                        @csrf

                        <input type="hidden" name="cart" :value="JSON.stringify(cart)">
                        <input type="hidden" name="montant_paye" :value="paid">

                        <button type="submit"
                                class="btn btn-success w-100 mt-2"
                                :disabled="cart.length === 0">

                            💳 Valider la vente
                        </button>

                    </form>

                    <button class="btn btn-outline-danger w-100 mt-2"
                            @click="cart = []">
                        🗑 Vider panier
                    </button>

                </div>

            </div>

        </div>

    </div>
</div>

{{-- STYLE --}}
<style>
.product-card {
    cursor: pointer;
    transition: 0.2s;
}

.product-card:hover {
    transform: scale(1.02);
    background: #f8f9fa;
}
</style>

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
                if (item.qty >= stock) return;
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
            return rest > 0 ? rest : 0;
        }
    }
}
</script>

@endsection
