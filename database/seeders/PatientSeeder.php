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
                'name' => 'Juan',
                'last_name' => 'Pérez',
                'age' => 35,
                'birth_date' => '1989-06-07',
                'created_by' => 2,
                'created_at' => now(),
            ],
            [
                'id' => 2,
                'name' => 'María',
                'last_name' => 'González',
                'age' => 42,
                'birth_date' => '1982-04-15',
                'created_by' => 2,
                'created_at' => now(),
            ],
            [
                'id' => 3,
                'name' => 'Carlos',
                'last_name' => 'Ramírez',
                'age' => 12,
                'birth_date' => '2012-09-01',
                'created_by' => 2,
                'created_at' => now(),
            ],
        ]);

    }
}
