<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@smodce.com'],
            [
                'name'     => 'Admin SMODCE',
                'role'     => 'admin',
                'password' => Hash::make('admin12345'),
            ]
        );
    }
}