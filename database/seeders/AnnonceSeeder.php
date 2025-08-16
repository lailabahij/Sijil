<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AnnonceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    // php artisan make:seeder AnnonceSeeder

    public function run(): void
    {
        DB::table('annonces')->insert([
            [
                'titre' => 'Appartement à vendre',
                'description' => 'Bel appartement neuf de 100m² au centre-ville.',
                'type' => 'Appartement',
                'ville' => 'Casablanca',
                'superficie' => 100,
                'neuf' => true,
                'prix' => 1200000,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'titre' => 'Studio meublé à louer',
                'description' => 'Studio moderne et bien équipé, proche des commodités.',
                'type' => 'Appartement',
                'ville' => 'Marrakech',
                'superficie' => 40,
                'neuf' => false,
                'prix' => 3500,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'titre' => 'Terrain à vendre',
                'description' => 'Terrain de 500m² idéal pour un projet immobilier.',
                'type' => 'Appartement',
                'ville' => 'Rabat',
                'superficie' => 500,
                'neuf' => false,
                'prix' => 2500000,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);

    }
}

