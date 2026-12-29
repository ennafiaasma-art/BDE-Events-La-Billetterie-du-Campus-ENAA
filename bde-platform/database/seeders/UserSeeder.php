<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@bde-enaa.ma'],
            [
                'name' => 'Admin BDE',
                'password' => 'Password123!', 
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'etudiant@bde-enaa.ma'],
            [
                'name' => 'Etudiant Test',
                'password' => 'Password123!',
                'role' => 'etudiant',
            ]
        );
    }
}
