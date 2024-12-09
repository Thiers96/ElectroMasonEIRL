<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PoblacionDBTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('ciudad')->insert([
            ['nombre' => 'Temuco'],
            ['nombre' => 'Cunco'],
            ['nombre' => 'Curacautín'],
            ['nombre' => 'Freire'],
            ['nombre' => 'Loncoche'],
            ['nombre' => 'Pitrufquén'],
            ['nombre' => 'Nueva Imperial'],
            ['nombre' => 'Villarrica'],
            ['nombre' => 'Pucón'],
            ['nombre' => 'Angol'],
            // Puedes agregar más ciudades aquí
        ]);

        DB::table('rol')->insert([
            ['nombre' => 'Administrador'],
            ['nombre' => 'Usuario'],
            // Puedes agregar más roles aquí
        ]);

        DB::table('fase')->insert([
            ['nombre' => 'Planeación y diseño'],
            ['nombre' => 'Permisos y aprobaciones'],
            ['nombre' => 'Preparación del sitio'],
            ['nombre' => 'Contrucción'],
            ['nombre' => 'Acabados'],
            ['nombre' => 'Inspecciones y Pruebas'],
            ['nombre' => 'Estrega y cierre'],
            // Puedes agregar mas fases aquí
        ]);

        DB::table('users')->insert([
            [
                'name' => 'Administrador Temporal',
                'email' => 'admin@example.com',
                'password' => Hash::make('inacap.2024'), // Cambia esta contraseña para producción
                'email_verified_at' => now(), // Marca el correo como verificado
                'rol_id' => 1,
                'ciudad_id' => 1, // Asigna una ciudad válida, asegúrate de tener ciudades en la tabla
                'rut' => '12345678-9',
                'empresa' => null,
            ],
            [
                'name' => 'Juan Pérez',
                'email' => 'juan.perez@example.com',
                'password' => Hash::make('inacap.2024'),
                'email_verified_at' => now(), // Marca el correo como verificado
                'rol_id' => 2,
                'ciudad_id' => 2,
                'rut' => '87654321-K',
                'empresa' => null,
            ],
            [
                'name' => 'Ana López',
                'email' => 'ana.lopez@example.com',
                'password' => Hash::make('inacap.2024'),
                'email_verified_at' => now(), // Marca el correo como verificado
                'rol_id' => 2,
                'ciudad_id' => 3,
                'rut' => '19283746-5',
                'empresa' => null,
            ],
            [
                'name' => 'Carlos Soto',
                'email' => 'carlos.soto@example.com',
                'password' => Hash::make('inacap.2024'),
                'email_verified_at' => now(), // Marca el correo como verificado
                'rol_id' => 2,
                'ciudad_id' => 4,
                'rut' => '10293847-3',
                'empresa' => 'Soto Ingeniería',
            ],
            [
                'name' => 'María Rivera',
                'email' => 'maria.rivera@example.com',
                'password' => Hash::make('inacap.2024'),
                'email_verified_at' => now(), // Marca el correo como verificado
                'rol_id' => 2,
                'ciudad_id' => 5,
                'rut' => '39485761-2',
                'empresa' => 'Rivera Consultores',
            ],
            [
                'name' => 'Pedro González',
                'email' => 'pedro.gonzalez@example.com',
                'password' => Hash::make('inacap.2024'),
                'email_verified_at' => now(), // Marca el correo como verificado
                'rol_id' => 2,
                'ciudad_id' => 6,
                'rut' => '56781234-8',
                'empresa' => null,
            ],
        ]);
    }
}
