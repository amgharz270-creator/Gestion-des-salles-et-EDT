<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsersTestSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name'=>'Admin Test',      'email'=>'aadmin12@test.com',      'role'=>'admin',           'password'=>'admin123'],
            ['name'=>'Coordo Eco',      'email'=>'eeco12@test.com',        'role'=>'coordinateur-eco','password'=>'eco123'],
            ['name'=>'Coordo Agro',     'email'=>'aagro12@test.com',       'role'=>'coordinateur-agro','password'=>'agro123'],
            ['name'=>'Coordo Info',     'email'=>'iinfo12@test.com',       'role'=>'coordinateur-info','password'=>'info123'],
            ['name'=>'Enseignant Test',     'email'=>'eenseignant12@test.com',       'role'=>'enseignant','password'=>'enseignant123'],
            ['name'=>'Etudiant Test',      'email'=>'eetudiant12@test.com',      'role'=>'etudiant',           'password'=>'etudiant123'],
        ];

        foreach ($users as $u) {
            User::create([
                'name'     => $u['name'],
                'email'    => $u['email'],
                'password' => Hash::make($u['password']),
                'role'     => $u['role'],
            ]);
        }
    }
}