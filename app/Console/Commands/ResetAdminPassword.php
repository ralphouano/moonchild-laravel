<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class ResetAdminPassword extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:reset-admin-password {--email=admin@moonchild.com} {--password=admin}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Force reset the specified admin password with proper bcrypt hashing';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $email = (string) $this->option('email');
        $password = (string) $this->option('password');

        $user = User::where('email', $email)->first();

        if (! $user) {
            $this->error("User not found: {$email}");
            return self::FAILURE;
        }

        $user->password = Hash::make($password);
        $user->email_verified_at = now();
        $user->is_verified = true;
        $user->role = 'admin';
        $user->save();

        $this->info("Password reset for {$email}");
        return self::SUCCESS;
    }
}
