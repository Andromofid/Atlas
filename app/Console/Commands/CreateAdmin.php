<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class CreateAdmin extends Command
{
    protected $signature = 'atlas:admin {email} {name=Admin}';
    protected $description = 'Create or update an admin user';

    public function handle(): int
    {
        $password = $this->secret('Password (at least 12 characters)');

        if (! is_string($password) || strlen($password) < 12) {
            $this->error('Password is too short.');
            return self::FAILURE;
        }

        $user = User::firstOrNew(['email' => $this->argument('email')]);
        $user->name = $this->argument('name');
        $user->password = $password;   // hashed by the model cast
        $user->is_admin = true;
        $user->save();

        $this->info('Admin ready: ' . $user->email);
        return self::SUCCESS;
    }
}
