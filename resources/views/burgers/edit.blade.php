@vite(['resources/css/app.css', 'resources/js/app.js'])

<div class="py-12 bg-gray-50 min-h-screen">
    <div class="max-w-3xl mx-auto bg-white p-8 rounded-2xl shadow-lg border border-gray-100">
        <h1 class="text-2xl font-black mb-6 text-gray-800">Modifier le burger : <span class="text-orange-500">{{ $burger->nom }}</span></h1>

        <form action="{{ route('burgers.update', $burger->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Nom du burger</label>
                <input type="text" name="nom" value="{{ $burger->nom }}" class="w-full border-gray-300 rounded-xl focus:ring-orange-500 focus:border-orange-500 shadow-sm" required>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Prix (FCFA)</label>
                    <input type="number" name="prix" value="{{ $burger->prix }}" class="w-full border-gray-300 rounded-xl focus:ring-orange-500 focus:border-orange-500 shadow-sm" required>
                </div>
                <div class="grid grid-cols-2 gap-6">
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-2">Image actuelle</label>
        <div class="relative w-32 h-20">
            <img src="{{ asset('images/' . $burger->image) }}" class="w-full h-full object-cover rounded-lg border shadow-sm">
        </div>
    </div>

    <div>
        <label class="block text-sm font-bold text-gray-700 mb-2">Remplacer l'image (Optionnel)</label>
        <input type="file" name="image" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100">
        <p class="text-xs text-gray-400 mt-1 italic text-orange-500">Laissez vide pour conserver l'image actuelle.</p>
    </div>
</div>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Description</label>
                <textarea name="description" rows="3" class="w-full border-gray-300 rounded-xl focus:ring-orange-500 focus:border-orange-500 shadow-sm" required>{{ $burger->description }}</textarea>
            </div>

            <div class="flex items-center space-x-4 pt-4">
                <button type="submit" class="bg-orange-500 text-white px-8 py-3 rounded-xl font-bold hover:bg-orange-600 transition shadow-md">
                    Enregistrer les modifications
                </button>
                <a href="{{ route('burgers.index') }}" class="text-gray-500 font-bold hover:underline">Annuler</a>
            </div>
        </form>
    </div>
</div>