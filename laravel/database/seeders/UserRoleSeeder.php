<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'peran' => 'admin'
        ]);

        \App\Models\User::create([
            'name' => 'Imel',
            'email' => 'imel@example.com',
            'password' => bcrypt('password'),
            'peran' => 'anggota'
        ]); 
    }
}
