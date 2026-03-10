<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    // database/seeders/UsersTableSeeder.php


    public function run()
    {
        $users = [
            ['name' => 'Alice', 'email' => 'alice@architect.com', 'role' => 'Architect'],
            ['name' => 'Bob', 'email' => 'bob@engineer.com', 'role' => 'Structural Engineer'],
            ['name' => 'Carol', 'email' => 'carol@designer.com', 'role' => 'Interior Designer'],
            ['name' => 'Dave', 'email' => 'dave@pm.com', 'role' => 'Project Manager'],
        ];

        foreach ($users as $user) {
            User::create([
                'name' => $user['name'],
                'email' => $user['email'],
                'password' => Hash::make('password'),
                'role' => $user['role'],
            ]);
        }
    }
}
