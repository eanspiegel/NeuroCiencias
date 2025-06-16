<?php

namespace App\Http\Controllers;

use App\Models\TestType;
use Illuminate\Http\Request;



class TestTypesController extends Controller
{
   //funcion para obtener todos los tipos de test
    public function index(){
        return response()->json(TestType::all());
    }


}
