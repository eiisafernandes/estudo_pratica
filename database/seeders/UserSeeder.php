<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'nome' => 'Juliana',
            'email' => 'ju@gmail.com',
            'password' => Hash::make('123456')
        ]);

        User::create([
            'nome' => 'Melissa',
            'email' => 'mel@gmail.com',
            'password' => Hash::make('123456')
        ]);

        User::create([
            'nome' => 'Pedro',
            'email' => 'pe@gmail.com',
            'password' => Hash::make('123456')
        ]);
    }
}
