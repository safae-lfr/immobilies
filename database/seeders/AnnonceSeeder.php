<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AnnonceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('annonces')->insert([
            [
                'titre' => 'Appartement moderne centre ville',
                'image' => 'images/appartement1.jpg',
                'description' => 'Bel appartement lumineux de 3 pièces.',
                'type' => 'Appartement',
                'ville' => 'Casablanca',
                'superficie' => '75m2',
                'prix' => 1200000.00,
                'neuf' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'titre' => 'Magasin en zone commerciale',
                'image' => null,
                'description' => 'Local commercial 50m2.',
                'type' => 'Magasin',
                'ville' => 'Rabat',
                'superficie' => '50m2',
                'prix' => 750000.00,
                'neuf' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
