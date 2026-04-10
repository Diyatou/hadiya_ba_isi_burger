<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Paiements - ISI BURGER</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gray-50 text-gray-900">

    <nav class="bg-white border-b border-gray-100 sticky top-0 z-50">
        <div class="max-w-5xl mx-auto px-4">
            <div class="flex justify-between h-16 items-center">
                <div class="flex-shrink-0 flex items-center">
                            <a href="{{ route('home') }}" class="flex items-center space-x-2">
                             <img src="{{ asset('images/logoBurger.png') }}" alt="ISI BURGER Logo" class="h-28 md:h-32 w-auto object-contain transition-transform hover:scale-110">
                             </a>
                        </div>

                <div class="hidden md:flex items-center gap-8">
                    <a href="{{ route('commandes.index') }}" class="text-sm font-semibold text-gray-500 hover:text-orange-500 transition-colors">Accueil / Menu</a>
                    <a href="{{ route('client.paiement') }}" class="text-sm font-semibold text-orange-600 border-b-2 border-orange-500 pb-1">Mes Paiements</a>
                    
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-sm font-semibold text-gray-400 hover:text-red-500 transition-colors">Déconnexion</button>
                    </form>
                </div>

                <div class="md:hidden text-gray-500">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
                </div>
            </div>
        </div>
    </nav>

    <div class="py-12">
        <div class="max-w-5xl mx-auto px-4">
            
            <div class="flex items-center justify-between mb-10">
                <div>
                    <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Mon Espace Paiement</h1>
                    <p class="text-gray-500 mt-1">Consultez vos factures et préparez votre règlement.</p>
                </div>
                <div class="bg-orange-500 p-3 rounded-2xl shadow-lg shadow-orange-200">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
            </div>

            @if($mesPaiements->isEmpty())
                <div class="bg-white p-12 rounded-3xl shadow-sm border border-gray-100 text-center">
                    <p class="text-gray-400 text-lg">Aucune facture n'est disponible pour le moment.</p>
                    <a href="{{ route('commandes.index') }}" class="mt-4 inline-block text-orange-500 font-bold hover:underline">Retourner au menu pour commander</a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($mesPaiements as $commande)
                        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow">
                            
                            <div class="flex justify-between items-start mb-4">
                                <span class="text-xs font-bold uppercase tracking-widest px-3 py-1 rounded-full {{ $commande->statut == 'payée' ? 'bg-green-100 text-green-600' : 'bg-orange-100 text-orange-600' }}">
                                    {{ $commande->statut }}
                                </span>
                                <span class="text-gray-400 text-sm">#{{ $commande->id }}</span>
                            </div>

                            <div class="flex items-center gap-4 mb-6">
                                <div class="w-12 h-12 bg-orange-50 rounded-xl flex items-center justify-center text-orange-500 font-bold text-xl">
                                    🍔
                                </div>
                                <div>
                                    <h3 class="font-bold text-lg text-gray-800">{{ $commande->burger->nom }}</h3>
                                    <p class="text-gray-500 text-sm">Quantité : {{ $commande->quantite }}</p>
                                </div>
                            </div>

                            <div class="border-t border-gray-50 pt-4 mb-6">
                                <p class="text-gray-400 text-xs uppercase font-semibold">Total à payer</p>
                                <p class="text-3xl font-black text-gray-900">{{ number_format($commande->prix_total, 0, ',', ' ') }} <span class="text-sm font-medium">FCFA</span></p>
                            </div>

                            <div class="flex flex-col gap-3">
                                <a href="{{ route('commandes.facture.client', $commande->id) }}" target="_blank" 
                                   class="bg-gray-900 text-white text-center py-3 rounded-xl font-semibold hover:bg-orange-600 transition-colors">
                                   Voir la Facture
                                </a>
                                @if($commande->statut === 'prête')
                                    <p class="text-[10px] text-center text-gray-400 italic">Paiement en espèces à la livraison</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

        </div>
    </div>

</body>
</html>