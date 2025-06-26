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
        // EL CODIGO DEBE TENER 8 CARACTERES 
        $request->validate([
            'code' => 'required|string|size:8|unique:patients,code',
            'name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'sex' => 'required|string|max:10|in:Masculino,Femenino',
            'institution' => 'required|string|max:255',
            'birth_date' => 'required|date',
            'created_by' => 'required|integer',
        ], [
            'code.required' => 'El código es obligatorio.',
            'code.size' => 'El código debe tener exactamente 8 caracteres.',
            'code.unique' => 'El código ya está en uso por otro paciente.',
            'name.required' => 'El nombre es obligatorio.',
            'last_name.required' => 'El apellido es obligatorio.',
            'sex.required' => 'El sexo es obligatorio.',
            'sex.in' => 'El sexo debe ser Masculino o Femenino.',
            'institution.required' => 'La institución es obligatoria.',
            'birth_date.required' => 'La fecha de nacimiento es obligatoria.',
            'birth_date.date' => 'La fecha de nacimiento debe ser una fecha válida.',
            'created_by.required' => 'El campo "creado por" es obligatorio.',
            'created_by.integer' => 'El campo "creado por" debe ser un número entero.',
        ]);


        // Create a new patient using the validated data
        $patient = Patient::create($request->all());

        // Return the created patient as a JSON response
        return response()->json($patient, 201);
    }

    public function update(Request $request, $id)
    {
        //el codigo puede ser el mismo o uno nuevo, pero no puede ser el mismo que otro paciente
        $request->validate([
            'code' => 'sometimes|required|string|size:8|unique:patients,code,' . $id,
            'name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'institution' => 'required|string|max:255',
            'birth_date' => 'required|date',
            'sex' => 'required|string|max:10|in:Masculino,Femenino',
            'created_by' => 'required|integer',
        ], [
            'code.required' => 'El código es obligatorio.',
            'code.size' => 'El código debe tener exactamente 8 caracteres.',
            'code.unique' => 'El código ya está en uso por otro paciente.',
            'name.required' => 'El nombre es obligatorio.',
            'last_name.required' => 'El apellido es obligatorio.',
            'institution.required' => 'La institución es obligatoria.',
            'birth_date.required' => 'La fecha de nacimiento es obligatoria.',
            'birth_date.date' => 'La fecha de nacimiento debe ser una fecha válida.',
            'sex.required' => 'El sexo es obligatorio.',
            'sex.in' => 'El sexo debe ser Masculino o Femenino.',
            'created_by.required' => 'El campo "creado por" es obligatorio.',
            'created_by.integer' => 'El campo "creado por" debe ser un número entero.',
        ]);


        $patient = Patient::findOrFail($id);

        $patient->update($request->only(['name', 'last_name', 'institution', 'birth_date', 'sex', 'created_by']));

        return response()->json($patient);
    }


    //funcion para ver todos los pacientes por su creador
    public function getPatientsByCreator($creatorId)
    {
        // Fetch patients created by the specified user
        $patients = Patient::where('created_by', $creatorId)->get();

        // Return the patients as a JSON response
        return response()->json($patients);
    }

    //funcion para accinar a un paciente por su edad un tipo de test, mapeado birth_d

    public function testspatients($patientId)
    {
        // Fetch the patient by ID
        $patient = Patient::find($patientId);
        
        if (!$patient) {
            return response()->json(['message' => 'Paciente no encontrado'], 404);
        }

        // Calculate the age of the patient
        $age = now()->diffInYears($patient->birth_date);

        // Logic to assign a test type based on age
        // This is a placeholder; you would implement your own logic here
        // si tiene menos de 18 años, asignar SCQ y PID DSM 5
        if ($age < 18) {
            $testType = ['SCQ', 'PID DSM 5'];
        } elseif ($age < 65) {
            $testType = ['COHEN'];
        } else {
            $testType = ['Vineland 3'];
        }

        // Return the assigned test type as a JSON response
        return response()->json(['test_type' => $testType]);
    }


    
   


    
    
   

}
