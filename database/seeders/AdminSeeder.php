<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $password = config('mobilehub.admin_password');

        if (empty($password)) {
            throw new \RuntimeException(
                'ADMIN_PASSWORD belum dikonfigurasi.'
            );
        }

        User::firstOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator',
                'email' => 'admin@example.test',
                'password' => Hash::make($password),
            ]
        );
    }
}
