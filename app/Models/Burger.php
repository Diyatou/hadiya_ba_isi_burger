<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Burger extends Model
{
    use HasFactory;

    // Ajoute cette ligne pour autoriser l'enregistrement de ces colonnes
    protected $fillable = [
        'nom',
        'prix',
        'description',
        'image'
    ];
}