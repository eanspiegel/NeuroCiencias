<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Test;
use App\Models\TestType;
use App\Models\Patient;
use App\Models\RespuestaTest;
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
        'puntaje6' => 'nullable|numeric',
        // Campo opcional para el JSON de respuestas
        'respuestas_json' => 'nullable|array',
    ]);

    // Asignar el resultado según tipo y puntaje
    $resultado = $this->assignResult($request->test_type_id, $request->patient_id, $request->puntaje1, 
        $request->puntaje2, $request->puntaje3, $request->puntaje4, $request->puntaje5, $request->puntaje6);

    // Verificar si hay un error en el resultado
    if (is_string($resultado) && (
        strpos($resultado, 'Edad fuera de rango') !== false ||
        strpos($resultado, 'Tipo de test no encontrado') !== false ||
        strpos($resultado, 'Tipo de test no reconocido') !== false ||
        strpos($resultado, 'hubo un error') !== false ||
        strpos($resultado, 'Puntaje fuera de rango') !== false ||
        strpos($resultado, 'Baremo no encontrado') !== false
    )) {
        return response()->json(['error' => $resultado], 400);
    }
    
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
    $test = Test::create($request->only([
        'patient_id', 'test_type_id', 'evaluator_id', 
        'puntaje1', 'puntaje2', 'puntaje3', 'puntaje4', 'puntaje5', 'puntaje6', 
        'resultado'
    ]));

    // Si se enviaron respuestas JSON, guardarlas en la tabla respuestas_test
    if ($request->has('respuestas_json') && $request->respuestas_json !== null) {
        RespuestaTest::create([
            'test_id' => $test->id,
            'respuestas_json' => $request->respuestas_json
        ]);
    }

    // Cargar las respuestas en la respuesta del test
    $test->load('respuesta');

    return response()->json([
        'test' => $test,
        'respuestas_guardadas' => $request->has('respuestas_json') && $request->respuestas_json !== null,
        'message' => 'Test creado exitosamente' . ($request->has('respuestas_json') ? ' con respuestas JSON' : '')
    ], 201);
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
        
        // Verificar si hay un error en el resultado
        if (is_string($resultado) && (
            strpos($resultado, 'Edad fuera de rango') !== false ||
            strpos($resultado, 'Tipo de test no encontrado') !== false ||
            strpos($resultado, 'Tipo de test no reconocido') !== false ||
            strpos($resultado, 'hubo un error') !== false ||
            strpos($resultado, 'Puntaje fuera de rango') !== false ||
            strpos($resultado, 'Baremo no encontrado') !== false
        )) {
            return response()->json(['error' => $resultado], 400);
        }
        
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
    private function assignResult($testTypeId, $patientId, $puntaje1, $puntaje2 = null, $puntaje3 = null, $puntaje4 = null, $puntaje5 = null, $puntaje6 = null)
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
                $rangosPorEdad = config('tablas.baremos_asq');
                $edades = config('tablas.rango_edades_asq');
            
                // Calcular la edad en días para ASQ (más preciso)
                $ageDays = $birthDate->diffInDays($now);
                
                // Determinar el grupo de edad en días para ASQ
                $grupoEdad = null;
                $rangoEncontrado = null;
                
                foreach ($edades as $edad) {
                    if ($ageDays >= $edad['min'] && $ageDays <= $edad['max']) {
                        $grupoEdad = $edad['grupo'];
                        $rangoEncontrado = $edad;
                        break;
                    }
                }

                // Verificar si se encontró un grupo válido
                if (!$grupoEdad) {
                    return 'Edad fuera de rango para ASQ. Edad actual: ' . $ageDays . ' días (' . $ageYears . ' años, ' . ($ageMonths % 12) . ' meses). El test ASQ está disponible para edades de 30 días (1 mes) a 1980 días (66 meses).';
                }

                // Verificar si existe el baremo para este grupo
                if (!isset($rangosPorEdad[$grupoEdad])) {
                    return 'Baremo no encontrado para el grupo ASQ de ' . $grupoEdad . ' meses. Contacte al administrador del sistema.';
                }

                $rangos = $rangosPorEdad[$grupoEdad];

                // Evaluar cada área del desarrollo
                $resultado = [];
                $resultado[] = $this->evaluarASQ($puntaje1, $rangos['Comunicación'], 'Comunicación');
                $resultado[] = $this->evaluarASQ($puntaje2, $rangos['Motricidad Gruesa'], 'Motricidad Gruesa');
                $resultado[] = $this->evaluarASQ($puntaje3, $rangos['Motricidad Fina'], 'Motricidad Fina');
                $resultado[] = $this->evaluarASQ($puntaje4, $rangos['Resolución de Problemas'], 'Resolución de Problemas');
                $resultado[] = $this->evaluarASQ($puntaje5, $rangos['Socio-Individual'], 'Socio-Individual');

                // Agregar información del grupo de edad usado
                $resultado[] = [
                    'grupo_edad_usado' => $grupoEdad . ' meses'
                ];

                return json_encode($resultado);
                

            

            case 'AUDIOLOGÍA':
                //test id 3
                //pendiente a reunión
                
            case 'OPTIMETRÍA':
                //test id 4
                // Cada puntaje corresponde a un grupo:
                // puntaje1: REFLEJOS DIRECTOS, INDIRECTOS Y ACOMODATIVOS
                // puntaje2: VALORACIONES REFRACTIVAS
                // puntaje3: VALORACIONES ACOMODATIVAS
                // puntaje4: INTEGRAL OPTOMETRÍA
                // puntaje5: FUNCIONES VISUALES
                // puntaje6: VALORACIÓN MOTORA

                $grupos = [
                    'REFLEJOS DIRECTOS, INDIRECTOS Y ACOMODATIVOS',
                    'VALORACIONES REFRACTIVAS',
                    'VALORACIONES ACOMODATIVAS',
                    'INTEGRAL OPTOMETRÍA',
                    'FUNCIONES VISUALES',
                    'VALORACIÓN MOTORA',
                ];

                $evaluarOptometria = function($puntaje) {
                    if ($puntaje === null) {
                        return 'Puntaje no proporcionado';
                    }
                    return match (true) {
                        $puntaje >= 1500 => 'Prioridad Máxima 3',
                        $puntaje >= 1000 => 'Prioridad Máxima 2',
                        $puntaje >= 500 => 'Prioridad Máxima',
                        $puntaje >= 200 => 'Relevante 2',
                        $puntaje >= 100 => 'Relevante',
                        $puntaje >= 30 => 'Mediano Relevante 3',
                        $puntaje >= 20 => 'Mediano Relevante 2',
                        $puntaje >= 10 => 'Mediano Relevante',
                        $puntaje >= 1 => 'Poco Relevante',
                        $puntaje == 0 => 'Sin Problemas',
                        default => 'Puntaje fuera de rango para Optometría.',
                    };
                };

                $resultados = [];
                for ($i = 1; $i <= 6; $i++) {
                    $puntajeVar = ${"puntaje$i"};
                    $grupo = $grupos[$i - 1];
                    $resultados[$grupo] = $evaluarOptometria($puntajeVar);
                }

                return json_encode($resultados);
                




            case 'SCQ':
                //test id 5
                // Evaluar con un solo puntaje para detección de autismo
                return match (true) {
                    $puntaje1 <= 15 => 'Posible Autismo',
                    default => 'Sin Problemas',
                };
                

                
            case 'TONI':
                $rawScore = $puntaje1;
                
                // Determinar el baremo basado en la edad
                $baremo = null;
                $baremosDisponibles = config('tablas.baremos_toni_rangos');

                foreach ($baremosDisponibles as $rango => [$min, $max]) {
                    if ($ageMonths >= $min && $ageMonths <= $max) {
                        $baremo = $rango;
                        break;
                    }
                }

                if (!$baremo) {
                    return 'Edad fuera de rango para TONI, hubo un error al asignar este test.';
                }

                $tablaBaremos = config('tablas.baremos_toni.grupo_a1');
                
                if (!isset($tablaBaremos[$baremo])) {
                    return 'Baremo no encontrado para TONI.';
                }

                $ci = $tablaBaremos[$baremo][$rawScore] ?? null;
                
                if ($ci === null) {
                    return 'Puntaje fuera de rango para el baremo TONI.';
                }

                $interpretacion = match (true) {
                    $ci >= 130 => 'Muy superior',
                    $ci >= 120 && $ci <= 129 => 'Superior',
                    $ci >= 110 && $ci <= 119 => 'Promedio alto',
                    $ci >= 90 && $ci <= 109 => 'Promedio',
                    $ci >= 80 && $ci <= 89 => 'Promedio bajo',
                    $ci >= 70 && $ci <= 79 => 'Bajo',
                    default => 'Muy bajo',
                };

                return json_encode([
                    'Baremo' => $baremo,
                    'CI' => $ci,
                    'Interpretación' => $interpretacion,
                ]);


                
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


        //funcion de prueba para el resultado de toni
    function pruebatoni (Request $request) {
        $validatedData = $request->validate([
            'rawScore' => 'required|integer',
            'baremo' => 'required|string',
        ]);

        $rawScore = $validatedData['rawScore'];
        $baremo = $validatedData['baremo'];

        $tablabaremos = config("tablas.baremos_toni.grupo_a1");

        if (!isset($tablabaremos[$baremo])) {
            return response()->json(['message' => 'Baremo no encontrado'], 404);
        }

        $ci = $tablabaremos[$baremo][$rawScore] ?? null;

        return response()->json([
            'Puntaje en Bruto' => $rawScore,
            'Baremo' => $baremo,
            'CI' => $ci,
            'interpretacion' => match (true) {
                $ci >= 130 => 'Muy superior',
                $ci >= 120 && $ci <= 129 => 'Superior',
                $ci >= 110 && $ci <= 119 => 'Promedio alto',
                $ci >= 90 && $ci <= 109 => 'Promedio',
                $ci >= 80 && $ci <= 89 => 'Promedio bajo',
                $ci >= 70 && $ci <= 79 => 'Bajo',
                default => 'Muy bajo',
            },
        ]);
    }

    // Función de prueba para verificar rangos ASQ
    public function pruebaASQ(Request $request) {
        $validatedData = $request->validate([
            'birth_date' => 'required|date',
        ]);

        $birthDate = Carbon::parse($validatedData['birth_date']);
        $now = Carbon::now('America/Guayaquil');
        
        $ageYears = $birthDate->diffInYears($now);
        $ageMonths = $birthDate->diffInMonths($now);
        $ageDays = $birthDate->diffInDays($now);

        $edades = config('tablas.rango_edades_asq');
        
        // Determinar el grupo de edad
        $grupoEdad = null;
        $rangoEncontrado = null;
        
        foreach ($edades as $edad) {
            if ($ageDays >= $edad['min'] && $ageDays <= $edad['max']) {
                $grupoEdad = $edad['grupo'];
                $rangoEncontrado = $edad;
                break;
            }
        }

        $baremos = config('tablas.baremos_asq');
        $barmeoDisponible = isset($baremos[$grupoEdad]) ? 'Sí' : 'No';

        return response()->json([
            'fecha_nacimiento' => $validatedData['birth_date'],
            'edad_calculada' => [
                'años' => $ageYears,
                'meses' => $ageMonths,
                'días' => $ageDays,
                'formateada' => $ageYears . ' años, ' . ($ageMonths % 12) . ' meses, ' . ($ageDays % 30) . ' días'
            ],
            'grupo_asq_asignado' => $grupoEdad,
            'rango_encontrado' => $rangoEncontrado,
            'baremo_disponible' => $barmeoDisponible,
            'todos_los_rangos' => $edades,
            'mensaje' => $grupoEdad ? 
                "Paciente clasificado en grupo ASQ de {$grupoEdad} meses" : 
                "Edad fuera de rango para ASQ ({$ageDays} días)"
        ]);
    }  
}
