<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name'     => 'Admin',
            'email'    => 'admin@test.com',
            'password' => bcrypt('password'),
            'role'     => 'admin',
        ]);

        User::create([
            'name'     => 'Gerant',
            'email'    => 'gerant@test.com',
            'password' => bcrypt('password'),
            'role'     => 'gerant',
        ]);

        User::create([
            'name'     => 'Client',
            'email'    => 'client@test.com',
            'password' => bcrypt('password'),
            'role'     => 'client',
        ]);
    }
}