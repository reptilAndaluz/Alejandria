<?php

namespace Database\Seeders;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::unguarded(function () {
            User::updateOrCreate(
                ['email' => env('ADMIN_EMAIL', 'admin@biblioteca.es')],
                [
                    'name' => env('ADMIN_NAME', 'Administrador'),
                    'password' => Hash::make(env('ADMIN_PASSWORD', '12345678')),
                    'role' => 'admin',
                    'email_verified_at' => Carbon::now(),
                ]
            );
        });
    }
}
