<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'admin',
            'email'    => 'admin@doubletap.id',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        User::create([
            'name'     => 'kopi_nusantara',
            'email'    => 'kopi@example.com',
            'password' => Hash::make('password'),
            'role'     => 'member',
        ]);

        User::create([
            'name'     => 'thrift_banua',
            'email'    => 'thrift@example.com',
            'password' => Hash::make('password'),
            'role'     => 'member',
        ]);
    }
}
