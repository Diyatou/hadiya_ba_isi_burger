@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-8 rounded-2xl shadow-sm">
            <h2 class="text-3xl font-black mb-8 uppercase">Gestion des <span class="text-orange-500">Commandes Globales</span></h2>

            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b">
                        <th class="py-4 font-bold uppercase text-xs text-gray-400">Client</th>
                        <th class="py-4 font-bold uppercase text-xs text-gray-400">Burger</th>
                        <th class="py-4 font-bold uppercase text-xs text-gray-400">Quantité</th>
                        <th class="py-4 font-bold uppercase text-xs text-gray-400">Total</th>
                        <th class="py-4 font-bold uppercase text-xs text-gray-400">Statut</th>
                        <th class="py-4 font-bold uppercase text-xs text-gray-400">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($commandes as $commande)
                    <tr class="border-b hover:bg-gray-50 transition">
                        <td class="py-4 font-bold">{{ $commande->user->name }}</td>
                        <td class="py-4">{{ $commande->burger->nom }}</td>
                        <td class="py-4">{{ $commande->quantite }}</td>
                        <td class="py-4 font-black text-orange-600">{{ number_format($commande->prix_total, 0, ',', ' ') }} F</td>
                        <td class="py-4">
                            <span class="px-3 py-1 rounded-full text-xs font-bold uppercase {{ $commande->statut === 'en attente' ? 'bg-orange-100 text-orange-600' : 'bg-green-100 text-green-600' }}">
                                {{ $commande->statut }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
    <form action="{{ route('admin.commandes.updateStatus', $commande->id) }}" method="POST">
        @csrf
        @method('PATCH')
        <select name="statut" onchange="this.form.submit()" 
    class="rounded-full text-xs font-bold {{ $commande->est_paye ? 'bg-green-100 text-green-700' : 'bg-gray-100' }}"
    {{ $commande->est_paye ? 'disabled' : '' }}>
    
    <option value="en attente" {{ $commande->statut == 'en attente' ? 'selected' : '' }}>En attente</option>
    <option value="en préparation" {{ $commande->statut == 'en préparation' ? 'selected' : '' }}>En préparation</option>
    <option value="prête" {{ $commande->statut == 'prête' ? 'selected' : '' }}>Prête</option>
    <option value="payée" {{ $commande->statut == 'payée' ? 'selected' : '' }}>Payée (Espèces)</option>
</select>
    </form>
</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection