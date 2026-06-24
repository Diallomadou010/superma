<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ticket #{{ str_pad($commande->id,4,'0',STR_PAD_LEFT) }}</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family: 'Courier New', monospace;
            font-size: 11px;
            color: #000;
            width: 72mm;
            margin: 0 auto;
            padding: 4mm 3mm;
        }
        .center  { text-align: center; }
        .right   { text-align: right; }
        .bold    { font-weight: bold; }
        .large   { font-size: 14px; }
        .xlarge  { font-size: 18px; }
        .small   { font-size: 9px; }
        hr       { border: none; border-top: 1px dashed #000; margin: 4px 0; }
        hr.solid { border-top: 1px solid #000; }
        table    { width: 100%; border-collapse: collapse; }
        td       { padding: 2px 0; vertical-align: top; }
        .logo-text {
            font-size: 22px;
            font-weight: bold;
            letter-spacing: 2px;
        }
    </style>
</head>
<body>

{{-- En-tête --}}
<div class="center">
    <div class="logo-text">SUPERMARCHÉ</div>
    <div class="small" style="margin-top:2px">Votre supermarché de confiance</div>
    <div class="small">Abidjan — Tél : +225 01 00 00 00 00</div>
</div>

<hr class="solid" style="margin:6px 0">

{{-- Infos commande --}}
<table>
    <tr>
        <td class="bold">TICKET DE {{ strtoupper($commande->type) }}</td>
        <td class="right">#{{ str_pad($commande->id,4,'0',STR_PAD_LEFT) }}</td>
    </tr>
    <tr>
        <td class="small">{{ $commande->created_at->format('d/m/Y H:i:s') }}</td>
        <td class="right small">Caisse : {{ $commande->user->name ?? 'Admin' }}</td>
    </tr>
    @if($commande->client)
    <tr>
        <td colspan="2" class="small">Client : <strong>{{ $commande->client->nom }}</strong>
            @if($commande->client->telephone) — {{ $commande->client->telephone }}@endif
        </td>
    </tr>
    @endif
</table>

<hr>

{{-- Articles --}}
<table>
    <tr class="small bold">
        <td style="width:42%">Article</td>
        <td style="width:12%" class="center">Qté</td>
        <td style="width:22%" class="right">P.U.</td>
        <td style="width:24%" class="right">Total</td>
    </tr>
</table>
<hr>
<table>
    @foreach($commande->products as $p)
    <tr>
        <td style="width:42%">{{ Str::limit($p->nom, 18) }}</td>
        <td style="width:12%" class="center">{{ $p->pivot->quantite }}</td>
        <td style="width:22%" class="right">{{ number_format($p->pivot->prix_unitaire,0,',','') }}</td>
        <td style="width:24%" class="right bold">{{ number_format($p->pivot->prix_total,0,',','') }}</td>
    </tr>
    @endforeach
</table>

<hr>

{{-- Totaux --}}
<table>
    <tr>
        <td class="bold large">TOTAL</td>
        <td class="right bold large">{{ number_format($commande->total,0,',',' ') }} F</td>
    </tr>
    <tr>
        <td>Montant reçu</td>
        <td class="right">{{ number_format($commande->montant_paye,0,',',' ') }} F</td>
    </tr>
    @if($commande->montant_paye >= $commande->total)
    <tr>
        <td>Monnaie rendue</td>
        <td class="right bold">{{ number_format($commande->montant_paye - $commande->total,0,',',' ') }} F</td>
    </tr>
    @else
    <tr>
        <td class="bold" style="color:#c00">Reste dû (crédit)</td>
        <td class="right bold" style="color:#c00">{{ number_format($commande->reste,0,',',' ') }} F</td>
    </tr>
    @endif
</table>

<hr class="solid" style="margin:6px 0">

{{-- Statut --}}
<div class="center bold" style="font-size:13px;margin:4px 0">
    @if($commande->statut === 'payé') ✔ PAYÉ
    @elseif($commande->statut === 'partiel') ⚠ PAIEMENT PARTIEL
    @else ✗ IMPAYÉ
    @endif
</div>

{{-- Nombre d'articles --}}
<div class="center small" style="margin-top:3px">
    {{ $commande->products->sum('pivot.quantite') }} article(s) — {{ $commande->products->count() }} référence(s)
</div>

<hr style="margin:6px 0">

{{-- Pied --}}
<div class="center small" style="line-height:1.6">
    Merci de votre visite !<br>
    Conservez ce ticket pour tout échange.<br>
    <span style="font-size:8px">Édité le {{ now()->format('d/m/Y à H:i') }}</span>
</div>

{{-- Code-barres simulé --}}
<div class="center" style="margin-top:6px;letter-spacing:3px;font-size:10px">
    ||| {{ str_pad($commande->id,6,'0',STR_PAD_LEFT) }}-{{ now()->format('dmY') }} |||
</div>

</body>
</html>
