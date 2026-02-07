<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Semestre; 
class SemestreSeeder extends Seeder
{
    public function run(): void
    {
        $semestres = [
            /* ===== Informatique ===== */
            [  'nom' => 'S1', 'filiere' => 'GI',    'created_at' => now(), 'updated_at' => now()],
            [  'nom' => 'S2', 'filiere' => 'GI',    'created_at' => now(), 'updated_at' => now()],
            [  'nom' => 'S3', 'filiere' => 'GI',    'created_at' => now(), 'updated_at' => now()],
            [  'nom' => 'S4', 'filiere' => 'GI',    'created_at' => now(), 'updated_at' => now()],
            [  'nom' => 'S5', 'filiere' => 'ISITW', 'created_at' => now(), 'updated_at' => now()],
            [  'nom' => 'S5', 'filiere' => 'CSTC', 'created_at' => now(), 'updated_at' => now()],

            /* ===== Agronomie ===== */
            [ 'nom' => 'S1', 'filiere' => 'GA',    'created_at' => now(), 'updated_at' => now()],
            [  'nom' => 'S2', 'filiere' => 'GA',    'created_at' => now(), 'updated_at' => now()],
            [  'nom' => 'S3', 'filiere' => 'GA',    'created_at' => now(), 'updated_at' => now()],
            [ 'nom' => 'S4', 'filiere' => 'GA',    'created_at' => now(), 'updated_at' => now()],
            [ 'nom' => 'S1', 'filiere' => 'GE',    'created_at' => now(), 'updated_at' => now()],
            [ 'nom' => 'S2', 'filiere' => 'GE',    'created_at' => now(), 'updated_at' => now()],
            [ 'nom' => 'S3', 'filiere' => 'GE',    'created_at' => now(), 'updated_at' => now()],
            [  'nom' => 'S4', 'filiere' => 'GE',    'created_at' => now(), 'updated_at' => now()],
            [ 'nom' => 'S1', 'filiere' => 'ETDE',  'created_at' => now(), 'updated_at' => now()],
            [ 'nom' => 'S5', 'filiere' => 'BDAPA', 'created_at' => now(), 'updated_at' => now()],

            /* ===== Gestion ===== */
            [ 'nom' => 'S1', 'filiere' => 'TM',      'created_at' => now(), 'updated_at' => now()],
            [ 'nom' => 'S2', 'filiere' => 'TM',      'created_at' => now(), 'updated_at' => now()],
            [ 'nom' => 'S3', 'filiere' => 'TM',      'created_at' => now(), 'updated_at' => now()],
            [ 'nom' => 'S4', 'filiere' => 'TM',      'created_at' => now(), 'updated_at' => now()],
            [ 'nom' => 'S5', 'filiere' => 'CCA&CGF', 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach ($semestres as $s) {
        Semestre::firstOrCreate(
            ['nom' => $s['nom'], 'filiere' => $s['filiere']],
            $s
        );
    }
    }
}