<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>ISI BURGER - Le Goût de l'Artisanat</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
        
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased bg-gray-50 font-sans">

        <nav class="bg-white border-b border-gray-200 shadow-sm sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <div class="flex items-center space-x-8">
                        <div class="flex-shrink-0 flex items-center">
                            <a href="{{ route('home') }}" class="flex items-center space-x-2">
                             <img src="{{ asset('images/logoBurger.png') }}" alt="ISI BURGER Logo" class="h-28 md:h-32 w-auto object-contain transition-transform hover:scale-110">
                             </a>
                        </div>

                        <div class="hidden md:flex items-center space-x-6">
                            @auth
                                @if(auth()->user()->role === 'gestionnaire')
                                    <a href="{{ route('burgers.index') }}" class="text-sm font-bold text-orange-600 hover:text-orange-700">🍔 Gestion Produits</a>
                                    <a href="{{ route('admin.commandes.index') }}" class="text-sm font-medium text-gray-600 hover:text-orange-500">Commandes Globales</a>
                                    <a href="{{ route('gestionnaire.stats') }}" class="text-sm font-medium text-gray-600 hover:text-orange-500">Statistiques</a>
                                @else
                                    <a href="/" class="text-sm font-medium text-orange-500 border-b-2 border-orange-500 pb-1">Catalogue</a>
                                    <a href="{{ route('commandes.index') }}" class="text-sm font-medium text-gray-600 hover:text-orange-500">Mes Commandes</a>
                                    <a href="{{ route('client.paiement') }}" class="text-sm font-medium text-gray-600 hover:text-orange-500">Paiements</a>
                                @endif
                            @else
                                <a href="/" class="text-sm font-medium text-orange-500 border-b-2 border-orange-500 pb-1">Notre Carte</a>
                            @endauth
                        </div>
                    </div>

                    <div class="flex items-center space-x-6">
                        @if (Route::has('login'))
                            @auth
                                <div class="flex items-center space-x-4">
                                    <span class="text-[10px] text-gray-400 bg-gray-100 px-2 py-1 rounded-full uppercase font-black tracking-widest border">
                                        {{ auth()->user()->role }}
                                    </span>
                                    
                                    <span class="text-sm font-semibold text-gray-700">{{ auth()->user()->name }}</span>

                                    <form method="POST" action="{{ route('logout') }}" class="inline">
                                        @csrf
                                        <button type="submit" class="text-sm font-semibold text-red-500 hover:text-red-700 transition">
                                            Déconnexion
                                        </button>
                                    </form>
                                </div>
                            @else
                                <a href="{{ route('login') }}" class="text-sm font-semibold text-gray-600 hover:text-orange-500">Connexion</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="ml-4 px-5 py-2 bg-orange-500 text-white text-sm font-bold rounded-full hover:bg-orange-600 shadow-md transition transform hover:scale-105">S'inscrire</a>
                                @endif
                            @endauth
                        @endif
                    </div>
                </div>
            </div>
        </nav>

        <header class="relative bg-white overflow-hidden border-b border-gray-100 bg-gradient-to-b from-white to-orange-50/30">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 md:py-28 text-center">
                <span class="inline-block bg-orange-100 text-orange-600 text-[10px] font-black uppercase tracking-widest px-4 py-1 rounded-full mb-6 border border-orange-200">
                    Bienvenue chez ISI BURGER
                </span>
                <h1 class="text-5xl md:text-7xl font-black text-gray-900 uppercase tracking-tighter leading-none mb-6">
                    L'Artisanat <span class="text-orange-500">Du Goût</span>,<br>
                    Prêt À Savourer.
                </h1>
                <p class="text-lg text-gray-500 mb-10 max-w-2xl mx-auto font-medium">
                    Découvrez nos recettes uniques préparées avec passion pour une expérience inoubliable au cœur de l'artisanat.
                </p>
                
                <div class="flex justify-center mt-4">
                    <div class="animate-bounce p-2 w-10 h-10 border-2 border-orange-500 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </header>

        <main class="py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <div class="flex flex-col md:flex-row justify-between items-end mb-10">
                    <div>
                         <h2 class="text-4xl font-black text-gray-900 uppercase tracking-tight">Commandez en un clic, <span class="text-orange-500">savourez chaque bouchée.</span></h2>
                        <h4 class="text-2xl font-black text-gray-400 uppercase tracking-tight mt-1">Nos Burgers <span class="text-orange-500/50">Artisanaux</span></h4>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    @forelse($burgers as $burger)
                        <div class="bg-white overflow-hidden rounded-2xl shadow-sm border border-gray-100 hover:shadow-xl transition duration-300 group">
                            <div class="relative overflow-hidden">
                                <img src="{{ asset('images/' . $burger->image) }}" alt="{{ $burger->nom }}" class="w-full h-56 object-cover transform group-hover:scale-110 transition duration-500">
                                <div class="absolute top-4 right-4 bg-white/90 backdrop-blur px-3 py-1 rounded-full shadow-sm">
                                    <span class="text-orange-600 font-black">{{ number_format($burger->prix, 0, ',', ' ') }} F</span>
                                </div>
                            </div>

                            <div class="p-6">
                                <h2 class="text-xl font-bold text-gray-800 mb-2">{{ $burger->nom }}</h2>
                                <p class="text-gray-500 text-sm leading-relaxed mb-6">{{ Str::limit($burger->description, 90) }}</p>
                                
                                <div class="flex items-center justify-between mt-auto">
                                    @auth
                                        @if(auth()->user()->role === 'gestionnaire')
                                            <button disabled class="w-full bg-gray-100 text-gray-400 py-3 rounded-xl font-bold cursor-not-allowed">
                                                Vue Gestionnaire
                                            </button>
                                        @else
                                            <form action="{{ route('commandes.store') }}" method="POST" class="w-full">
    @csrf
    <input type="hidden" name="burger_id" value="{{ $burger->id }}">
    <button type="submit" class="w-full bg-black text-white py-3 px-4 rounded-xl font-bold hover:bg-orange-600 transition duration-300">
        Commander
    </button>
</form>
                                        @endif
                                    @else
                                        <a href="{{ route('login') }}" class="w-full bg-black text-white py-3 rounded-xl font-bold hover:bg-orange-600 transition text-center shadow-lg shadow-gray-200">
                                            Connectez-vous pour commander
                                        </a>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full bg-orange-50 border-2 border-dashed border-orange-200 rounded-3xl p-12 text-center">
                            <p class="text-orange-600 font-medium italic">Aucun burger disponible pour le moment.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </main>

        <footer class="bg-white border-t border-gray-100 py-8 mt-12 text-center text-gray-400 text-xs">
            &copy; 2026 ISI BURGER - Projet Universitaire Software Engineering (L3)
        </footer>

    </body>
</html>