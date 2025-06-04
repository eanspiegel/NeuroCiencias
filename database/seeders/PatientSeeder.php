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
                'age_type_id' => 1,
                'created_by' => 2,
                'created_at' => Carbon::now(),
            ],
            [
                'id' => 2,
                'name' => 'María',
                'last_name' => 'González',
                'age' => 42,
                'age_type_id' => 2,
                'created_by' => 2,
                'created_at' => Carbon::now(),
            ],
            [
                'id' => 3,
                'name' => 'Carlos',
                'last_name' => 'Ramírez',
                'age' => 12,
                'age_type_id' => 2,
                'created_by' => 2,
                'created_at' => Carbon::now(),
            ],
        ]);
    }
}
