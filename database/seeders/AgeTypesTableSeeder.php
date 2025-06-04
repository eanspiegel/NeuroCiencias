<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AgeTypesTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('age_types')->insert([
            ['name' => 'meses'],
            ['name' => 'años'],
        ]);
    }
}