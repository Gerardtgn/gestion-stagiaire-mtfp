<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepartementSeeder extends Seeder
{
    public function run(): void
    {
        $departements = [
            'Informatique',
            'Finance',
            'Marketing',
            'Juridique',
            'Ressources Humaines',
            'Communication',
        ];

        foreach ($departements as $departement) {
            DB::table('departements')->insert([
                'nom'       => $departement,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}