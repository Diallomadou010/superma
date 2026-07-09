<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket de Vente #{{ $vente->id }}</title>

    <style>
        * { margin: 0; padding: 0; }
        body {
            font-family: 'Courier New', monospace;
            width: 280px;
            margin: auto;
            font-size: 11px;
            line-height: 1.4;
            padding: 10px 0;
            background: #fff;
        }

        .center { text-align: center; }
        .line { border-top: 1px dashed #000; margin: 6px 0; }
        .line-double { border-top: 2px solid #000; margin: 6px 0; }
        .row { display: flex; justify-content: space-between; gap: 10px; }
        .small { font-size: 10px; }
        .bold { font-weight: bold; }
        .tight { line-height: 1.2; }

        h1 { font-size: 14px; margin-bottom: 2px; }
        h2 { font-size: 12px; margin: 4px 0; font-weight: normal; }

        .product-row {
            display: flex;
            flex-direction: column;
            margin: 4px 0;
        }
        .product-name { font-weight: bold; font-size: 11px; }
        .product-detail { font-size: 10px; color: #333; }

        .button-group {
            display: flex;
            gap: 8px;
            margin-top: 10px;
            justify-content: center;
        }
        button {
            padding: 6px 12px;
            border: 1px solid #333;
            background: #f5f5f5;
            cursor: pointer;
            font-family: inherit;
            font-size: 11px;
            border-radius: 3px;
        }
        button:hover { background: #e8e8e8; }

        @media print {
            .button-group { display: none; }
            body {
                margin: 0;
                padding: 0;
                width: 100%;
            }
        }

        .status {
            display: inline-block;
            padding: 2px 6px;
            font-size: 9px;
            font-weight: bold;
            border-radius: 2px;
            margin-top: 2px;
        }
        .status.paid { background: #d4edda; color: #155724; }
        .status.pending { background: #fff3cd; color: #856404; }
    </style>
</head>
<body>

<div class="center">
    <h1>SUPERMARCHE DE SARAKA</h1>
    <h2>Chez Moctar</h2>
    <div class="small">═══════════════════════════════</div>
    <div class="small">Reçu d'achat</div>
</div>

<div class="line"></div>

<div class="tight">
    <div class="row small">
        <span><strong>N° Ticket:</strong> #{{ $vente->id }}</span>
        <span><strong>Réf:</strong> {{ $vente->reference ?? '-' }}</span>
    </div>
    <div class="row small" style="margin-top: 2px;">
        <span><strong>Date:</strong> {{ $vente->date_vente?->format('d/m/Y') ?? date('d/m/Y') }}</span>
        <span><strong>Heure:</strong> {{ $vente->date_vente?->format('H:i') ?? date('H:i') }}</span>
    </div>
</div>

<div class="line"></div>

<div class="small tight">
    <div class="row">
        <span><strong>Caissier:</strong> {{ $vente->user?->name ?? 'N/A' }}</span>
    </div>
    @if($vente->client)
        <div class="row" style="margin-top: 2px;">
            <span><strong>Client:</strong> {{ $vente->client->nom }}</span>
        </div>
    @endif
</div>

<div class="line-double"></div>

{{-- ARTICLES --}}
<div class="small">
    <div style="font-weight: bold; margin-bottom: 4px;">ARTICLES VENDUS</div>

    @foreach($vente->details as $detail)
        <div class="product-row">
            <div class="product-name">{{ $detail->produit->nom }}</div>
            <div class="product-detail">
                {{ $detail->quantite }} × {{ number_format($detail->prix_unitaire, 0, ',', ' ') }} F
            </div>
            <div class="product-detail" style="text-align: right;">
                = {{ number_format($detail->sous_total, 0, ',', ' ') }} F
            </div>
        </div>
    @endforeach
</div>

<div class="line-double"></div>

{{-- TOTALS --}}
<div class="tight">
    <div class="row bold" style="font-size: 12px;">
        <span>TOTAL ACHAT</span>
        <span>{{ number_format($vente->total, 0, ',', ' ') }} F</span>
    </div>
    <div class="row" style="margin-top: 3px;">
        <span class="small">Montant payé</span>
        <span class="small">{{ number_format($vente->montant_paye, 0, ',', ' ') }} F</span>
    </div>
    <div class="row" style="margin-top: 2px;">
        <span class="small">Reste dû</span>
        <span class="small bold">{{ number_format($vente->reste, 0, ',', ' ') }} F</span>
    </div>

    @if($vente->reste > 0)
        <div class="status pending">EN ATTENTE DE PAIEMENT</div>
    @else
        <div class="status paid">✓ PAYÉ</div>
    @endif
</div>

<div class="line"></div>
<div class="center small" style="margin: 6px 0;">
    Merci de votre visite !
    <br>
    ════════════════════════════════
</div>

<div class="button-group">
    <button onclick="window.print()">🖨 Imprimer</button>
    <button onclick="window.location.href='{{ route('pos') }}'">🏠 Accueil</button>
</div>

<script>
window.onload = function () {
    @if(session('auto_print'))
        // Auto-print with 500ms delay to ensure DOM is ready
        setTimeout(() => {
            window.print();
        }, 500);

        // Redirect after 2 seconds
        setTimeout(() => {
            window.location.href = "{{ route('pos') }}";
        }, 2000);
    @endif
};
</script>

</body>
</html>
