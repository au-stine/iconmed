<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'IconMed Admin',
            'email'    => 'admin@iconmed.com',
            'phone'    => '0758743913',
            'role'     => 'admin',
            'password' => Hash::make('Admin@1234'),
        ]);
    }
}