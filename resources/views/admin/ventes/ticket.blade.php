<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket de vente #{{ $vente->id }}</title>
    <style>
        body { font-family: Arial, sans-serif; color: #111; margin: 0; padding: 0; }
        .page { width: 700px; margin: 0 auto; padding: 24px; }
        .header, .footer { text-align: center; }
        .header h1 { margin: 0; font-size: 22px; }
        .section { margin-top: 24px; }
        .table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        .table th, .table td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        .table th { background: #f4f4f4; }
        .text-right { text-align: right; }
        .small { font-size: 0.9rem; color: #555; }
        .total-line { font-weight: bold; }
    </style>
</head>
<body>
    <div class="page">
        <div class="header">
            <h1>Reçu de vente</h1>
            <p class="small">Superette locale</p>
        </div>

        <div class="section">
            <strong>Vente #{{ $vente->id }}</strong><br>
            Date : {{ $vente->date->format('d/m/Y H:i') }}<br>
            Utilisateur : {{ $vente->user?->name ?? 'Inconnu' }}<br>
            Client : {{ $vente->client?->nom ?? 'Client inconnu' }}
        </div>

        <table class="table section">
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Quantité</th>
                    <th>Prix unitaire</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($vente->lignesVente as $ligne)
                    <tr>
                        <td>{{ $ligne->produit?->nom ?? 'Produit supprimé' }}</td>
                        <td>{{ $ligne->quantite }}</td>
                        <td>{{ number_format($ligne->prix_unitaire, 2, ',', ' ') }} €</td>
                        <td>{{ number_format($ligne->prix_total, 2, ',', ' ') }} €</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="section">
            <table class="table">
                <tbody>
                    <tr>
                        <td>Sous-total</td>
                        <td class="text-right">{{ number_format($vente->sous_total, 2, ',', ' ') }} €</td>
                    </tr>
                    <tr>
                        <td>Taxe</td>
                        <td class="text-right">{{ number_format($vente->taxe, 2, ',', ' ') }} €</td>
                    </tr>
                    <tr>
                        <td>Remise</td>
                        <td class="text-right">{{ number_format($vente->remise, 2, ',', ' ') }} €</td>
                    </tr>
                    <tr class="total-line">
                        <td>Total</td>
                        <td class="text-right">{{ number_format($vente->total, 2, ',', ' ') }} €</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="section small">
            Méthode de paiement : {{ ucfirst($vente->methode_paiement) }}<br>
            Statut : {{ ucfirst($vente->statut) }}<br>
            Notes : {{ $vente->notes ?? '-' }}
        </div>

        <div class="footer section">
            <p class="small">Merci pour votre achat !</p>
        </div>
    </div>
</body>
</html>
