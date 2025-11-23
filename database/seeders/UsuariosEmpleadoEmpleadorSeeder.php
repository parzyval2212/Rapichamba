<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsuariosEmpleadoEmpleadorSeeder extends Seeder
{
    public function run(): void
    {
        // Empleador
        $empleadorUsuarioId = DB::table('usuarios')->insertGetId([
            'nombre' => 'Luis',
            'apellido_paterno' => 'Martínez',
            'apellido_materno' => 'Gómez',
            'correo' => 'empleador@example.com',
            'telefono' => '4421234567',
            'fechaInscripcion' => now(),
            'contrasena' => Hash::make('password123'),
            'idEstatus' => 1,
            'idUbicacion' => 1,
            'fotografia' => null,
        ]);

        DB::table('empleadores')->insert([
            'nombre' => 'Luis Martínez',
            'idUsuario' => $empleadorUsuarioId,
            'descripcion' => 'Soy un cliente que publica tareas.',
            'numTareas' => 0
        ]);

        // Empleado
        $empleadoUsuarioId = DB::table('usuarios')->insertGetId([
            'nombre' => 'Carlos',
            'apellido_paterno' => 'Ramírez',
            'apellido_materno' => 'López',
            'correo' => 'empleado@example.com',
            'telefono' => '4429876543',
            'fechaInscripcion' => now(),
            'contrasena' => Hash::make('password123'),
            'idEstatus' => 1,
            'idUbicacion' => 2,
            'fotografia' => null,
        ]);

        DB::table('empleados')->insert([
            'idUsuario' => $empleadoUsuarioId,
            'experiencia' => '2 años de experiencia en tareas varias.',
            'numTareas' => 0
        ]);
    }
}
