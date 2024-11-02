<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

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

    }
}
