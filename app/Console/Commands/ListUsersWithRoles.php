<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class ListUsersWithRoles extends Command
{
    protected $signature   = 'users:roles';
    protected $description = 'Affiche tous les utilisateurs avec leurs rôles';

    public function handle(): int
    {
        $users = User::select('id', 'name', 'email', 'role')->orderBy('role')->get();

        if ($users->isEmpty()) {
            $this->warn('Aucun utilisateur trouvé.');
            return self::SUCCESS;
        }

        $headers = ['ID', 'Nom', 'Email', 'Rôle'];
        $rows    = $users->map(fn ($u) => [$u->id, $u->name, $u->email, $u->role]);

        $this->table($headers, $rows);
        $this->info('Total : ' . $users->count() . ' utilisateur(s).');

        return self::SUCCESS;
    }
}