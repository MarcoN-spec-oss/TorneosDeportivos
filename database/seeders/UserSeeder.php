<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Organizador',
            'email' => 'organizador@udh.edu.pe',
            'tipo' => 'organizador',
            'password' => Hash::make('prueba1234'),
        ]);

        User::create([
            'name' => 'Jugador Participante',
            'email' => 'participante@udh.edu.pe',
            'tipo' => 'participante',
            'password' => Hash::make('prueba1234'),
        ]);
    }
}