<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PatientSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('patients')->insert([
            [
                'id' => 1,
                'code' => 'P001',
                'name' => 'Juan',
                'last_name' => 'Pérez',
                'sex' => 'Masculino',
                'birth_date' => '1989-06-07',
                'institution' => 'Hospital A',
                'created_by' => 2,
                'created_at' => now(),
            ],
            [
                'id' => 2,
                'code' => 'P002',
                'name' => 'María',
                'last_name' => 'González',
                'sex' => 'Femenino',
                'birth_date' => '1982-04-15',
                'institution' => 'Hospital B',
                'created_by' => 2,
                'created_at' => now(),
            ],
            [
                'id' => 3,
                'code' => 'P003',
                'name' => 'Carlos',
                'last_name' => 'Ramírez',
                'sex' => 'Masculino',
                'birth_date' => '2012-09-01',
                'institution' => 'Hospital C',
                'created_by' => 2,
                'created_at' => now(),
            ],
        ]);

    }
}
