<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MaterialesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //seed para los materiales
        DB::table('materiales')->insert([
            [
                'nombre' => 'Cemento',
                'detalle' => 'Bolsa de cemento de 25 kg para construcción.',
                'unidad_medida' => 'Bolsa',
                'valor' => 5000,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nombre' => 'Arena',
                'detalle' => 'Metro cúbico de arena para mezcla de concreto.',
                'unidad_medida' => 'm³',
                'valor' => 16000,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nombre' => 'Grava',
                'detalle' => 'Metro cúbico de grava para concreto.',
                'unidad_medida' => 'm³',
                'valor' => 20000,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nombre' => 'Ladrillo',
                'detalle' => 'Ladrillo rojo para construcción.',
                'unidad_medida' => 'Unidad',
                'valor' => 500,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nombre' => 'Hierro',
                'detalle' => 'Barra de hierro de 12 metros para reforzar el concreto.',
                'unidad_medida' => 'Unidad',
                'valor' => 12000,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nombre' => 'Madera',
                'detalle' => 'Tablas de madera tratada para construcción.',
                'unidad_medida' => 'm²',
                'valor' => 15000,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nombre' => 'Cal',
                'detalle' => 'Bolsa de cal de 25 kg para mezcla.',
                'unidad_medida' => 'Bolsa',
                'valor' => 5000,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nombre' => 'Pintura',
                'detalle' => 'Galón de pintura acrílica para interiores.',
                'unidad_medida' => 'Galón',
                'valor' => 14000,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nombre' => 'Yeso',
                'detalle' => 'Bolsa de yeso de 30 kg para acabados interiores.',
                'unidad_medida' => 'Bolsa',
                'valor' => 3500,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nombre' => 'Clavos',
                'detalle' => 'Caja de clavos de 1 kg para carpintería y construcción.',
                'unidad_medida' => 'Caja',
                'valor' => 1200,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nombre' => 'Tubería PVC',
                'detalle' => 'Metro de tubería de PVC para instalaciones de agua.',
                'unidad_medida' => 'm',
                'valor' => 500,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nombre' => 'Teja',
                'detalle' => 'Teja de barro para techos.',
                'unidad_medida' => 'Unidad',
                'valor' => 2500,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nombre' => 'Cemento de contacto',
                'detalle' => 'Bote de cemento de contacto para pegado de materiales.',
                'unidad_medida' => 'Lata',
                'valor' => 4500,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nombre' => 'Malla de acero',
                'detalle' => 'Metro cuadrado de malla de acero para refuerzo de concreto.',
                'unidad_medida' => 'm²',
                'valor' => 7500,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nombre' => 'Aislante térmico',
                'detalle' => 'Rollo de aislante térmico para techos y paredes.',
                'unidad_medida' => 'Rollo',
                'valor' => 18000,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nombre' => 'Ventana de aluminio',
                'detalle' => 'Ventana de aluminio de 1x1 metro.',
                'unidad_medida' => 'Unidad',
                'valor' => 20000,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nombre' => 'Puerta de madera',
                'detalle' => 'Puerta de madera sólida de 80x200 cm.',
                'unidad_medida' => 'Unidad',
                'valor' => 90000,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nombre' => 'Impermeabilizante',
                'detalle' => 'Galón de impermeabilizante para techos y paredes.',
                'unidad_medida' => 'Galón',
                'valor' => 15000,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nombre' => 'Cable eléctrico',
                'detalle' => 'Metro de cable eléctrico de 2.5 mm².',
                'unidad_medida' => 'm',
                'valor' => 500,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'nombre' => 'Tornillos',
                'detalle' => 'Caja de tornillos de 1 kg para uso general en construcción.',
                'unidad_medida' => 'Caja',
                'valor' => 7000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            
        ]);

        //Seed para la mano de obra


        DB::table('mano_obra')->insert([
            [
                'nombre' => 'Albañil',
                'detalle' => 'Responsable de la construcción y reparación de estructuras de mampostería.',
                'valor' => 15000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Electricista',
                'detalle' => 'Encargado de las instalaciones eléctricas y reparaciones.',
                'valor' => 20000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Plomero',
                'detalle' => 'Responsable de la instalación y reparación de tuberías y sistemas de agua.',
                'valor' => 18000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Carpintero',
                'detalle' => 'Encargado de trabajar la madera en construcciones y reparaciones.',
                'valor' => 17000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Pintor',
                'detalle' => 'Encargado de la aplicación de pintura en superficies interiores y exteriores.',
                'valor' => 12000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Masonero',
                'detalle' => 'Especialista en la colocación de ladrillos y bloques.',
                'valor' => 16000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Obrero general',
                'detalle' => 'Trabajador versátil que ayuda en diversas tareas de construcción.',
                'valor' => 10000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Jardinero',
                'detalle' => 'Encargado de la instalación y mantenimiento de áreas verdes.',
                'valor' => 11000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Técnico en climatización',
                'detalle' => 'Encargado de instalar y reparar sistemas de aire acondicionado y calefacción.',
                'valor' => 22000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Montador de estructuras',
                'detalle' => 'Especialista en la instalación de estructuras metálicas.',
                'valor' => 23000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
