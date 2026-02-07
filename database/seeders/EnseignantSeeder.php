<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class EnseignantSeeder extends Seeder
{
    public function run()
    {
        $enseignants = [
            ['nom' => 'Toumi', 'prenom' => 'Hicham'],
            ['nom' => 'Baddi', 'prenom' => 'Youssef'],
            ['nom' => 'Saidi', 'prenom' => 'Abdelali'],
            ['nom' => 'Cherkaoui', 'prenom' => 'Badreddine'],
            ['nom' => 'El Ghoubari', 'prenom' => 'Zineb'],
            ['nom' => 'Zouani', 'prenom' => 'Younes'],
            ['nom' => 'El Ogri', 'prenom' => 'Omar'],
            ['nom' => 'Mabrouk', 'prenom' => 'Abdelfattah'],
            ['nom' => 'Al Aroussi', 'prenom' => 'Mehdi'],
            ['nom' => 'Zouitine', 'prenom' => 'Asmae'],
            ['nom' => 'Ouhassou', 'prenom' => 'Youssef'],
            ['nom' => 'Boutabia', 'prenom' => 'Amina'],
            ['nom' => 'Bahraoui', 'prenom' => 'Zouhair'],
            ['nom' => 'Zaiker', 'prenom' => 'Younes'],
            ['nom' => 'Gharrafi', 'prenom' => 'Mehdi'],
            ['nom' => 'Boualam', 'prenom' => 'Abdelaziz'],
            ['nom' => 'El Mejdoub', 'prenom' => 'Mehdi'],
            ['nom' => 'Daoui', 'prenom' => 'Marouane'],
            ['nom' => 'Zaim', 'prenom' => 'Mehdi'],
            ['nom' => 'El Hakkioui', 'prenom' => 'Mohammed'],
            ['nom' => 'Melliani', 'prenom' => 'Hamza'],
            ['nom' => 'Elktiri', 'prenom' => 'Lahoussine'],
            ['nom' => 'Hekss', 'prenom' => 'Zineb'],
            ['nom' => 'Armou', 'prenom' => 'Sara'],
            ['nom' => 'Benmessaoud', 'prenom' => 'Safaa'],
            ['nom' => 'Bessbousse', 'prenom' => 'Saad'],
             ['nom' => 'Zhouri', 'prenom' => 'Latifa'],
            ['nom' => 'Aylaj', 'prenom' => 'Mina'],
            ['nom' => 'Belhaj', 'prenom' => 'Kamal'],
            ['nom' => 'El Omari', 'prenom' => 'Redouane'],
            ['nom' => 'Zaakour', 'prenom' => 'Fatna'],
            ['nom' => 'Taaifi', 'prenom' => 'Yassine'],
            ['nom' => 'El Bakkali', 'prenom' => 'Nezha'],
        ];

        DB::table('enseignants')->insert($enseignants);
        
    }
}