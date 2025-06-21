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
        // dump ($request->all());
        
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'test_type_id' => 'required|exists:test_types,id',
            'evaluator_id' => 'required|exists:users,id',
            'total_score' => 'required|numeric'
        ]);

        // Comprobar si el paciente ya tiene un test del mismo tipo
        $existingTest = Test::where('patient_id', $request->patient_id)
            ->where('test_type_id', $request->test_type_id)
            ->first();

        if ($existingTest) {
            return response()->json(['message' => 'El paciente ya tiene un test de este tipo'], 400);
        }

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

}
