<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Test;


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
        'total_score' => 'required|numeric',
    ]);

    // Asignar el resultado según tipo y puntaje
    $resultado = $this->assignResult($request->test_type_id, $request->total_score);
    $request->merge(['resultado' => $resultado]);

    // Validar resultado luego de asignarlo
    $request->validate([
        'resultado' => 'required|string|max:255',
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
            'total_score' => 'required|numeric'
        ]);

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
    private function assignResult($testTypeId, $puntaje)
        {
            // Obtener el nombre del test según el ID
            $testType = \App\Models\TestType::find($testTypeId);
            if (!$testType) {
                return 'Tipo de test no encontrado';
            }

            $name = strtoupper($testType->name); // Asegúrate de que los nombres coincidan con el switch

            switch ($name) {
                case 'VINELAND 3':
                    if ($puntaje <= 7) return 'Consumo moderado o bajo riesgo';
                    elseif ($puntaje <= 15) return 'Consumo riesgoso';
                    else return 'Posible dependencia al alcohol';

                case 'DAST':
                    if ($puntaje == 0) return 'No hay uso problemático';
                    elseif ($puntaje <= 2) return 'Uso problemático leve';
                    elseif ($puntaje <= 5) return 'Uso problemático moderado';
                    else return 'Uso problemático severo';

                case 'COHEN':
                    if ($puntaje <= 13) return 'Bajo estrés';
                    elseif ($puntaje <= 26) return 'Estrés moderado';
                    else return 'Alto estrés';

                case 'SCL-90-R':
                    if ($puntaje < 1) return 'Sin síntomas significativos';
                    elseif ($puntaje < 2) return 'Síntomas leves';
                    elseif ($puntaje < 3) return 'Síntomas moderados';
                    else return 'Síntomas graves';

                case 'TONI':
                    if ($puntaje < 85) return 'Capacidad intelectual por debajo del promedio';
                    elseif ($puntaje <= 115) return 'Capacidad intelectual promedio';
                    else return 'Capacidad intelectual superior';

                case 'MOCA':
                    return ($puntaje >= 26) ? 'Función cognitiva normal' : 'Sospecha de deterioro cognitivo';

                case 'FAB':
                    if ($puntaje < 12) return 'Deterioro frontal significativo';
                    elseif ($puntaje <= 15) return 'Posible alteración frontal';
                    else return 'Funcionamiento frontal normal';

                // Casos sin reglas cuantitativas claras
                case 'CBCL':
                case 'SCQ':
                case 'VINELAND 3':
                case 'ASQ':
                case 'OPTIMETRÍA':
                case 'AUDIOLOGÍA':
                case 'PID':
                    return 'Evaluación clínica necesaria según análisis cualitativo';

                default:
                    return 'Tipo de test no reconocido';
            }
        }


}
