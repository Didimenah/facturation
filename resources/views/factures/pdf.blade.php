<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Facture PDF</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 14px;
            line-height: 1.6;
            color: #333;
            margin: 40px;
        }

        h2 {
            text-align: center;
            color: #2c3e50;
            border-bottom: 2px solid #2c3e50;
            padding-bottom: 10px;
        }

        .info {
            margin-top: 20px;
        }

        .info p {
            margin: 5px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        th {
            background-color: #f2f2f2;
            color: #000;
        }

        th, td {
            border: 1px solid #333;
            padding: 10px;
            text-align: left;
        }

        tfoot td {
            font-weight: bold;
            background-color: #f9f9f9;
        }

        .total {
            text-align: right;
            padding-top: 20px;
            font-size: 16px;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <h2>Facture #{{ $facture->id }}</h2>

    <div class="info">
        <p><strong>Client :</strong> {{ $facture->client->nom }}</p>
        <p><strong>Date :</strong> {{ \Carbon\Carbon::parse($facture->date_facture)->format('d/m/Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Produit</th>
                <th>Prix unitaire (MRU)</th>
                <th>Quantité</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @php $total = 0; @endphp
            @foreach($facture->produits as $produit)
                @php $ligneTotal = $produit->prix_unitaire * $produit->pivot->quantite; @endphp
                <tr>
                    <td>{{ $produit->libelle }}</td>
                    <td>{{ number_format($produit->prix_unitaire, 2) }}</td>
                    <td>{{ $produit->pivot->quantite }}</td>
                    <td>{{ number_format($ligneTotal, 2) }}</td>
                </tr>
                @php $total += $ligneTotal; @endphp
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" style="text-align:right;">Total général</td>
                <td>{{ number_format($total, 2) }} MRU</td>
            </tr>
        </tfoot>
    </table>

</body>
</html>