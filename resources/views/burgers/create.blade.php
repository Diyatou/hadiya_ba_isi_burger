@vite(['resources/css/app.css', 'resources/js/app.js'])

<div class="py-12 bg-gray-50 min-h-screen">
    <div class="max-w-3xl mx-auto bg-white p-8 rounded-2xl shadow-lg border border-gray-100">
        
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-2xl font-black text-gray-800">Ajouter un <span class="text-orange-500">Nouveau Burger</span></h1>
            <a href="{{ route('burgers.index') }}" class="text-sm font-bold text-gray-400 hover:text-gray-600 underline">Annuler</a>
        </div>

        <form action="{{ route('burgers.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Nom du burger</label>
                <input type="text" name="nom" placeholder="Ex: Royal Cheese" class="w-full border-gray-300 rounded-xl focus:ring-orange-500 focus:border-orange-500 shadow-sm" required>
            </div>

            <div class="grid grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Prix (FCFA)</label>
                    <input type="number" name="prix" placeholder="2500" class="w-full border-gray-300 rounded-xl focus:ring-orange-500 focus:border-orange-500 shadow-sm" required>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Image du produit</label>
                    <input type="file" name="image" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100">
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Description des ingrédients</label>
                <textarea name="description" rows="4" placeholder="Décrivez le burger..." class="w-full border-gray-300 rounded-xl focus:ring-orange-500 focus:border-orange-500 shadow-sm" required></textarea>
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full bg-orange-500 text-white py-4 rounded-xl font-bold text-lg hover:bg-orange-600 transition shadow-lg transform hover:-translate-y-1">
                    Enregistrer le Burger
                </button>
            </div>
        </form>

    </div>
</div>