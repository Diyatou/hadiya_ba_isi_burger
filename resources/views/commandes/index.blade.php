@extends('layouts.app')

@section('content')
<div class="py-12 bg-gray-50 min-h-screen">
    <div class="max-w-6xl mx-auto px-4">

        {{-- SECTION A : LE PANIER ACTUEL (Design Flottant) --}}
        @if($burgerChoisi)
            <div class="relative overflow-hidden bg-white border border-orange-100 p-0 rounded-3xl mb-16 shadow-xl shadow-orange-100/50 flex flex-col md:flex-row items-stretch">
                <div class="w-2 bg-orange-500"></div>
                
                <div class="p-8 flex-shrink-0 bg-gray-50 flex items-center justify-center">
                    <img src="{{ asset('images/' . $burgerChoisi->image) }}" class="w-40 h-40 object-contain drop-shadow-2xl transform hover:scale-110 transition-transform duration-300">
                </div>

                <div class="p-8 flex-grow">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <span class="text-orange-500 font-black text-xs uppercase tracking-widest">Nouvelle Sélection</span>
                            <h2 class="text-3xl font-black text-gray-900 uppercase">{{ $burgerChoisi->nom }}</h2>
                        </div>
                        <p class="text-3xl font-black text-orange-500">{{ number_format($burgerChoisi->prix, 0, ',', ' ') }} <span class="text-sm font-bold">F</span></p>
                    </div>

                    <form action="{{ route('commandes.confirmer') }}" method="POST" class="mt-8">
                        @csrf
                        <input type="hidden" name="burger_id" value="{{ $burgerChoisi->id }}">
                        <div class="flex flex-wrap items-center gap-4">
                            <div class="flex items-center bg-gray-100 rounded-2xl p-1 border border-gray-200">
                                <span class="px-4 text-gray-500 font-bold text-xs uppercase">Qté</span>
                                <input type="number" name="quantite" value="1" min="1" class="bg-transparent border-none focus:ring-0 w-20 text-lg font-black text-gray-800">
                            </div>
                            <button type="submit" class="flex-grow md:flex-grow-0 bg-orange-500 text-white px-10 py-4 rounded-2xl font-black uppercase tracking-wider hover:bg-gray-900 hover:shadow-lg transition-all active:scale-95">
                                Confirmer la commande 🚀
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        {{-- SECTION B : L'HISTORIQUE (Grid de Cards) --}}
        <div class="mb-10">
            <h2 class="text-3xl font-black text-gray-900 uppercase tracking-tighter">
                Mes <span class="text-orange-500">Commandes</span> Passées
            </h2>
            <p class="text-gray-500">Retrouvez le détail de vos festins précédents.</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($mesCommandes as $commande)
                <div class="group bg-white rounded-3xl p-6 shadow-sm border border-gray-100 hover:shadow-xl hover:border-orange-200 transition-all duration-300 relative">
                    
                    {{-- Badge Statut Dynamique --}}
                    <div class="absolute top-4 right-4">
                        @php
                            $color = match($commande->statut) {
                                'prête' => 'bg-green-100 text-green-600',
                                'en préparation' => 'bg-blue-100 text-blue-600',
                                'annulée' => 'bg-red-100 text-red-600',
                                default => 'bg-orange-100 text-orange-600'
                            };
                        @endphp
                        <span class="text-[10px] font-black uppercase tracking-tighter px-3 py-1 rounded-full {{ $color }}">
                            {{ $commande->statut }}
                        </span>
                    </div>

                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-16 h-16 bg-gray-50 rounded-2xl flex items-center justify-center group-hover:bg-orange-50 transition-colors">
                            <span class="text-2xl font-bold">🍔</span>
                        </div>
                        <div>
                            <h3 class="font-black text-gray-900 group-hover:text-orange-500 transition-colors">{{ $commande->burger->nom }}</h3>
                            <p class="text-xs text-gray-400 font-medium">Commande #{{ $commande->id }}</p>
                        </div>
                    </div>

                    <div class="flex justify-between items-end pt-4 border-t border-gray-50">
                        <div>
                            <p class="text-[10px] text-gray-400 uppercase font-bold tracking-widest">Total payé</p>
                            <p class="text-xl font-black text-gray-900">{{ number_format($commande->prix_total, 0, ',', ' ') }} F</p>
                        </div>
                        
                        @if($commande->statut === 'prête')
                            <a href="{{ route('client.paiement') }}" class="text-orange-500 hover:text-gray-900 transition-colors">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                            </a>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full py-20 text-center bg-white rounded-3xl border-2 border-dashed border-gray-100">
                    <p class="text-gray-400 font-medium">Vous n'avez pas encore de commandes. C'est le moment de craquer !</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection