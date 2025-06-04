<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// Import the Patient model
use App\Models\Patient;

class PatientController extends Controller
{
    //

    // Function to get all patients
    public function index()
    {
        // Fetch all patients from the database
        $patients = Patient::all();

        // Return the patients as a JSON response
        return response()->json($patients);
    }
    public function show($id)
{
    $patient = Patient::find($id);
    if (!$patient) {
        return response()->json(['message' => 'Patient not found'], 404);
    }
    return response()->json($patient);
}

 
    //funcion para crear un paciente
    public function store(Request $request)
    {
        dump ($request->all());
        // Validate the incoming request data
                //agregar sexo del paciente 
                //correo de paciente con observaciones- poner el evaluador 
                // las pruebas al siguiente dia
        $request->validate([
            'name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'age' => 'required|integer',
            'age_type_id' => 'required|integer',
            'created_by' => 'required|integer',
        ]);

        // Create a new patient using the validated data
        $patient = Patient::create($request->all());

        // Return the created patient as a JSON response
        return response()->json($patient, 201);
    }

    public function update(Request $request, $id)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'last_name' => 'required|string|max:255',
        'age' => 'required|integer',
        'age_type_id' => 'required|integer',
    ]);

    $patient = Patient::findOrFail($id);

    $patient->update($request->only(['name', 'last_name', 'age', 'age_type_id']));

    return response()->json($patient);
}






    
    
   

}
