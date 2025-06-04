<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TestTypesTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('test_types')->insert([
            ['name' => 'SCQ', 'description' => 'Social Communication Questionnaire'],
            ['name' => 'COHEN', 'description' => 'Escala de Depresión Infantil de María Kovacs'],
            ['name' => 'PID DSM 5', 'description' => 'Inventario de personalidad para el DSM-5'],
            ['name' => 'DAST 10', 'description' => 'Drug Abuse Screening Test (10 ítems)'],
            ['name' => 'AUDIT', 'description' => 'Alcohol Use Disorders Identification Test'],
            ['name' => 'ASQ 54 meses', 'description' => 'Ages and Stages Questionnaire - 54 meses'],
            ['name' => 'Vineland 3', 'description' => 'Escala de comportamiento adaptativo Vineland III'],
        ]);
    }
}

