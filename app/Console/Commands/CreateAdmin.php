<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class CreateAdmin extends Command
{
    protected $signature = 'shop:create-admin
        {email : The admin email address}
        {--name=Store Admin : The display name}
        {--password= : The password (required when creating a new user)}';

    protected $description = 'Create a new admin user or promote an existing user';

    public function handle(): int
    {
        $email = (string) $this->argument('email');
        $password = (string) $this->option('password');

        $validator = Validator::make(['email' => $email], [
            'email' => ['required', 'email'],
        ]);

        if ($validator->fails()) {
            $this->error($validator->errors()->first('email'));

            return self::FAILURE;
        }

        $user = User::query()->where('email', $email)->first();

        if ($user) {
            $user->forceFill([
                'is_admin' => true,
                'email_verified_at' => $user->email_verified_at ?? now(),
            ])->save();

            if ($password !== '') {
                $user->forceFill(['password' => $password])->save();
            }

            $this->info("Promoted {$email} to admin.");

            return self::SUCCESS;
        }

        if ($password === '') {
            $this->error('A password is required when creating a new admin user (--password=...).');

            return self::FAILURE;
        }

        $user = User::query()->create([
            'name' => (string) $this->option('name'),
            'email' => $email,
            'password' => $password,
        ]);

        $user->forceFill([
            'is_admin' => true,
            'email_verified_at' => now(),
        ])->save();

        $this->info("Created admin {$email}.");

        return self::SUCCESS;
    }
}
