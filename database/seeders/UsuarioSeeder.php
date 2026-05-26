<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;

class UsuarioSeeder extends Seeder
{
    public function run()
    {
        Usuario::create([
            'nombre_completo' => 'Omar Quispe Mamani',
            'usuario' => 'omarqm',
            'password' => Hash::make('Omar411*'),
            'rol' => 'admin'
        ]);

        Usuario::create([
            'nombre_completo' => 'David Limachi Poma',
            'usuario' => 'davidlp',
            'password' => Hash::make('123456'),
            'rol' => 'usuario'
        ]);

        Usuario::create([
            'nombre_completo' => 'Flavio Zambrana Bacarreza',
            'usuario' => 'flaviozb',
            'password' => Hash::make('123456'),
            'rol' => 'usuario'
        ]);

        Usuario::create([
            'nombre_completo' => 'Usuario Tres',
            'usuario' => 'usuario3',
            'password' => Hash::make('123456'),
            'rol' => 'usuario'
        ]);

        Usuario::create([
            'nombre_completo' => 'Usuario Cuatro',
            'usuario' => 'usuario4',
            'password' => Hash::make('123456'),
            'rol' => 'usuario'
        ]);
    }
}