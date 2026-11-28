<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

#[Signature('admin:create {email} {--name=} {--password=}')]
#[Description('Crée un compte administrateur')]
class CreateAdminCommand extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $email = $this->argument('email');

        if (! is_string($email) || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $this->error('Adresse e-mail invalide.');

            return self::FAILURE;
        }

        if (User::where('email', $email)->exists()) {
            $this->error('Un compte existe déjà avec cette adresse e-mail.');

            return self::FAILURE;
        }

        $password = $this->option('password') ?: $this->secret('Mot de passe administrateur');

        if (! is_string($password) || mb_strlen($password) < 8) {
            $this->error('Le mot de passe doit contenir au moins 8 caractères.');

            return self::FAILURE;
        }

        $name = $this->option('name') ?: Str::before($email, '@');

        User::create([
            'name' => is_string($name) ? $name : Str::before($email, '@'),
            'email' => $email,
            'password' => Hash::make($password),
        ]);

        $this->info("Compte administrateur créé : {$email}");

        return self::SUCCESS;
    }
}
