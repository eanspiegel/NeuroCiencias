<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Test;
use App\Models\TestType;
use App\Models\Patient;
use Carbon\Carbon;


class TestController extends Controller
{
    // Ver todos los test
    public function index()
    {
        return response()->json(['message' => 'Lista de tests']);
    }

    
    
    //funcion para agregar la puntuacion del test de un paciente
    //se debe comprobar que si el paciente ya tiene ese test, no se pueda agregar otro con el mismo tipo de test
    public function puntuacion(Request $request)
{
    // Validar lo necesario para obtener el resultado correctamente
    $request->validate([
        'patient_id' => 'required|exists:patients,id',
        'test_type_id' => 'required|exists:test_types,id',
        'evaluator_id' => 'required|exists:users,id',
        'puntaje1' => 'required|numeric',
        // pueden ir nullos
        'puntaje2' => 'nullable|numeric',
        'puntaje3' => 'nullable|numeric',
        'puntaje4' => 'nullable|numeric',
        'puntaje5' => 'nullable|numeric',
    ]);

    // Asignar el resultado según tipo y puntaje
    $resultado = $this->assignResult($request->test_type_id, $request->patient_id, $request->puntaje1, 
        $request->puntaje2, $request->puntaje3, $request->puntaje4, $request->puntaje5);
    $request->merge(['resultado' => $resultado]);

    // Validar resultado luego de asignarlo
    $request->validate([
        'resultado' => 'required|string',
    ]);

    // Prevenir duplicado del mismo test para el paciente
    $existingTest = Test::where('patient_id', $request->patient_id)
        ->where('test_type_id', $request->test_type_id)
        ->first();

    if ($existingTest) {
        return response()->json(['message' => 'El paciente ya tiene un test de este tipo'], 400);
    }

    // Crear el test
    $test = Test::create($request->all());

    return response()->json($test, 201);
}


    //Update de la funcion puntuacion
    public function updatePuntuacion(Request $request, $id)
    {
        $test = Test::find($id);

        if (!$test) {
            return response()->json(['message' => 'Test not found'], 404);
        }

        $request->validate([
            'puntaje1' => 'required|numeric',
            // pueden ir nullos
            'puntaje2' => 'nullable|numeric',
            'puntaje3' => 'nullable|numeric',
            'puntaje4' => 'nullable|numeric',
            'puntaje5' => 'nullable|numeric',
    
        ]);
        // Asignar el resultado según tipo y puntaje
        $resultado = $this->assignResult($request->test_type_id, $request->puntaje1);
        $request->merge(['resultado' => $resultado]);

        $test->update($request->all());

        return response()->json($test);
    }

    //get de todos los test 2 XDDDDDD
    public function getAllTests()
    {
        $tests = Test::all();
        return response()->json($tests);
    }



    //get de los test de un paciente por id
    public function getTestsByPatientId($patientId)
    {
        $tests = Test::where('patient_id', $patientId)->get();

        if ($tests->isEmpty()) {
            return response()->json(['message' => 'No tests found for this patient'], 404);
        }

        return response()->json($tests);
    }
    
