<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

#[Signature('shop:create-admin {email : Email address to log in with} {--name=Admin : Display name}')]
#[Description('Create an admin account, or give an existing account admin access')]
class CreateAdmin extends Command
{
    public function handle(): int
    {
        $email = strtolower((string) $this->argument('email'));
        $user = User::where('email', $email)->first();

        if ($user !== null) {
            $user->forceFill(['is_admin' => true])->save();
            $this->info("{$email} now has admin access.");

            return self::SUCCESS;
        }

        $password = (string) $this->secret('Password (min. 8 characters)');
        $validator = Validator::make(['email' => $email, 'password' => $password], [
            'email' => ['required', 'email'],
            'password' => ['required', Password::min(8)],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user = User::create(['name' => (string) $this->option('name'), 'email' => $email, 'password' => $password]);
        $user->forceFill(['is_admin' => true, 'email_verified_at' => now()])->save();

        $this->info("Admin account created for {$email}. Log in at ".route('login'));

        return self::SUCCESS;
    }
}
