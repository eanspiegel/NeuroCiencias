<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            // Administradores
            [
                'username' => 'admin',
                'name' => 'Admin',
                'last_name' => 'Principal',
                'email' => 'admin@neurociencias.com',
                'phone' => '0987654321',
                'user_password' => Hash::make('admin123'),
                'role_id' => 1,
            ],
            [
                'username' => 'superadmin',
                'name' => 'Super',
                'last_name' => 'Administrador',
                'email' => 'superadmin@neurociencias.com',
                'phone' => '0987654322',
                'user_password' => Hash::make('super123'),
                'role_id' => 1,
            ],
            
            // Evaluadores
            [
                'username' => 'evaluador1',
                'name' => 'María Elena',
                'last_name' => 'Rodríguez',
                'email' => 'maria.rodriguez@neurociencias.com',
                'phone' => '0987654323',
                'user_password' => Hash::make('evaluador123'),
                'role_id' => 2,
            ],
            [
                'username' => 'evaluador2',
                'name' => 'Carlos Alberto',
                'last_name' => 'Mendoza',
                'email' => 'carlos.mendoza@neurociencias.com',
                'phone' => '0987654324',
                'user_password' => Hash::make('evaluador123'),
                'role_id' => 2,
            ],
            [
                'username' => 'evaluador3',
                'name' => 'Ana Sofía',
                'last_name' => 'Vásquez',
                'email' => 'ana.vasquez@neurociencias.com',
                'phone' => '0987654325',
                'user_password' => Hash::make('evaluador123'),
                'role_id' => 2,
            ],
            [
                'username' => 'evaluador4',
                'name' => 'José Miguel',
                'last_name' => 'Torres',
                'email' => 'jose.torres@neurociencias.com',
                'phone' => '0987654326',
                'user_password' => Hash::make('evaluador123'),
                'role_id' => 2,
            ],
            [
                'username' => 'evaluador5',
                'name' => 'Patricia Isabel',
                'last_name' => 'Morales',
                'email' => 'patricia.morales@neurociencias.com',
                'phone' => '0987654327',
                'user_password' => Hash::make('evaluador123'),
                'role_id' => 2,
            ],
            [
                'username' => 'evaluador6',
                'name' => 'Roberto Daniel',
                'last_name' => 'Silva',
                'email' => 'roberto.silva@neurociencias.com',
                'phone' => '0987654328',
                'user_password' => Hash::make('evaluador123'),
                'role_id' => 2,
            ],
        ];

        foreach ($users as $user) {
            DB::table('users')->insert(array_merge($user, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
