<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EncadreurSeeder extends Seeder
{
    public function run(): void
    {
        $encadreurs = [
            [
                'nom'       => 'M. Koffi Agbo',
                'email'     => 'koffi.agbo@entreprise.com',
                'telephone' => '+229 97 00 00 01',
            ],
            [
                'nom'       => 'Mme. Adjovi Sènou',
                'email'     => 'adjovi.senou@entreprise.com',
                'telephone' => '+229 97 00 00 02',
            ],
            [
                'nom'       => 'M. Brice Dossou',
                'email'     => 'brice.dossou@entreprise.com',
                'telephone' => '+229 97 00 00 03',
            ],
            [
                'nom'       => 'Mme. Claire Hounsou',
                'email'     => 'claire.hounsou@entreprise.com',
                'telephone' => '+229 97 00 00 04',
            ],
            [
                'nom'       => 'M. Pascal Zinsou',
                'email'     => 'pascal.zinsou@entreprise.com',
                'telephone' => '+229 97 00 00 05',
            ],
        ];

        foreach ($encadreurs as $encadreur) {
            DB::table('encadreurs')->insert([
                'nom'        => $encadreur['nom'],
                'email'      => $encadreur['email'],
                'telephone'  => $encadreur['telephone'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}