<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class InitAdminCommand extends Command
{
    protected $signature = 'kikonews:init-admin {--email=} {--password=}';
    protected $description = 'Create or promote the administrator account without hardcoding a password in code';

    public function handle(): int
    {
        $email = $this->option('email') ?: env('ADMIN_EMAIL');
        $password = $this->option('password') ?: env('ADMIN_PASSWORD');
        if (! $email) $email = $this->ask('Admin email');
        if (! $password) $password = $this->secret('Admin password (min 12 characters)');
        if (! filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 12) {
            $this->error('A valid email and a password of at least 12 characters are required.');
            return self::FAILURE;
        }
        $user = User::updateOrCreate(['email'=>$email], ['name'=>'Kikonews Admin','password'=>Hash::make($password),'is_admin'=>true]);
        $this->info('Administrator ready: ' . $user->email);
        return self::SUCCESS;
    }
}