    //dependiendo de la puntuacion del test, se le asigna un resultado
    private function assignResult($testTypeId, $patientId, $puntaje1, $puntaje2 = null, $puntaje3 = null, $puntaje4 = null, $puntaje5 = null)
        {
            // asignar el paciente
            $patient = Patient::find($patientId);
            $birthDate = Carbon::parse($patient->birth_date);
            $now = Carbon::now('America/Guayaquil');
            
            $ageYears = $birthDate->diffInYears($now);
            $ageMonths = $birthDate->diffInMonths($now);

            // Obtener el nombre del test según el ID
            $testType = \App\Models\TestType::find($testTypeId);
            if (!$testType) {
                return 'Tipo de test no encontrado';
            }

            $name = strtoupper($testType->name); // Asegúrate de que los nombres coincidan con el switch

            switch ($name) {
                case 'VINELAND 3':
                    // test id 1

                
                    
                case 'ASQ':
                    
                    //Nota: En el ASQ meses tiene un rango a tomarse en cuenta al momento de obtener el resultado.
                    //por ello hemos creado un array con los rangos de edad y sus respectivos puntajes limite llamado $rangosPorEdad
                    $rangosPorEdad = [
                        '2' => [
                            'Comunicación' => [29.65, 36],
                            'Motricidad Gruesa' => [41.84, 48],
                            'Motricidad Fina' => [30.16, 36],
                            'Resolución de Problemas' => [24.62, 36],
                            'Socio-Individual' => [33.71, 42],
                        ],
                        '4' => [
                            'Comunicación' => [34.60, 44],
                            'Motricidad Gruesa' => [38.41, 46],
                            'Motricidad Fina' => [29.62, 41],
                            'Resolución de Problemas' => [34.98, 44],
                            'Socio-Individual' => [33.16, 42],
                        ],
                        //debo cambiar yo 
                        '6' => [
                            'Comunicación' => [29.65, 39],
                            'Motricidad Gruesa' => [22.25, 34],
                            'Motricidad Fina' => [25.14, 36],
                            'Resolución de Problemas' => [27.72, 39],
                            'Socio-Individual' => [25.34, 36],
                        ],
                        '8' => [
                            'Comunicación' => [33.06, 47],
                            'Motricidad Gruesa' => [30.61, 41],
                            'Motricidad Fina' => [40.15, 47],
                            'Resolución de Problemas' => [36.17, 45],
                            'Socio-Individual' => [35.84, 44],
                        ],
                        '9' => [
                            'Comunicación' => [13.97, 30],
                            'Motricidad Gruesa' => [17.82, 32],
                            'Motricidad Fina' => [31.32, 42],
                            'Resolución de Problemas' => [28.72, 49],
                            'Socio-Individual' => [18.91, 31],
                        ],
                        '10'=> [
                            'Comunicación' => [22.87, 35],
                            'Motricidad Gruesa' => [30.07, 41],
                            'Motricidad Fina' => [37.97, 46],
                            'Resolución de Problemas' => [32.51, 42],
                            'Socio-Individual' => [27.25, 38],
                        ],
                        '12' => [
                            'Comunicación' => [15.64, 30],
                            'Motricidad Gruesa' => [21.49, 36],
                            'Motricidad Fina' => [34.50, 42],
                            'Resolución de Problemas' => [27.32, 37],
                            'Socio-Individual' => [21.73, 34],
                        ],
                        '14' => [
                            'Comunicación' => [17.40, 32],
                            'Motricidad Gruesa' => [25.80, 39],
                            'Motricidad Fina' => [23.06, 35],
                            'Resolución de Problemas' => [22.56, 34],
                            'Socio-Individual' => [23.18, 36],
                        ],
                        '16' => [
                            'Comunicación' => [16.81, 31],
                            'Motricidad Gruesa' => [37.91, 47],
                            'Motricidad Fina' => [31.98, 42],
                            'Resolución de Problemas' => [30.51, 41],
                            'Socio-Individual' => [26.43, 37],
                        ],
                        '18'=> [
                            'Comunicación' => [13.06, 30],
                            'Motricidad Gruesa' => [37.38, 46],
                            'Motricidad Fina' => [34.32, 43],
                            'Resolución de Problemas' => [25.74, 36],
                            'Socio-Individual' => [27.19, 37],
                        ],
                        '20' => [
                            'Comunicación' => [20.50, 34],
                            'Motricidad Gruesa' => [39.89, 48],
                            'Motricidad Fina' => [36.05, 44],
                            'Resolución de Problemas' => [28.84, 39],
                            'Socio-Individual' => [33.36, 43],
                        ],
                        '22' => [
                            'Comunicación' => [13.04, 30],
                            'Motricidad Gruesa' => [27.75, 39],
                            'Motricidad Fina' => [29.61, 39],
                            'Resolución de Problemas' => [29.30, 39],
                            'Socio-Individual' => [30.07, 41],
                        ],
                        '24' => [
                            'Comunicación' => [25.17, 38],
                            'Motricidad Gruesa' => [38.07, 46],
                            'Motricidad Fina' => [35.16, 43],
                            'Resolución de Problemas' => [29.78, 39],
                            'Socio-Individual' => [31.54, 41],
                        ],
                        '27' => [
                            'Comunicación' => [24.02, 37],
                            'Motricidad Gruesa' => [28.01, 39],
                            'Motricidad Fina' => [18.42, 31],
                            'Resolución de Problemas' => [27.62, 38],
                            'Socio-Individual' => [25.31, 36],
                        ],
                        '30' => [
                            'Comunicación' => [33.30, 44],
                            'Motricidad Gruesa' => [36.14, 45],
                            'Motricidad Fina' => [19.25, 33],
                            'Resolución de Problemas' => [27.08, 43],
                            'Socio-Individual' => [32.01, 42],
                        ],
                        '33' => [
                            'Comunicación' => [25.36, 37],
                            'Motricidad Gruesa' => [34.80, 44],
                            'Motricidad Fina' => [12.28, 27],
                            'Resolución de Problemas' => [26.92, 38],
                            'Socio-Individual' => [28.96, 40],
                        ],
                        '36' => [
                            'Comunicación' => [30.99, 42],
                            'Motricidad Gruesa' => [36.99, 46],
                            'Motricidad Fina' => [18.07, 33],
                            'Resolución de Problemas' => [30.29, 41],
                            'Socio-Individual' => [35.33, 44],
                        ],
                        '42' => [
                            'Comunicación' => [27.06, 38],
                            'Motricidad Gruesa' => [36.27, 45],
                            'Motricidad Fina' => [19.82, 34],
                            'Resolución de Problemas' => [28.11, 40],
                            'Socio-Individual' => [31.12, 41],
                        ], 
                        '48' => [
                            'Comunicación' => [30.72, 42],
                            'Motricidad Gruesa' => [32.78, 43],
                            'Motricidad Fina' => [15.81, 30],
                            'Resolución de Problemas' => [31.30, 42],
                            'Socio-Individual' => [26.60, 37],
                        ],
                        '54' => [
                            'Comunicación' => [31.85, 43],
                            'Motricidad Gruesa' => [35.18, 44],
                            'Motricidad Fina' => [17.32, 31],
                            'Resolución de Problemas' => [28.12, 39],
                            'Socio-Individual' => [32.33, 43],
                        ],
                        '60' => [
                            'Comunicación' => [33.19, 43],
                            'Motricidad Gruesa' => [31.28, 42],
                            'Motricidad Fina' => [26.54, 39],
                            'Resolución de Problemas' => [29.99, 41],
                            'Socio-Individual' => [39.07, 47],
                        ],
                    ];

                
                    // Determinar el grupo de edad en meses para ASQ usando buenas prácticas
                    $grupoEdad = null;
                    $edades = [
                        ['min' => 0,   'max' => 2,   'grupo' => '2'],
                        ['min' => 3,   'max' => 4,   'grupo' => '4'],
                        ['min' => 5,   'max' => 6,   'grupo' => '6'],
                        ['min' => 7,   'max' => 8,   'grupo' => '8'],
                        ['min' => 9,   'max' => 9,   'grupo' => '9'],
                        ['min' => 10,  'max' => 10,  'grupo' => '10'],
                        ['min' => 11,  'max' => 12,  'grupo' => '12'],
                        ['min' => 13,  'max' => 14,  'grupo' => '14'],
                        ['min' => 15,  'max' => 16,  'grupo' => '16'],
                        ['min' => 17,  'max' => 18,  'grupo' => '18'],
                        ['min' => 19,  'max' => 20,  'grupo' => '20'],
                        ['min' => 21,  'max' => 22,  'grupo' => '22'],
                        ['min' => 23,  'max' => 25,  'grupo' => '24'],
                        ['min' => 26,  'max' => 28,  'grupo' => '27'],
                        ['min' => 29,  'max' => 31,  'grupo' => '30'],
                        ['min' => 32,  'max' => 34,  'grupo' => '33'],
                        ['min' => 35,  'max' => 38,  'grupo' => '36'],
                        ['min' => 39,  'max' => 44,  'grupo' => '42'],
                        ['min' => 45,  'max' => 50,  'grupo' => '48'],
                        ['min' => 51,  'max' => 56,  'grupo' => '54'],
                        ['min' => 57,  'max' => 66,  'grupo' => '60'],
                    ];

                    foreach ($edades as $edad) {
                        if ($ageMonths >= $edad['min'] && $ageMonths <= $edad['max']) {
                            $grupoEdad = $edad['grupo'];
                            break;
                        }
                    }

                    if (!$grupoEdad) {
                        return 'Edad fuera de rango para ASQ, hubo un error al asignar este test.';
                    }

                    $rangos = $rangosPorEdad[$grupoEdad];

                    $resultado[] = $this->evaluarASQ($puntaje1, $rangos['Comunicación'], 'Comunicación');
                    $resultado[] = $this->evaluarASQ($puntaje2, $rangos['Motricidad Gruesa'], 'Motricidad Gruesa');
                    $resultado[] = $this->evaluarASQ($puntaje3, $rangos['Motricidad Fina'], 'Motricidad Fina');
                    $resultado[] = $this->evaluarASQ($puntaje4, $rangos['Resolución de Problemas'], 'Resolución de Problemas');
                    $resultado[] = $this->evaluarASQ($puntaje5, $rangos['Socio-Individual'], 'Socio-Individual');

                    return json_encode($resultado);
                    

                

                case 'AUDIOLOGÍA':
                    //test id 3
                    //pendiente a reunión
                    
                case 'OPTIMETRÍA':
                    //test id 4
                    //no se hace porque está incompleto el test físico
                case 'SCQ':
                    //test id 5
                    //pendiente por complejidad del test
                case 'TONI':
                    //test id 6
                case 'CBCL':
                    //test id 7
                case 'SCL-90-R':
                    //test id 8
                case 'DAST':
                    //test id 9
                    return match (true) {
                        $puntaje1 == 0 => 'No hay problema. Acción sugerida: No en este momento.',
                        $puntaje1 >= 1 && $puntaje1 <= 2 => 'Nivel Bajo. Acción sugerida: Monitoreo, re-evaluar posteriormente.',
                        $puntaje1 >= 3 && $puntaje1 <= 5 => 'Nivel moderado. Acción sugerida: Mayor investigación.',
                        $puntaje1 >= 6 && $puntaje1 <= 8 => 'Nivel substancial. Acción sugerida: Evaluación intensiva.',
                        $puntaje1 >= 9 && $puntaje1 <= 10 => 'Nivel severo. Acción sugerida: Evaluación intensiva.',
                        default => 'Puntaje fuera de rango para DAST-10.',
                    };

                case 'AUDIT':
                    //test id 10
                    // <=15 Se recomienda dar consejos enfocados en la reducción de consumo de riesgos
                    // <=19 Se recomienda terapia breve y un abordaje continuado
                    // >=20 Requiere una evaluación diagnóstica más amplia de la dependencia de alcohol
                    return match (true) {
                        $puntaje1 <= 15 => 'Se recomienda dar consejos enfocados en la reducción de consumo de riesgos',
                        $puntaje1 <= 19 => 'Se recomienda terapia breve y un abordaje continuado',
                        $puntaje1 >= 20 => 'Requiere una evaluación diagnóstica más amplia de la dependencia de alcohol',
                    };

                case 'PID':
                    //test id 11

                    //puntaje1 "Afecto Negativo"
                    //puntaje2 "Desapego"
                    //puntaje3 "Antagonismo"
                    //puntaje4 "Disinhibición"
                    //puntaje5 "Psicoticismo"
            
                    // <=1 Rasgos Positivos
                    // <=2 Rasgos Normales
                    // <=3 Rasgos Patológicos
                    //en este caso recibo los 5 puntajes y los evalúo, debo retornar un array con los resultados de cada uno
                    $resultados = [];
                    $resultados['Afecto Negativo'] = match (true) {
                        $puntaje1 <= 1 => 'Rasgos Positivos',
                        $puntaje1 <= 2 => 'Rasgos Normales',
                        $puntaje1 <= 3 => 'Rasgos Patológicos',     
                    };
                    $resultados['Desapego'] = match (true) {
                        $puntaje2 <= 1 => 'Rasgos Positivos',
                        $puntaje2 <= 2 => 'Rasgos Normales',
                        $puntaje2 <= 3 => 'Rasgos Patológicos',     
                    };
                    $resultados['Antagonismo'] = match (true) {
                        $puntaje3 <= 1 => 'Rasgos Positivos',
                        $puntaje3 <= 2 => 'Rasgos Normales',
                        $puntaje3 <= 3 => 'Rasgos Patológicos',    
                    };
                    $resultados['Disinhibición'] = match (true) {
                        $puntaje4 <= 1 => 'Rasgos Positivos',
                        $puntaje4 <= 2 => 'Rasgos Normales',
                        $puntaje4 <= 3 => 'Rasgos Patológicos',    
                    };
                    $resultados['Psicoticismo'] = match (true) {
                        $puntaje5 <= 1 => 'Rasgos Positivos',
                        $puntaje5 <= 2 => 'Rasgos Normales',
                        $puntaje5 <= 3 => 'Rasgos Patológicos',    
                    };
                    return json_encode($resultados);


                case 'COHEN':
                    //test id 12
                    // <=14 Casi nunca o nunca esta estresado
                    // <=28 De vez en cuando
                    // <=42 A menudo
                    // <=56 Muy a menudo
                return match (true) {
                    $puntaje1 <= 14 => 'Casi nunca o nunca está estresado',
                    $puntaje1 <= 28 => 'De vez en cuando está estresado',
                    $puntaje1 <= 42 => 'A menudo está estresado',
                    default => 'Muy a menudo está estresado',
                };

                case 'FAB':
                    //test id 13
                    //Se ha establecido que una puntuación igual o menor a 11 puntos puede indicar un deterioro en la función ejecutiv
                    
                    return match (true) {
                        $puntaje1 <= 11 => 'Puede indicar un deterioro en la función ejecutiva',
                        $puntaje1 > 11 => 'Función ejecutiva adecuada',
                    };

                    case 'MOCA':
                    //test id 14
                    //pendiente a reunión
                    // <=25 Deterioro cognitivo leve
                    // <=18 Deterioro cognitivo moderado
                    // <=10 Deterioro cognitivo severo  
                    return match (true) {
                        $puntaje1 <= 10 => 'Deterioro cognitivo severo',
                        $puntaje1 <= 18 => 'Deterioro cognitivo moderado',
                        $puntaje1 <= 25 => 'Deterioro cognitivo leve',
                        default => 'Función cognitiva adecuada',
                    };
              
                
                

                default:
                    return 'Tipo de test no reconocido';
            }
        }

