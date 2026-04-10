<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BurgerController;
use App\Http\Controllers\CommandeController;
use Illuminate\Support\Facades\Route;

// --- 1. ACCUEIL ---
Route::get('/', function () {
    $burgers = \App\Models\Burger::all();
    return view('welcome', compact('burgers'));
})->name('home');

// --- 2. AUTHENTIFICATION DE BASE ---
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Profil utilisateur
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // --- ROUTES POUR TOUS LES CLIENTS CONNECTÉS ---
    // C'est ici qu'on met la commande pour que TOUT LE MONDE puisse cliquer
    // La route qui affiche le récapitulatif
Route::get('/mes-commandes', [CommandeController::class, 'index'])->name('commandes.index');

// La route qui reçoit le clic du bouton "Commander" depuis l'accueil
Route::post('/commander', [CommandeController::class, 'store'])->name('commandes.store');

// La route qui valide définitivement la commande
Route::post('/commandes/confirmer', [CommandeController::class, 'confirmer'])->name('commandes.confirmer');
// Le client puisse voir sa facture 
Route::get('/ma-facture/{id}', [CommandeController::class, 'genererFacture'])
    ->name('commandes.facture.client')
    ->middleware('auth');

    // Route pour l'espace paiement du client
Route::get('/mon-paiement', [App\Http\Controllers\CommandeController::class, 'paiementClient'])
    ->name('client.paiement')
    ->middleware('auth');


    // --- 3. ROUTES RÉSERVÉES AU GESTIONNAIRE ---
    Route::middleware(['gestionnaire'])->group(function () {
        // CRUD Burgers
        Route::resource('burgers', BurgerController::class);

        // Route pour la page des statistiques
        Route::get('/admin/statistiques', [App\Http\Controllers\CommandeController::class, 'statistiques'])->name('gestionnaire.stats');
        
        // Gestion des commandes globales
        Route::get('/admin/commandes', [CommandeController::class, 'adminIndex'])->name('admin.commandes.index');
        Route::patch('/admin/commandes/{commande}/status', [CommandeController::class, 'updateStatus'])->name('admin.commandes.updateStatus');

        
    });
});

require __DIR__.'/auth.php';