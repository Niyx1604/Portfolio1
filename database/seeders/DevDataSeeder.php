<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class DevDataSeeder extends Seeder
{
    public function run(): void
    {
        if (class_exists(User::class) && Schema::hasTable('users')) {
            $name = env('DEV_USER_NAME', 'Developer');
            $email = env('DEV_USER_EMAIL', 'dev@example.test');
            $password = env('DEV_USER_PASSWORD', 'password');
            $user = User::where('email', $email)->first();
            if (! $user) {
                User::create([
                    'name' => $name,
                    'email' => $email,
                    'email_verified_at' => now(),
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(10),
                ]);
            }
        }
    }
}
