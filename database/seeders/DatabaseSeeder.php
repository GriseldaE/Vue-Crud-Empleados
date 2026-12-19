<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Cargos (columna exacta: 'nombre_cargo')
        DB::table('cargos')->insert([
            ['nombre_cargo' => 'Auxiliar',   'created_at' => now(), 'updated_at' => now()], // idcargo = 1
            ['nombre_cargo' => 'Licenciado', 'created_at' => now(), 'updated_at' => now()], // idcargo = 2
            ['nombre_cargo' => 'Ingeniero',  'created_at' => now(), 'updated_at' => now()], // idcargo = 3
        ]);

        // 2. Relación idcargo con nivel (columna exacta: 'idcargo')
        DB::table('niveles')->insert([
            // Auxiliar (idnivel = 1 y 2)
            ['idcargo' => 1, 'nivel' => '1', 'salario' => 5000,  'created_at' => now(), 'updated_at' => now()], // idnivel = 1
            ['idcargo' => 1, 'nivel' => '2', 'salario' => 10000, 'created_at' => now(), 'updated_at' => now()], // idnivel = 2
            
            // Licenciado (idnivel = 3 y 4)
            ['idcargo' => 2, 'nivel' => '2', 'salario' => 10000, 'created_at' => now(), 'updated_at' => now()], // idnivel = 3
            ['idcargo' => 2, 'nivel' => '3', 'salario' => 15000, 'created_at' => now(), 'updated_at' => now()], // idnivel = 4
            
            // Ingeniero (idnivel = 5 y 6)
            ['idcargo' => 3, 'nivel' => '3', 'salario' => 15000, 'created_at' => now(), 'updated_at' => now()], // idnivel = 5
            ['idcargo' => 3, 'nivel' => '4', 'salario' => 20000, 'created_at' => now(), 'updated_at' => now()], // idnivel = 6
        ]);

        // 3. Empleados (respetando la pareja exacta idcargo + idnivel)
        DB::table('empleados')->insert([
            [
                'nombre' => 'Carlos Alberto',
                'primer_apellido' => 'Mendoza',
                'segundo_apellido' => 'Ruiz',
                'email' => 'carlos.mendoza@empresa.com',
                'idcargo' => 1, // auxiliar
                'idnivel' => 1, // nivel 1 de auxiliar
                'fecha_contratacion' => '2025-09-07',
                'foto' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Maria',
                'primer_apellido' => 'Mendoza',
                'segundo_apellido' => 'Lopez',
                'email' => 'Maria.mendoza@empresa.com',
                'idcargo' => 2, // licenciado
                'idnivel' => 3, // nivel 2 de licenciado (idnivel = 3)
                'fecha_contratacion' => '2026-05-25',
                'foto' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Kevin',
                'primer_apellido' => 'Rios',
                'segundo_apellido' => 'Montoya',
                'email' => 'kevin.rios@empresa.com',
                'idcargo' => 3, // ingeniero
                'idnivel' => 6, // nivel 4 de ingeniero (idnivel = 6)
                'fecha_contratacion' => '2020-03-18',
                'foto' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
