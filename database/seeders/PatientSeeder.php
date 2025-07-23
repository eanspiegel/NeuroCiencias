<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PatientSeeder extends Seeder
{
    public function run(): void
    {
        $patients = [
            // Pacientes infantiles (0-12 años)
            [
                'code' => 'PAC001',
                'name' => 'Sofía',
                'last_name' => 'García Hernández',
                'sex' => 'Femenino',
                'birth_date' => '2020-03-15', // 4 años
                'institution' => 'Hospital Metropolitano',
                'created_by' => 3, // evaluador1
            ],
            [
                'code' => 'PAC002',
                'name' => 'Mateo',
                'last_name' => 'López Vargas',
                'sex' => 'Masculino',
                'birth_date' => '2018-07-22', // 6 años
                'institution' => 'Centro Médico Pichincha',
                'created_by' => 4, // evaluador2
            ],
            [
                'code' => 'PAC003',
                'name' => 'Valentina',
                'last_name' => 'Martínez Soto',
                'sex' => 'Femenino',
                'birth_date' => '2016-11-08', // 8 años
                'institution' => 'Hospital Carlos Andrade Marín',
                'created_by' => 5, // evaluador3
            ],
            [
                'code' => 'PAC004',
                'name' => 'Diego',
                'last_name' => 'Ramírez Cruz',
                'sex' => 'Masculino',
                'birth_date' => '2015-05-12', // 9 años
                'institution' => 'Hospital Eugenio Espejo',
                'created_by' => 6, // evaluador4
            ],
            [
                'code' => 'PAC005',
                'name' => 'Isabella',
                'last_name' => 'Flores Jiménez',
                'sex' => 'Femenino',
                'birth_date' => '2013-09-25', // 11 años
                'institution' => 'Hospital Metropolitano',
                'created_by' => 7, // evaluador5
            ],

            // Pacientes adolescentes (13-17 años)
            [
                'code' => 'PAC006',
                'name' => 'Sebastián',
                'last_name' => 'Moreno Díaz',
                'sex' => 'Masculino',
                'birth_date' => '2010-01-18', // 14 años
                'institution' => 'Centro Médico Pichincha',
                'created_by' => 8, // evaluador6
            ],
            [
                'code' => 'PAC007',
                'name' => 'Camila',
                'last_name' => 'Silva Paredes',
                'sex' => 'Femenino',
                'birth_date' => '2008-04-30', // 16 años
                'institution' => 'Hospital Carlos Andrade Marín',
                'created_by' => 3, // evaluador1
            ],
            [
                'code' => 'PAC008',
                'name' => 'Alejandro',
                'last_name' => 'Torres Mendoza',
                'sex' => 'Masculino',
                'birth_date' => '2007-12-03', // 17 años
                'institution' => 'Hospital Eugenio Espejo',
                'created_by' => 4, // evaluador2
            ],

            // Pacientes adultos jóvenes (18-35 años)
            [
                'code' => 'PAC009',
                'name' => 'María José',
                'last_name' => 'Guerrero Rojas',
                'sex' => 'Femenino',
                'birth_date' => '2000-06-14', // 24 años
                'institution' => 'Hospital Metropolitano',
                'created_by' => 5, // evaluador3
            ],
            [
                'code' => 'PAC010',
                'name' => 'Andrés Felipe',
                'last_name' => 'Castillo Vega',
                'sex' => 'Masculino',
                'birth_date' => '1995-08-27', // 29 años
                'institution' => 'Centro Médico Pichincha',
                'created_by' => 6, // evaluador4
            ],
            [
                'code' => 'PAC011',
                'name' => 'Daniela',
                'last_name' => 'Herrera Santos',
                'sex' => 'Femenino',
                'birth_date' => '1992-02-10', // 32 años
                'institution' => 'Hospital Carlos Andrade Marín',
                'created_by' => 7, // evaluador5
            ],

            // Pacientes adultos (36-65 años)
            [
                'code' => 'PAC012',
                'name' => 'Carlos Eduardo',
                'last_name' => 'Peña Morales',
                'sex' => 'Masculino',
                'birth_date' => '1985-10-22', // 39 años
                'institution' => 'Hospital Eugenio Espejo',
                'created_by' => 8, // evaluador6
            ],
            [
                'code' => 'PAC013',
                'name' => 'Ana Lucía',
                'last_name' => 'Vargas Núñez',
                'sex' => 'Femenino',
                'birth_date' => '1978-03-05', // 46 años
                'institution' => 'Hospital Metropolitano',
                'created_by' => 3, // evaluador1
            ],
            [
                'code' => 'PAC014',
                'name' => 'Roberto',
                'last_name' => 'Álvarez Cordero',
                'sex' => 'Masculino',
                'birth_date' => '1970-07-18', // 54 años
                'institution' => 'Centro Médico Pichincha',
                'created_by' => 4, // evaluador2
            ],
            [
                'code' => 'PAC015',
                'name' => 'Patricia',
                'last_name' => 'Ruiz Espinoza',
                'sex' => 'Femenino',
                'birth_date' => '1965-11-12', // 59 años
                'institution' => 'Hospital Carlos Andrade Marín',
                'created_by' => 5, // evaluador3
            ],

            // Pacientes adultos mayores (65+ años)
            [
                'code' => 'PAC016',
                'name' => 'Luis Alberto',
                'last_name' => 'Ortega Salinas',
                'sex' => 'Masculino',
                'birth_date' => '1955-05-08', // 69 años
                'institution' => 'Hospital Eugenio Espejo',
                'created_by' => 6, // evaluador4
            ],
            [
                'code' => 'PAC017',
                'name' => 'Carmen',
                'last_name' => 'Velasco Pérez',
                'sex' => 'Femenino',
                'birth_date' => '1950-09-20', // 74 años
                'institution' => 'Hospital Metropolitano',
                'created_by' => 7, // evaluador5
            ],
            [
                'code' => 'PAC018',
                'name' => 'Fernando',
                'last_name' => 'Ramos Aguilar',
                'sex' => 'Masculino',
                'birth_date' => '1945-01-15', // 79 años
                'institution' => 'Centro Médico Pichincha',
                'created_by' => 8, // evaluador6
            ],

            // Pacientes adicionales para pruebas de búsqueda
            [
                'code' => 'PAC019',
                'name' => 'Esperanza',
                'last_name' => 'Maldonado Rivera',
                'sex' => 'Femenino',
                'birth_date' => '1988-12-30', // 36 años
                'institution' => 'Hospital Carlos Andrade Marín',
                'created_by' => 3, // evaluador1
            ],
            [
                'code' => 'PAC020',
                'name' => 'Gabriel',
                'last_name' => 'Suárez Campos',
                'sex' => 'Masculino',
                'birth_date' => '2019-04-07', // 5 años
                'institution' => 'Hospital Eugenio Espejo',
                'created_by' => 4, // evaluador2
            ],
        ];

        foreach ($patients as $patient) {
            DB::table('patients')->insert(array_merge($patient, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