        private function evaluarASQ($puntaje, $limites, $area)
        {
            if ($puntaje <= $limites[0]) {
                return [
                    'area' => $area,
                    'mensaje' => 'El puntaje está por debajo de las expectativas. Quizás necesite una evaluación más detallada.',
                ];
            } elseif ($puntaje > $limites[0] && $puntaje <= $limites[1]) {
                return [
                    'area' => $area,
                    'mensaje' => 'El puntaje está apenas por encima de las expectativas. Proporcione actividades adicionales para ayudarle al bebé y vigile su progreso.',
                ];
            } else {
                return [
                    'area' => $area,
                    'mensaje' => 'El puntaje está por encima de las expectativas, y el desarrollo parece adecuado para su edad.',
                ];
            }
        }

        //funcion de prueba para el resultado de vineland 3
        public function vineland3Test(Request $request)
        {
            $validatedData = $request->validate([
                'patient_id' => 'required|exists:patients,id',
                'test_type_id' => 'required|exists:test_types,id',
                'evaluator_id' => 'required|exists:users,id',
                'puntaje1' => 'required|numeric|min:0', // Comportamiento Adaptativo (ABC)
                'puntaje2' => 'nullable|numeric|min:0', // Comunicación
                'puntaje3' => 'nullable|numeric|min:0', // Habilidades para la Vida
                'puntaje4' => 'nullable|numeric|min:0', // Socialización
                'puntaje5' => 'nullable|numeric|min:0', // Habilidades Motoras (opcional)
            ]);

            // Obtener la edad del paciente
            $patient = Patient::find($validatedData['patient_id']);
            $birthDate = Carbon::parse($patient->birth_date);
            $now = Carbon::now('America/Guayaquil');

            // Calcular edad en años y meses
            $totalMeses = $birthDate->diffInMonths($now);
            $edad = intdiv($totalMeses, 12);
            $meses = $totalMeses % 12;

            // Buscar el intervalo correspondiente
            $baremos = [
                '0:0-0:11' => [0, 11],
                '1:0-1:11' => [12, 23],
                '2:0-2:11' => [24, 35],
                '3:0-3:3' => [36, 39],
                '3:4-3:7' => [40, 43],
                '3:8-3:11' => [44, 47],
                '4:0-4:5' => [48, 53],
                '4:6-4:11' => [54, 59],
                '5:0-5:5' => [60, 65],
                '5:6-5:11' => [66, 71],
                '6:0–6:5' => [72, 77],
                '6:6–6:11' => [78, 83],
                '7:0–7:5' => [84, 89],
                '7:6–7:11' => [90, 95],
                '8:0–8:5' => [96, 101],
                '8:6–8:11' => [102, 107],
                '9:0–9:5' => [108, 113],
                '9:6–9:11' => [114, 119],
                '10:0–10:11' => [120, 131],
                '11:0–11:11' => [132, 143],
                '12:0–12:11' => [144, 155],
                '13:0–13:11' => [156, 167],
                '14:0–14:11' => [168, 179],
                '15:0–15:11' => [180, 191],
                '16:0–16:11' => [192, 203],
                '17:0–18:11' => [204, 227],
                '19:0-20:11' => [228, 251],
                '21:0-49:11' => [252, 599],
                '50:0-69:11' => [600, 839],
                '70:0-90+' => [840, 1080],
            ];

            $baremosSubdominio = [
                // 0 años (0-11 meses)
                '0:0-0:0:30' => [0, 0.5],  // 0-0.5 meses
                '0:1:0–0:1:30' => [1, 1.5],
                '0:2:0–0:2:30' => [2, 2.5],
                '0:3:0–0:3:30' => [3, 3.5],
                '0:4:0–0:4:30' => [4, 4.5],
                '0:5:0–0:5:30' => [5, 5.5],
                '0:6:0–0:6:30' => [6, 6.5],
                '0:7:0–0:7:30' => [7, 7.5],
                '0:8:0–0:8:30' => [8, 8.5],
                '0:9:0–0:9:30' => [9, 9.5],
                '0:10:0–0:10:30' => [10, 10.5],
                '0:11:0–0:11:30' => [11, 11.5],

                // 1 año (12-23 meses)
                '1:0:0–1:0:30' => [12, 12.5],
                '1:1:0–1:1:30' => [13, 13.5],
                '1:2:0–1:2:30' => [14, 14.5],
                '1:3:0–1:3:30' => [15, 15.5],
                '1:4:0–1:4:30' => [16, 16.5],
                '1:5:0–1:5:30' => [17, 17.5],
                '1:6:0–1:6:30' => [18, 18.5],
                '1:7:0–1:7:30' => [19, 19.5],
                '1:8:0–1:8:30' => [20, 20.5],
                '1:9:0–1:9:30' => [21, 21.5],
                '1:10:0–1:10:30' => [22, 22.5],
                '1:11:0–1:11:30' => [23, 23.5],

                // 2 años (24-35 meses)
                '2:0:0–2:1:30' => [24, 25.5],
                '2:2:0–2:3:30' => [26, 27.5],
                '2:4:0–2:5:30' => [28, 29.5],
                '2:6:0–2:7:30' => [30, 31.5],
                '2:8:0–2:9:30' => [32, 33.5],
                '2:10:0–2:11:30' => [34, 35.5],

                // 3 años (36-47 meses)
                '3:0–3:1' => [36, 37.999], 
                '3:2–3:3' => [38, 39.999],
                '3:4–3:5' => [40, 41.999],
                '3:6–3:7' => [42, 43.999],
                '3:8–3:9' => [44, 45.999],
                '3:10–3:11' => [46, 47.999],

                // 4 años (48-59 meses)
                '4:0–4:1' => [48, 49.999],
                '4:2–4:3' => [50, 51.999],
                '4:4–4:5' => [52, 53.999],
                '4:6–4:7' => [54, 55.999],
                '4:8–4:9' => [56, 57.999],
                '4:10–4:11' => [58, 59.999],

                // 5 años (60-71 meses)
                '5:0-5:2' => [60, 62.999],
                '5:3–5:5' => [63, 65.999],
                '5:6–5:8' => [66, 68.999],
                '5:9–5:11' => [69, 71.999],

                // 6 años (72-83 meses)
                '6:0-6:2' => [72, 74.999],
                '6:3–6:5' => [75, 77.999],
                '6:6–6:8' => [78, 80.999],
                '6:9–6:11' => [81, 83.999],

                // 7 años (84-95 meses)
                '7:0–7:2' => [84, 86.999],
                '7:3–7:5' => [87, 89.999],
                '7:6–7:8' => [90, 92.999],
                '7:9–7:11' => [93, 95.999],

                // 8 años (96-107 meses)
                '8:0–8:2' => [96, 98.999],
                '8:3–8:5' => [99, 101.999],
                '8:6–8:8' => [102, 104.999],
                '8:9–8:11' => [105, 107.999],

                // 9 años (108-119 meses)
                '9:0–9:3' => [108, 111.999], // 9 años y 0 meses hasta 9 años, 3 meses y 30 días
                '9:4–9:7' => [112, 115.999],
                '9:8–9:11' => [116, 119.999],
            
                // 10 años (120-131 meses)
                '10:0–10:3' => [120, 123.999],
                '10:4–10:7' => [124, 127.999],
                '10:8–10:11' => [128, 131.999],

                // 11 años (132-143 meses)
                '11:0–11:3' => [132, 135.999],
                '11:4–11:7' => [136, 139.999],
                '11:8–11:11' => [140, 143.999],

                // 12 años (144-155 meses)
                '12:0–12:5' => [144, 149.999],
                '12:6–12:11' => [150, 155.999],

                // 13 años (156-167 meses)
                '13:0–13:5' => [156, 161.999],
                '13:6–13:11' => [162, 167.999],

                // 14 años (168-179 meses)
                '14:0–14:5' => [168, 173.999],
                '14:6–14:11' => [174, 179.999],

                // 15 años (180-191 meses)
                '15:0–15:5' => [180, 185.999],
                '15:6–15:11' => [186, 191.999],

                // 16 años (192-203 meses)
                '16:0–16:5' => [192, 197.999],
                '16:6–16:11' => [198, 203.999],

                // 17 años (204-215 meses)
                '17:0–17:5' => [204, 209.999],
                '17:6–17:11' => [210, 215.999],

                // 18 años (216-227 meses)
                '18:0–18:11' => [216, 227.999],

                // Adultos (19+ años)
                '19:0-19:11' => [228, 239.999],
                '20:0-20:11' => [240, 251.999],
                '21:0-29:11' => [252, 359.999],
                '30:0-39:11' => [360, 479.999],
                '40:0-40:11' => [480, 491.999],
                '50:0-50:11' => [600, 611.999],
                '60:0-60:11' => [720, 731.999],
                '70:0-70:11' => [840, 851.999],
                '80:0-80:11' => [960, 971.999],
                '90+' => [972, 1080],
            ];

            $dominio = null;
            foreach ($baremos as $etiqueta => [$min, $max]) {
                if ($totalMeses >= $min && $totalMeses <= $max) {
                    $dominio = $etiqueta;
                    break;
                }
            }

            if (!$dominio) {
                return response()->json(['error' => 'Edad fuera de los rangos definidos'], 400);
            }

            $subdominio = null;
            foreach ($baremosSubdominio as $etiqueta => [$min, $max]) {
                if ($totalMeses >= $min && $totalMeses < $max) { // Usar "<" en lugar de "<="
                    $subdominio = $etiqueta;
                    break;
                }
            }

            $validatedData['Baremos_subdominio'] = $subdominio;

            // Asignar al array validado
            $validatedData['Baremos_dominio'] = $dominio;

            // Retornar el resultado
            return response()->json([
                'message' => 'Datos recibidos correctamente',
                'data' => $validatedData,
                'edad' => [
                    'años' => $edad,
                    'meses' => $meses,
                ],
            ], 200);
        }









}
