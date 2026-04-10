<x-app-layout>
    <div class="bg-orange-500 py-16 text-white">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h1 class="text-5xl font-extrabold mb-4">ISI BURGER</h1>
            <p class="text-xl">Commandez les meilleurs burgers de Dakar en un clic !</p>
        </div>
    </div>

    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-gray-800 mb-8">Notre Carte</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($burgers as $burger)
                    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-xl transition-all duration-300">
                        <div class="h-48 overflow-hidden bg-gray-200">
                            <img src="{{ asset('images/' . $burger->image) }}"
                                 alt="{{ $burger->nom }}"
                                 class="w-full h-full object-cover"
                                 onerror="this.src='https://placehold.co/600x400?text=Burger+Image'">
                        </div>

                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-900">{{ $burger->nom }}</h3>
                            <p class="text-gray-500 text-sm mt-2 mb-4 h-10">{{ Str::limit($burger->description, 60) }}</p>

                            <div class="flex items-center justify-between">
                                <span class="text-2xl font-black text-orange-600">{{ number_format($burger->prix, 0, ',', ' ') }} F</span>
                                <button class="bg-black text-white px-6 py-2 rounded-full font-semibold hover:bg-orange-600 transition">
                                    Commander
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
