@extends('layouts.app')

@section('content')
<div class="py-12 bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <h2 class="text-3xl font-black mb-10 uppercase">Dashboard <span class="text-orange-500">Live</span></h2>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
                <p class="text-gray-400 text-xs font-black uppercase mb-1">Chiffre d'Affaires</p>
                <h3 class="text-2xl font-black text-gray-800">{{ number_format($chiffreAffaires, 0, ',', ' ') }} <span class="text-sm">FCFA</span></h3>
            </div>

            <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
                <p class="text-gray-400 text-xs font-black uppercase mb-1">Volume Total</p>
                <h3 class="text-2xl font-black text-gray-800">{{ $totalCommandes }} <span class="text-sm">Commandes</span></h3>
            </div>

            <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 text-orange-600">
                <p class="text-gray-400 text-xs font-black uppercase mb-1">Burger Star 🔥</p>
                <h3 class="text-xl font-black">{{ $nomBurgerStar }}</h3>
            </div>

            <div class="bg-orange-100 p-6 rounded-3xl border-2 border-orange-200">
        <p class="text-orange-800 text-xs font-black uppercase">Commandes du Jour</p>
        <h3 class="text-3xl font-black">{{ $commandesJour }}</h3>
    </div>
    
    <div class="bg-green-100 p-6 rounded-3xl border-2 border-green-200">
        <p class="text-green-800 text-xs font-black uppercase">Recettes Journalières</p>
        <h3 class="text-3xl font-black">{{ number_format($recettesJournalieres, 0, ',', ' ') }} FCFA</h3>
    </div>

    <div class="bg-blue-100 p-6 rounded-3xl border-2 border-blue-200">
        <p class="text-blue-800 text-xs font-black uppercase">Validées (Payées)</p>
        <h3 class="text-3xl font-black">{{ $commandesValideesJour }}</h3>
    </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="bg-white p-8 rounded-3xl shadow-sm">
                <h4 class="font-bold mb-6">Évolution du Chiffre d'Affaires </h4>
                <canvas id="ventesChart"></canvas>
            </div>

            <div class="bg-white p-8 rounded-3xl shadow-sm">
                <h4 class="font-bold mb-6">Répartition des ventes par Burger</h4>
                <canvas id="burgerPieChart"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- Stockage des données pour JS (Zéro rouge dans VS Code) --}}
<div id="js-stats" 
     data-labels='@json($labels)' 
     data-ventes='@json($dataVentes)' 
     data-burgers='@json($labelsBurgers)' 
     data-counts='@json($dataBurgers)'>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const dataNode = document.getElementById('js-stats');
        const labels = JSON.parse(dataNode.dataset.labels);
        const ventes = JSON.parse(dataNode.dataset.ventes);

        // Graphique Linéaire
        new Chart(document.getElementById('ventesChart'), {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Ventes (FCFA)',
                    data: ventes,
                    borderColor: '#f97316',
                    backgroundColor: 'rgba(249, 115, 22, 0.1)',
                    fill: true,
                    tension: 0.4
                }]
            }
        });

        // Graphique Circulaire
        new Chart(document.getElementById('burgerPieChart'), {
            type: 'doughnut',
            data: {
                labels: JSON.parse(dataNode.dataset.burgers),
                datasets: [{
                    data: JSON.parse(dataNode.dataset.counts),
                    backgroundColor: ['#f97316', '#fbbf24', '#10b981', '#3b82f6', '#6366f1']
                }]
            },
            options: { plugins: { legend: { position: 'bottom' } } }
        });
    });
</script>
@endsection