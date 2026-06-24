@extends('layouts.app')
@section('title','Nouvelle commande')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('commandes.index') }}">Commandes</a></li>
    <li class="breadcrumb-item active">Nouvelle</li>
@endsection

@push('styles')
<style>
    .product-row { background: #f8fafc; border-radius: 8px; padding: .75rem 1rem; margin-bottom: .5rem; }
    .product-row:hover { background: #f1f5f9; }
    #total-display { font-size: 1.8rem; font-weight: 700; color: #2563eb; }
</style>
@endpush

@section('content')
<div class="row">
<div class="col-lg-8">
<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <span><i class="bi bi-cart-plus me-2 text-primary"></i>Nouvelle commande</span>
        <div class="btn-group btn-group-sm" id="type-selector">
            <input type="radio" class="btn-check" name="type_toggle" id="t_vente" value="vente" checked autocomplete="off">
            <label class="btn btn-outline-primary" for="t_vente">
                <i class="bi bi-cart-check me-1"></i>Vente
            </label>
            <input type="radio" class="btn-check" name="type_toggle" id="t_achat" value="achat" autocomplete="off">
            <label class="btn btn-outline-success" for="t_achat">
                <i class="bi bi-bag-check me-1"></i>Achat / Approv.
            </label>
        </div>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('commandes.store') }}" id="commandeForm">
        @csrf
        <input type="hidden" name="type" id="type_hidden" value="vente">

        {{-- Client / Fournisseur --}}
        <div class="row g-3 mb-3">
            <div class="col-md-6" id="client_section">
                <label class="form-label fw-semibold">Client (optionnel)</label>
                <select name="client_id" class="form-select">
                    <option value="">— Client anonyme —</option>
                    @foreach($clients as $c)
                        <option value="{{ $c->id }}">{{ $c->nom }}{{ $c->credit > 0 ? ' [Crédit: '.number_format($c->credit,0).' F]' : '' }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 d-none" id="fournisseur_section">
                <label class="form-label fw-semibold">Fournisseur</label>
                <select name="fournisseur_id" class="form-select">
                    <option value="">— Choisir un fournisseur —</option>
                    @foreach($fournisseurs as $f)
                        <option value="{{ $f->id }}">{{ $f->nom }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Note (optionnelle)</label>
                <input type="text" name="note" class="form-control" placeholder="Remarques…">
            </div>
        </div>

        <hr class="my-3">

        {{-- Lignes produits --}}
        <div class="d-flex align-items-center justify-content-between mb-2">
            <h6 class="fw-bold mb-0">Articles</h6>
            <button type="button" class="btn btn-sm btn-outline-primary" id="addRow">
                <i class="bi bi-plus-lg me-1"></i>Ajouter un article
            </button>
        </div>

        <div id="lignes">
            {{-- Row template (initial) --}}
            <div class="product-row row g-2 align-items-center" data-row="0">
                <div class="col-md-5">
                    <select name="produits[0][id]" class="form-select form-select-sm product-select" required>
                        <option value="">— Choisir un produit —</option>
                        @foreach($products as $p)
                            <option value="{{ $p->id }}"
                                    data-prix-vente="{{ $p->prix_vente }}"
                                    data-prix-achat="{{ $p->prix_achat }}"
                                    data-stock="{{ $p->quantite_stock }}"
                                    data-unite="{{ $p->unite }}">
                                {{ $p->nom }} (stock: {{ $p->quantite_stock }} {{ $p->unite }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="number" name="produits[0][quantite]" class="form-control form-control-sm quantite-input"
                           value="1" min="1" placeholder="Qté" required>
                </div>
                <div class="col-md-2">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text" style="font-size:.75rem">F</span>
                        <input type="text" class="form-control prix-unit-display" readonly placeholder="Prix">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text" style="font-size:.75rem">F</span>
                        <input type="text" class="form-control sous-total-display" readonly placeholder="S/Total">
                    </div>
                </div>
                <div class="col-md-1 text-end">
                    <button type="button" class="btn btn-sm btn-outline-danger remove-row" disabled>
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </div>
        </div>

        <hr class="my-3">

        {{-- Paiement --}}
        <div class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-semibold">Montant payé (FCFA) <span class="text-danger">*</span></label>
                <input type="number" name="montant_paye" id="montant_paye" class="form-control"
                       step="1" min="0" value="0" required>
                <small class="text-muted" id="credit_note"></small>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Total calculé</label>
                <div id="total-display">0 F</div>
            </div>
            <div class="col-md-4">
                <div id="reste_container" class="d-none alert alert-warning py-2 mb-0">
                    <i class="bi bi-exclamation-circle me-1"></i>
                    Reste : <strong id="reste_display">0</strong> F → mise en crédit client
                </div>
            </div>
        </div>

        <hr class="my-3">
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary btn-lg">
                <i class="bi bi-check-circle me-1"></i>Valider la commande
            </button>
            <a href="{{ route('commandes.index') }}" class="btn btn-secondary btn-lg">Annuler</a>
        </div>

        </form>
    </div>
</div>
</div>

<div class="col-lg-4">
    <div class="card sticky-top" style="top:80px">
        <div class="card-header">
            <i class="bi bi-receipt me-2 text-primary"></i>Récapitulatif
        </div>
        <div class="card-body">
            <div id="recap_lines">
                <p class="text-muted text-center" style="font-size:.85rem">Ajoutez des articles…</p>
            </div>
            <hr>
            <div class="d-flex justify-content-between fw-bold">
                <span>TOTAL</span>
                <span class="text-primary" id="recap_total">0 FCFA</span>
            </div>
        </div>
    </div>
</div>
</div>
@endsection

@push('scripts')
<script>
// ── Data ──
const products = @json($products->keyBy('id'));
let rowCount = 1;
let currentType = 'vente';

// ── Type switch ──
document.querySelectorAll('[name="type_toggle"]').forEach(r => {
    r.addEventListener('change', e => {
        currentType = e.target.value;
        document.getElementById('type_hidden').value = currentType;
        document.getElementById('client_section').classList.toggle('d-none', currentType==='achat');
        document.getElementById('fournisseur_section').classList.toggle('d-none', currentType==='vente');
        recalcAll();
    });
});

// ── Add row ──
document.getElementById('addRow').addEventListener('click', () => {
    const tpl = document.querySelector('.product-row').cloneNode(true);
    const idx = rowCount++;
    tpl.dataset.row = idx;
    tpl.querySelectorAll('[name]').forEach(el => {
        el.name = el.name.replace(/\[\d+\]/, `[${idx}]`);
        if (el.classList.contains('quantite-input')) el.value = 1;
        if (el.classList.contains('prix-unit-display') || el.classList.contains('sous-total-display')) el.value = '';
        if (el.tagName === 'SELECT') el.selectedIndex = 0;
    });
    tpl.querySelector('.remove-row').disabled = false;
    tpl.querySelector('.remove-row').addEventListener('click', () => { tpl.remove(); recalcAll(); });
    tpl.querySelectorAll('.product-select, .quantite-input').forEach(el => el.addEventListener('change', () => updateRow(tpl)));
    document.getElementById('lignes').appendChild(tpl);
});

// ── Bind existing row ──
bindRow(document.querySelector('.product-row'));

function bindRow(row) {
    row.querySelector('.product-select')?.addEventListener('change', () => updateRow(row));
    row.querySelector('.quantite-input')?.addEventListener('input', () => updateRow(row));
    row.querySelector('.remove-row')?.addEventListener('click', () => { row.remove(); recalcAll(); });
}

function updateRow(row) {
    const sel = row.querySelector('.product-select');
    const qtyInput = row.querySelector('.quantite-input');
    const opt = sel.options[sel.selectedIndex];
    const qty = parseInt(qtyInput.value) || 1;

    if (!opt.value) return;

    const prix = currentType === 'vente'
        ? parseFloat(opt.dataset.prixVente)
        : parseFloat(opt.dataset.prixAchat);

    row.querySelector('.prix-unit-display').value = formatNum(prix);
    row.querySelector('.sous-total-display').value = formatNum(prix * qty);
    recalcAll();
}

function recalcAll() {
    let total = 0;
    const recapLines = [];

    document.querySelectorAll('.product-row').forEach(row => {
        const sel = row.querySelector('.product-select');
        const qty = parseInt(row.querySelector('.quantite-input').value) || 0;
        const opt = sel.options[sel.selectedIndex];
        if (!opt.value) return;

        const prix = currentType === 'vente'
            ? parseFloat(opt.dataset.prixVente)
            : parseFloat(opt.dataset.prixAchat);

        const sous = prix * qty;
        total += sous;
        recapLines.push(`<div class="d-flex justify-content-between mb-1" style="font-size:.82rem">
            <span>${opt.text.split('(')[0].trim()} x${qty}</span>
            <span class="fw-semibold">${formatNum(sous)} F</span>
        </div>`);
    });

    document.getElementById('total-display').textContent = formatNum(total) + ' F';
    document.getElementById('recap_total').textContent = formatNum(total) + ' FCFA';
    document.getElementById('recap_lines').innerHTML = recapLines.length
        ? recapLines.join('')
        : '<p class="text-muted text-center" style="font-size:.85rem">Ajoutez des articles…</p>';

    updateReste(total);
}

function updateReste(total) {
    const paye = parseFloat(document.getElementById('montant_paye').value) || 0;
    const reste = Math.max(0, total - paye);
    const rc = document.getElementById('reste_container');
    if (reste > 0 && currentType === 'vente') {
        rc.classList.remove('d-none');
        document.getElementById('reste_display').textContent = formatNum(reste);
    } else {
        rc.classList.add('d-none');
    }
}

document.getElementById('montant_paye').addEventListener('input', () => {
    const total = parseFloat(document.getElementById('total-display').textContent.replace(/\s/g,'').replace('F','')) || 0;
    updateReste(total);
});

function formatNum(n) {
    return new Intl.NumberFormat('fr-FR').format(Math.round(n));
}
</script>
@endpush
