<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    use HasFactory;

    // Ajoute ces lignes pour autoriser l'enregistrement de ces colonnes
    protected $fillable = [
        'user_id',
        'burger_id',
        'quantite',
        'prix_total',
        'statut',
    ];

    // N'oublie pas de vérifier tes relations si elles sont là
    public function burger()
    {
        return $this->belongsTo(Burger::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}