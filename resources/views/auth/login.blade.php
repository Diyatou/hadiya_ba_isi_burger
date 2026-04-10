<x-guest-layout>
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-50 font-sans">
        
        <div class="mb-8">
    <a href="/" class="flex items-center space-x-2">
                             <img src="{{ asset('images/logoBurger.png') }}" alt="ISI BURGER Logo" class="h-28 md:h-32 w-auto object-contain transition-transform hover:scale-110">
    </a>
</div>

        <div class="w-full sm:max-w-md mt-6 px-8 py-10 bg-white shadow-xl shadow-gray-200/50 rounded-3xl border border-gray-100">
            
            <div class="mb-8 text-center">
                <h2 class="text-2xl font-bold text-gray-900">Bon retour !</h2>
                <p class="text-gray-500 text-sm mt-2">Connectez-vous pour passer votre commande.</p>
            </div>

            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-bold text-gray-700 mb-1">Email</label>
                    <input id="email" class="block mt-1 w-full rounded-xl border-gray-200 focus:border-orange-500 focus:ring-orange-500 shadow-sm transition" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div class="mt-6">
                    <label for="password" class="block text-sm font-bold text-gray-700 mb-1">Mot de passe</label>
                    <input id="password" class="block mt-1 w-full rounded-xl border-gray-200 focus:border-orange-500 focus:ring-orange-500 shadow-sm transition"
                                    type="password"
                                    name="password"
                                    required autocomplete="current-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div class="block mt-4">
                    <label for="remember_me" class="inline-flex items-center">
                        <input id="remember_me" type="checkbox" class="rounded-md border-gray-300 text-orange-500 shadow-sm focus:ring-orange-500" name="remember">
                        <span class="ms-2 text-sm text-gray-500 italic">Se souvenir de moi</span>
                    </label>
                </div>

                <div class="flex flex-col items-center mt-8 space-y-4">
                    <button type="submit" class="w-full bg-black text-white py-4 rounded-full font-bold hover:bg-orange-600 shadow-lg shadow-orange-200 transition transform hover:scale-[1.02] active:scale-95 uppercase tracking-widest text-xs">
                        Se connecter
                    </button>

                    @if (Route::has('password.request'))
                        <a class="text-sm text-gray-400 hover:text-orange-500 transition underline decoration-dotted" href="{{ route('password.request') }}">
                            Mot de passe oublié ?
                        </a>
                    @endif
                </div>
            </form>

            <div class="mt-10 pt-6 border-t border-gray-100 text-center">
                <p class="text-sm text-gray-500">
                    Pas encore de compte ? 
                    <a href="{{ route('register') }}" class="font-bold text-orange-500 hover:text-orange-600 transition">S'inscrire gratuitement</a>
                </p>
            </div>
        </div>

        <footer class="mt-8 text-gray-400 text-[10px] uppercase tracking-widest font-medium">
            © 2026 ISI BURGER - Le goût avant tout
        </footer>
    </div>
</x-guest-layout>