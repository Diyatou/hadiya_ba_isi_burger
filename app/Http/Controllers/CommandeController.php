<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use App\Models\Burger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log; 
use App\Mail\CommandeConfirmee;
use App\Mail\FactureDisponible;

class CommandeController extends Controller
{
    /**
     * Étape 1 : Sélection du burger (Session)
     */
    public function store(Request $request)
    {
        $burgerId = $request->input('burger_id');
        $request->session()->put('burger_selection', $burgerId);
        $request->session()->save(); 

        return redirect()->route('commandes.index');
    }

    /**
     * Étape 2 : Affichage du panier et de l'historique
     */
    public function index(Request $request)
    {
        $idSelectionne = session('burger_selection');
        $burgerChoisi = null;
        if ($idSelectionne) {
            $burgerChoisi = \App\Models\Burger::find($idSelectionne);
        }

        $mesCommandes = \App\Models\Commande::where('user_id', Auth::id())
                            ->with('burger')
                            ->latest()
                            ->get();

        return view('commandes.index', compact('burgerChoisi', 'mesCommandes'));
    }

    /**
     * Étape 3 : Validation réelle de la commande (Côté Client)
     * Automatisation : Envoi d'un mail de confirmation
     */
    public function confirmer(Request $request)
    {
        $request->validate([
            'burger_id' => 'required|exists:burgers,id',
            'quantite' => 'required|integer|min:1',
        ]);

        $burger = \App\Models\Burger::findOrFail($request->burger_id);
        $prixTotal = $burger->prix * $request->quantite;

        $commande = \App\Models\Commande::create([
            'user_id' => Auth::id(),
            'burger_id' => $burger->id,
            'quantite' => $request->quantite,
            'prix_total' => $prixTotal,
            'statut' => 'en attente',
        ]);

        session()->forget('burger_selection');

        // --- AUTOMATISATION : Email de confirmation ---
        try {
            Mail::to(Auth::user())->send(new CommandeConfirmee($commande));
        } catch (\Exception $e) {
    \Illuminate\Support\Facades\Log::error("Erreur : " . $e->getMessage());
}

        return redirect()->route('commandes.index')->with('success', 'Commande enregistrée ! Un mail de confirmation vous a été envoyé.');
    }

    /**
     * Gestionnaire : Liste des commandes
     */
    public function adminIndex()
    {
        $commandes = Commande::with(['user', 'burger'])->latest()->get();
        return view('gestionnaire.commandes', compact('commandes'));
    }

    /**
     * Gestionnaire : Changement de statut
     * Automatisation : Envoi de la facture quand "prête"
     */
    public function updateStatus(Request $request, $id)
    {
        $commande = Commande::with(['user', 'burger'])->findOrFail($id);
        $nouveauStatut = $request->statut;

        $commande->statut = $nouveauStatut;

        if ($nouveauStatut === 'payée') {
            $commande->est_paye = true;
            $commande->date_paiement = now();
        }

        $commande->save();

        // --- AUTOMATISATION : Facture quand la commande est prête ---
        if ($nouveauStatut === 'prête') {
            try {
                Mail::to($commande->user)->send(new FactureDisponible($commande));
            } catch (\Exception $e) {
    \Illuminate\Support\Facades\Log::error("Erreur : " . $e->getMessage());
}

            // Redirection vers la vue facture pour impression gestionnaire
            return redirect()->route('admin.commandes.facture', $commande->id)
                             ->with('success', 'Commande prête ! Facture envoyée au client.');
        }

        return back()->with('success', 'Statut mis à jour avec succès !');
    }

    /**
     * Affichage de la facture (Vue Navigateur)
     */
    public function genererFacture($id) 
    {
        $commande = Commande::with(['user', 'burger'])->findOrFail($id);
        // Utilise bien ton chemin : views/commandes/facture.blade.php
        return view('commandes.facture', compact('commande'));
    }

    /**
     * Statistiques du tableau de bord
     */
    public function statistiques()
{
    $aujourdhui = now()->format('Y-m-d');
    // On définit les statuts une fois pour être sûre qu'ils sont identiques partout
    $statutsValides = ['prête', 'payée', 'livré'];

    // 1. Commandes du jour
    $commandesJour = Commande::whereDate('created_at', $aujourdhui)->count();

    // 2. Commandes validées/payées du jour
    $commandesValideesJour = Commande::whereDate('created_at', $aujourdhui)
        ->whereIn('statut', $statutsValides)->count();

    // 3. Recettes du jour
    $recettesJournalieres = Commande::whereDate('created_at', $aujourdhui)
        ->whereIn('statut', $statutsValides)->sum('prix_total');

    // 4. Chiffre d'Affaires Global (Celui qui affiche 66 300)
    $chiffreAffaires = Commande::whereIn('statut', $statutsValides)->sum('prix_total');

    $totalCommandes = Commande::count();

    // 5. Burger Star
    $burgerGagnant = Commande::select('burger_id', DB::raw('COUNT(*) as total'))
        ->groupBy('burger_id')
        ->orderBy('total', 'desc')
        ->first();
    $nomBurgerStar = $burgerGagnant ? Burger::find($burgerGagnant->burger_id)->nom : 'N/A';

    // 6. Graphique 7 jours (SYNCHRONISÉ)
    $ventesSeptJours = Commande::whereIn('statut', $statutsValides)
        ->select(
            DB::raw('DATE(created_at) as date'), 
            DB::raw('SUM(prix_total) as total')
        )
        // Correction ici : On prend à partir du début de journée d'il y a 7 jours
        ->whereDate('created_at', '>=', now()->subDays(7)->startOfDay())
        ->groupBy('date')
        ->orderBy('date')
        ->get();

        

    $labels = $ventesSeptJours->pluck('date');
    $dataVentes = $ventesSeptJours->pluck('total');

    // 7. Répartition
    $repartitionBurgers = Commande::select('burger_id', DB::raw('count(*) as count'))
        ->with('burger')
        ->groupBy('burger_id')
        ->get();

    $labelsBurgers = $repartitionBurgers->pluck('burger.nom');
    $dataBurgers = $repartitionBurgers->pluck('count');

    return view('gestionnaire.stats', compact(
        'commandesJour', 'commandesValideesJour', 'recettesJournalieres', 
        'chiffreAffaires', 'totalCommandes', 'nomBurgerStar', 
        'labels', 'dataVentes', 'labelsBurgers', 'dataBurgers'
    ));
}

    /**
     * Validation rapide du paiement
     */
    public function validerPaiement($id)
    {
        $commande = Commande::findOrFail($id);

        if ($commande->statut === 'payée') {
            return back()->with('error', 'Cette commande est déjà réglée.');
        }

        $commande->update([
            'statut' => 'payée',
            'est_paye' => true,
            'date_paiement' => now(),
        ]);

        return back()->with('success', 'Paiement en espèces enregistré avec succès.');
    }

    public function paiementClient()
{
    // On ne récupère que les commandes qui nécessitent un paiement ou sont déjà réglées
    $mesPaiements = Commande::where('user_id', Auth::id())
                            ->whereIn('statut', ['prête', 'payée'])
                            ->with('burger')
                            ->latest()
                            ->get();

    return view('client.paiement', compact('mesPaiements'));
}
}