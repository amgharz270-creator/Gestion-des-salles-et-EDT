<?php

namespace Database\Seeders;

use App\Models\Salle;
use Illuminate\Database\Seeder;

class SalleSeeder extends Seeder
{
    public function run(): void
    {
        $salles = [
            // RdC
            ['nom' => 'Labo1', 'capacite' => 30, 'type' => 'tp', 'etage' => 'RdC', 'equipements' => json_encode(['Fils electriques', 'Datashow', 'Tableau blanc', 'Generateur', 'Microscope'])],
            ['nom' => 'Labo2', 'capacite' => 30, 'type' => 'tp', 'etage' => 'RdC', 'equipements' => json_encode(['Fils electriques', 'Datashow', 'Tableau blanc', 'Generateur', 'Microscope'])],
            ['nom' => 'Labo3', 'capacite' => 30, 'type' => 'tp', 'etage' => 'RdC', 'equipements' => json_encode(['Fils electriques', 'Datashow', 'Tableau blanc', 'Generateur', 'Microscope'])],
            ['nom' => 'Labo4', 'capacite' => 30, 'type' => 'tp', 'etage' => 'RdC', 'equipements' => json_encode(['Fils electriques', 'Datashow', 'Tableau blanc', 'Generateur', 'Microscope'])],
            ['nom' => 'Labo5', 'capacite' => 30, 'type' => 'tp', 'etage' => 'RdC', 'equipements' => json_encode(['Fils electriques', 'Datashow', 'Tableau blanc', 'Generateur', 'Microscope'])],
            ['nom' => 'Labo6', 'capacite' => 30, 'type' => 'tp', 'etage' => 'RdC', 'equipements' => json_encode(['Fils electriques', 'Datashow', 'Tableau blanc', 'Generateur', 'Microscope'])],

            // 1er étage
            ['nom' => 'Salle 1', 'capacite' => 56, 'type' => 'cours', 'etage' => '1', 'equipements' => json_encode(['Datashow', 'Tableau blanc'])],
            ['nom' => 'Salle 2', 'capacite' => 56, 'type' => 'cours', 'etage' => '1', 'equipements' => json_encode(['Datashow', 'Tableau blanc'])],
            ['nom' => 'Salle 3', 'capacite' => 56, 'type' => 'cours', 'etage' => '1', 'equipements' => json_encode(['Datashow', 'Tableau blanc'])],

            // 2ème étage
            ['nom' => 'Salle 4', 'capacite' => 60, 'type' => 'cours', 'etage' => '2', 'equipements' => json_encode(['Datashow', 'Tableau blanc'])],
            ['nom' => 'Salle 5', 'capacite' => 80, 'type' => 'cours', 'etage' => '2', 'equipements' => json_encode(['Datashow', 'Tableau blanc'])],
            ['nom' => 'Salle 6', 'capacite' => 62, 'type' => 'cours', 'etage' => '2', 'equipements' => json_encode(['Datashow', 'Tableau blanc'])],
            ['nom' => 'Biochimie 1', 'capacite' => 30, 'type' => 'tp', 'etage' => '2', 'equipements' => json_encode(['Matériel biochimie', 'Datashow', 'Tableau blanc'])],
            ['nom' => 'Biochimie 2', 'capacite' => 30, 'type' => 'tp', 'etage' => '2', 'equipements' => json_encode(['Matériel biochimie', 'Datashow', 'Tableau blanc'])],
            // 3ème étage
            ['nom' => 'TD1', 'capacite' => 56, 'type' => 'td', 'etage' => '3', 'equipements' => json_encode(['Datashow', 'Tableau blanc'])],
            ['nom' => 'TD2', 'capacite' => 56, 'type' => 'td', 'etage' => '3', 'equipements' => json_encode(['Datashow', 'Tableau blanc'])],
            ['nom' => 'TD3', 'capacite' => 56, 'type' => 'td', 'etage' => '3', 'equipements' => json_encode(['Datashow', 'Tableau blanc'])],
            ['nom' => 'TD4', 'capacite' => 56, 'type' => 'td', 'etage' => '3', 'equipements' => json_encode(['Datashow', 'Tableau blanc'])],
            ['nom' => 'TP3', 'capacite' => 30, 'type' => 'tp', 'etage' => '3', 'equipements' => json_encode(['Ordinateurs', 'Datashow', 'Tableau blanc'])],
            ['nom' => 'TP4', 'capacite' => 30, 'type' => 'tp', 'etage' => '3', 'equipements' => json_encode(['Ordinateurs', 'Datashow', 'Tableau blanc'])],
            ['nom' => 'TP5', 'capacite' => 30, 'type' => 'tp', 'etage' => '3', 'equipements' => json_encode(['Ordinateurs', 'Datashow', 'Tableau blanc'])],
            ['nom' => 'TP6', 'capacite' => 30, 'type' => 'tp', 'etage' => '3', 'equipements' => json_encode(['Ordinateurs', 'Datashow', 'Tableau blanc'])],
        ];

        foreach ($salles as $s) {
            Salle::create($s);
        }
    }
}
