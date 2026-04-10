@vite(['resources/css/app.css', 'resources/js/app.js'])

<div class="bg-gray-50 min-h-screen p-8">
    <div class="max-w-7xl mx-auto bg-white shadow-lg rounded-2xl p-6 border border-gray-100">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-black text-gray-800 uppercase tracking-tight">
                Gestion des <span class="text-orange-500">Burgers</span>
            </h1>
            <div class="space-x-4">
                <a href="/" class="text-sm font-bold text-gray-500 hover:text-orange-500 transition">← Retour Boutique</a>
                <a href="{{ route('burgers.create') }}" class="bg-orange-500 text-white px-6 py-3 rounded-xl font-bold hover:bg-orange-600 shadow-md transition">
                    + Ajouter un burger
                </a>
            </div>
        </div>

        <div class="overflow-hidden rounded-xl border border-gray-200">
            <table class="w-full text-left">
    <thead class="bg-gray-800 text-white">
        <tr>
            <th class="p-4 font-bold uppercase text-xs">Image</th>
            <th class="p-4 font-bold uppercase text-xs">Nom du Burger</th>
            <th class="p-4 font-bold uppercase text-xs">Description</th> <th class="p-4 font-bold uppercase text-xs text-right">Prix</th>
            <th class="p-4 font-bold uppercase text-xs text-center">Actions</th>
        </tr>
    </thead>
    <tbody class="divide-y divide-gray-200">
        @foreach($burgers as $burger)
        <tr class="hover:bg-gray-50 transition">
            <td class="p-4">
                <img src="{{ asset('images/' . $burger->image) }}" class="w-20 h-12 object-cover rounded-lg shadow-sm border">
            </td>
            
            <td class="p-4 font-bold text-gray-900">
                {{ $burger->nom }}
            </td>

            <td class="p-4 text-xs text-gray-500 max-w-xs">
                {{ Str::limit($burger->description, 60) }}
            </td>

            <td class="p-4 text-right font-black text-orange-600">
                {{ number_format($burger->prix, 0, ',', ' ') }} F
            </td>

            <td class="p-4 text-center space-x-3">
                <a href="{{ route('burgers.edit', $burger->id) }}" class="text-blue-600 font-bold hover:underline text-sm">Modifier</a>
                <form action="{{ route('burgers.destroy', $burger->id) }}" method="POST" class="inline">
                    @csrf @method('DELETE')
                    <button class="text-red-500 font-bold hover:underline text-sm" onclick="return confirm('Supprimer ce burger ?')">Supprimer</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
        </div>
    </div>
</div>