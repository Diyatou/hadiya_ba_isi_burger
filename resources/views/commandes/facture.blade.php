<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Facture ISI BURGER #{{ $commande->id }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none; }
            body { background: white; }
        }
    </style>
</head>
<body class="bg-gray-100 p-10">
    <div class="max-w-2xl mx-auto bg-white p-8 shadow-lg border-t-8 border-orange-500">
        <div class="flex justify-between items-center mb-10">
            <div>
                <h1 class="text-3xl font-black text-gray-800">ISI <span class="text-orange-500">BURGER</span></h1>
                <p class="text-gray-500 italic">Le goût du vrai burger</p>
            </div>
            <div class="text-right">
                <p class="font-bold">Facture #{{ $commande->id }}</p>
                <p class="text-sm text-gray-500">{{ $commande->created_at->format('d/m/Y') }}</p>
            </div>
        </div>

        <div class="mb-8">
            <h3 class="text-gray-400 uppercase text-xs font-bold mb-2">Client</h3>
            <p class="text-lg font-bold">{{ $commande->user->name }}</p>
        </div>

        <table class="w-full mb-10">
            <thead>
                <tr class="border-b-2 border-gray-100 text-left text-gray-400 text-xs uppercase">
                    <th class="py-3">Article</th>
                    <th class="py-3 text-center">Qté</th>
                    <th class="py-3 text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                <tr class="border-b border-gray-50">
                    <td class="py-4 font-bold text-gray-700">{{ $commande->burger->nom }}</td>
                    <td class="py-4 text-center">{{ $commande->quantite }}</td>
                    <td class="py-4 text-right font-bold">{{ number_format($commande->prix_total, 0, ',', ' ') }} F</td>
                </tr>
            </tbody>
        </table>

        <div class="text-right mb-10">
            <p class="text-gray-400 text-sm">Total à payer (Espèces)</p>
            <p class="text-4xl font-black text-orange-500">{{ number_format($commande->prix_total, 0, ',', ' ') }} FCFA</p>
        </div>

        
    </div>

    {{-- Script pour lancer l'impression automatique --}}
    <script>
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 500);
        };
    </script>
</body>
</html>