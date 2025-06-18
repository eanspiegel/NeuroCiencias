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
    public function puntuacion(Request $request)
    {
        dump ($request->all());
        
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'test_type_id' => 'required|exists:test_types,id',
            'evaluator_id' => 'required|exists:users,id',
            'total_score' => 'required|numeric'
        ]);

        $test = Test::create($request->all());

        return response()->json($test, 201);
    }


}
