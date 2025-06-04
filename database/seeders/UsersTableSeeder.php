<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'username' => 'admin',
                'name' => 'Admin',
                'last_name' => 'Principal',
                'user_password' => Hash::make('admin'),
                'role_id' => 1, // Asegúrate de que el rol con ID 1 exista
            ],
            [
                'username' => 'evaluador',
                'name' => 'Evaluador',
                'last_name' => 'Secundario',
                'user_password' => Hash::make('evaluador'),
                'role_id' => 2, // Asegúrate de que el rol con ID 2 exista
            ],
        ]);
    }
}
