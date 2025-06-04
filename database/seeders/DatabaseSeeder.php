<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserRolesTableSeeder::class,
            TestTypesTableSeeder::class,
            UsersTableSeeder::class,
            AgeTypesTableSeeder::class,
            PatientSeeder::class,
            TestQuestionSeeder::class,
        ]);
    }
}
