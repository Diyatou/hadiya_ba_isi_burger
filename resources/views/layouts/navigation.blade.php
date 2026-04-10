<nav class="bg-white border-b border-gray-100 shadow-sm sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- On supprime les paddings verticaux et on centre tout avec flex --}}
        <div class="flex justify-between items-center h-20"> {{-- Ajuste h-20 si tu veux encore plus fin --}}
            
            <div class="flex items-center">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center">
                        {{-- On réduit légèrement la hauteur pour supprimer le vide --}}
                        <img src="{{ asset('images/logoBurger.png') }}" 
                             alt="ISI BURGER Logo" 
                             class="h-16 md:h-20 w-auto object-contain transition-transform hover:scale-105">
                    </a>
                </div>

                <div class="hidden sm:ml-10 sm:flex items-center">
                    <a href="{{ route('home') }}" class="text-sm font-bold text-gray-500 hover:text-orange-500 transition duration-150">
                        Accueil
                    </a>
                </div>
            </div>

            <div class="flex items-center">
                <div class="relative flex items-center">
                    <a href="{{ route('commandes.index') }}" class="p-2 text-gray-600 hover:text-orange-500 transition leading-none">
                        <span class="text-2xl">🛒</span>
                        
                        @auth
                            @php
                                $count = \App\Models\Commande::where('user_id', auth()->id())->count();
                            @endphp

                            @if($count > 0)
                                <span class="absolute top-0 right-0 flex h-5 w-5 items-center justify-center rounded-full bg-orange-600 text-[10px] font-bold text-white shadow-sm">
                                    {{ $count }}
                                </span>
                            @endif
                        @endauth
                    </a>
                </div>
            </div>
        </div>
    </div>
</nav>