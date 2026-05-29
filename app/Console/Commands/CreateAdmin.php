<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateAdmin extends Command
{
    /**
     * Nom de la commande
     */
    protected $signature = 'make:admin
                            {--nom= : Nom de l\'admin}
                            {--email= : Email de l\'admin}
                            {--password= : Mot de passe}';

    /**
     * Description
     */
    protected $description = 'Créer un nouvel utilisateur administrateur';

    /**
     * Exécution
     */
    public function handle()
    {
        $nom = $this->option('nom') ?? $this->ask('Nom de l\'admin');
        $email = $this->option('email') ?? $this->ask('Email');
        $password = $this->option('password') ?? $this->secret('Mot de passe');

        // Vérification email existant
        if (User::where('email', $email)->exists()) {
            $this->error('Cet email existe déjà.');
            return Command::FAILURE;
        }

        // Création admin
        $user = User::create([
            'nom' => $nom,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'admin',
        ]);

        $this->info("Admin créé avec succès !");
        $this->table(
            ['ID', 'Nom', 'Email', 'Role'],
            [[$user->id, $user->nom, $user->email, $user->role]]
        );

        return Command::SUCCESS;
    }
}