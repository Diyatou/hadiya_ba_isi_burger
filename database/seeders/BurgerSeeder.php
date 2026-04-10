<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Burger;

class BurgerSeeder extends Seeder
{
    public function run(): void
    {
        $burgers = [
            [
                'nom' => 'Classic Cheese',
                'prix' => 2500,
                'description' => 'Bœuf grillé, cheddar fondant, cornichons et sauce maison.',
                'image' => 'classique.jpg',
                'stock' => 50,
            ],
            [
                'nom' => 'Le Gourmet BBQ',
                'prix' => 3500,
                'description' => 'Bœuf, bacon croustillant, oignons caramélisés et sauce BBQ.',
                'image' => 'bbq.webp',
                'stock' => 30,
            ],
            [
                'nom' => 'Veggie Delight',
                'prix' => 3000,
                'description' => 'Galette de pois chiches, avocat, salade et tomates fraîches.',
                'image' => 'vegetarien.jpg',
                'stock' => 20,
            ],
            [
                'nom' => 'Le Double King',
                'prix' => 4500,
                'description' => 'Double steak, double fromage, pour les grosses faims.',
                'image' => 'double_smash.jpg',
                'stock' => 15,
            ],
            [
                'nom' => 'Le Poulet Pimenté',
                'prix' => 5000,
                'description' => 'Filet de poulet grillé, jalapeños, pepper jack, sauce chipotle.',
                'image' => 'poulet pimenté.jpg',
                'stock' => 5,
            ],
        ];

        foreach ($burgers as $burger) {
            Burger::create($burger);
        }
    }
}
