<?php


<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Ticket de Vente</title>

    <style>
        body {
            font-family: monospace;
            width: 280px;
            margin: auto;
            font-size: 12px;
        }

        .center { text-align: center; }
        .line { border-top: 1px dashed #000; margin: 5px 0; }

        .row {
            display: flex;
            justify-content: space-between;
        }

        @media print {
            button { display: none; }
        }
    </style>
</head>

<body>

<div class="center">
    <h3>SUPERMARCHE chez Moctar</h3>
    <small>{{ $vente->reference }}</small><br>
    <small>{{ $vente->date_vente }}</small>
</div>

<div class="line"></div>

@foreach($vente->details as $d)
    <div>{{ $d->produit->nom }}</div>
    <div class="row">
        <span>{{ $d->quantite }} x {{ $d->prix_unitaire }}</span>
        <span>{{ $d->sous_total }}</span>
    </div>
@endforeach

<div class="line"></div>

<div class="row">
    <strong>TOTAL</strong>
    <strong>{{ $vente->total }}</strong>
</div>

<div class="row">
    <span>PAYÉ</span>
    <span>{{ $vente->montant_paye }}</span>
</div>

<div class="row">
    <span>RESTE</span>
    <span>{{ $vente->reste }}</span>
</div>

<div class="line"></div>

<div class="center">
    Merci pour votre achat 🙏
</div>

<br>

<button onclick="window.print()">🖨 Imprimer</button>
<button onclick="window.location.href='{{ route('pos') }}'">⬅ Retour</button>

<script>
window.onload = function () {
    @if(session('auto_print'))
        window.print();

        setTimeout(() => {
            window.location.href = "{{ route('pos') }}";
        }, 1500);
    @endif
};
</script>

</body>
</html>
