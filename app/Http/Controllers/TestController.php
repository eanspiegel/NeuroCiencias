<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Test;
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
            $patient = \App\Models\Patient::find($patientId);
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

                
                    if ($ageMonths < 3) {
                        $grupoEdad = '2';
                    } elseif ($ageMonths >= 3 && $ageMonths < 5) {
                        $grupoEdad = '4';
                    } elseif ($ageMonths >= 5 && $ageMonths < 7) {
                        $grupoEdad = '6';
                    } elseif ($ageMonths >= 7 && $ageMonths < 9) {
                        $grupoEdad = '8';
                    } elseif ($ageMonths >= 9 && $ageMonths < 10) {  
                        $grupoEdad = '9';
                    } elseif ($ageMonths >= 10 && $ageMonths < 11) {
                        $grupoEdad = '10';
                    } elseif ($ageMonths >= 11 && $ageMonths < 13) {
                        $grupoEdad = '12';
                    } elseif ($ageMonths >= 13 && $ageMonths < 15) {
                        $grupoEdad = '14';
                    } elseif ($ageMonths >= 15 && $ageMonths < 17) {
                        $grupoEdad = '16';
                    } elseif ($ageMonths >= 17 && $ageMonths < 19) {
                        $grupoEdad = '18';
                    } elseif ($ageMonths >= 19 && $ageMonths < 21) {
                        $grupoEdad = '20';
                    } elseif ($ageMonths >= 21 && $ageMonths < 23) {
                        $grupoEdad = '22';
                    } elseif ($ageMonths >= 23 && $ageMonths < 26) {
                        $grupoEdad = '24';
                    } elseif ($ageMonths >= 26 && $ageMonths < 29) {
                        $grupoEdad = '27';
                    } elseif ($ageMonths >= 29 && $ageMonths < 32) {
                        $grupoEdad = '30';
                    } elseif ($ageMonths >= 32 && $ageMonths < 35) {
                        $grupoEdad = '33';
                    } elseif ($ageMonths >= 35 && $ageMonths < 39) {
                        //nodias
                        $grupoEdad = '36';
                    } elseif ($ageMonths >= 39 && $ageMonths < 45) {
                        //nodias
                        $grupoEdad = '42';
                    } elseif ($ageMonths >= 45 && $ageMonths < 51) {
                        //nodias
                        $grupoEdad = '48';
                    } elseif($ageMonths >= 51 && $ageMonths < 57) {
                        // nodias
                        $grupoEdad = '54';
                    } elseif ($ageMonths >= 57 && $ageMonths <= 66) {
                        // nodias
                        $grupoEdad = '60';
                    } else {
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





}
