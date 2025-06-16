<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Test;
use App\Models\Patient;

class TestController extends Controller
{
    // Ver todos los test
    public function index()
    {
        return response()->json(['message' => 'Lista de tests']);
    }

    // Ver los tests de un paciente específico por su ID, segun su edad se le asigna un test en la función 
    


}
