<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class MakeUserAdmin extends Command
{
    protected $signature = 'user:make-admin {email}';
    protected $description = 'Make a user admin by email';

    public function handle()
    {
        $email = $this->argument('email');
        
        $user = User::where('email', $email)->first();
        
        if (!$user) {
            $this->error("Utilisateur avec email {$email} non trouvé.");
            return 1;
        }
        
        $user->is_admin = true;
        $user->save();
        
        $this->info("✅ Utilisateur {$email} est maintenant admin!");
        return 0;
    }
}