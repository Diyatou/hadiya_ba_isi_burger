<?php

namespace App\Http\Controllers;

use App\Models\Burger;
use Illuminate\Http\Request;

class BurgerController extends Controller
{

public function create()
{
    return view('burgers.create');
}

public function store(Request $request)
{
    // 1. Validation des données
    $request->validate([
        'nom' => 'required|string|max:255',
        'prix' => 'required|numeric',
        'description' => 'required',
        'image' => 'nullable|image|mimes:jpeg,png,webp,jpg|max:2048', // Validation de l'image
    ]);

    // 2. Gestion de l'image (si une image est téléchargée)
    $imageName = 'default_burger.jpg'; // Image par défaut
    if ($request->hasFile('image')) {
        $imageName = time() . '.' . $request->image->extension();
        $request->image->move(public_path('images'), $imageName);
    }

    // 3. Création dans la base de données
    Burger::create([
        'nom' => $request->nom,
        'prix' => $request->prix,
        'description' => $request->description,
        'image' => $imageName,
    ]);

    // 4. Redirection avec un message de succès
    return redirect()->route('burgers.index')->with('success', 'Nouveau burger ajouté !');
}

public function destroy($id)
{
    $burger = \App\Models\Burger::findOrFail($id);
    $burger->delete();

    return redirect()->back()->with('success', 'Burger supprimé avec succès !');
}

public function edit($id)
{
    $burger = \App\Models\Burger::findOrFail($id);
    return view('burgers.edit', compact('burger'));
}

public function update(Request $request, $id)
{
    $burger = \App\Models\Burger::findOrFail($id);

    // 1. Validation
    $request->validate([
        'nom' => 'required|string|max:255',
        'prix' => 'required|numeric',
        'description' => 'required',
        'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    // 2. Préparation des données à mettre à jour
    $data = [
        'nom' => $request->nom,
        'prix' => $request->prix,
        'description' => $request->description,
    ];

    // 3. Gestion de la nouvelle image
    if ($request->hasFile('image')) {
        // Supprimer l'ancienne image du dossier public/images si elle existe et n'est pas l'image par défaut
        if ($burger->image && $burger->image != 'default_burger.jpg' && file_exists(public_path('images/' . $burger->image))) {
            unlink(public_path('images/' . $burger->image));
        }

        // Enregistrer la nouvelle image
        $imageName = time() . '.' . $request->image->extension();
        $request->image->move(public_path('images'), $imageName);
        
        // Ajouter le nouveau nom d'image aux données à enregistrer
        $data['image'] = $imageName;
    }

    // 4. Mise à jour globale
    $burger->update($data);

    return redirect()->route('burgers.index')->with('success', 'Burger et image mis à jour !');
}

 public function index()
{
    $burgers = \App\Models\Burger::all();
    return view('burgers.index', compact('burgers'));
}

    //
}
