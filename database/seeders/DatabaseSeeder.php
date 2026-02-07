<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Administrateur système
        User::firstOrCreate(
            ['email' => 'admin@estsb.ac.ma'],
            [
                'name'     => 'Admin ESTSB',
                'password' => bcrypt('password'),
            ]
        );

        // Ordre important : semestres avant modules
        $this->call([
            SemestreSeeder::class,   // 1️⃣
            SalleSeeder::class,      // 2️⃣
            EnseignantSeeder::class, // 3️⃣
            ModuleSeeder::class,     // 4️⃣
            UsersTestSeeder::class,  // 5️⃣
        ]);
    }
}