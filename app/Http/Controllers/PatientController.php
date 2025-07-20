<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// Import the Patient model
use App\Models\Patient;
use Carbon\Carbon;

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

    // Function to get a specific patient by ID
    //tambien mostrar los años y los meses de edad del paciente
    public function show($id)
    {

        $patient = Patient::find($id);
        if (!$patient) {
            return response()->json(['message' => 'Patient not found'], 404);
        }

        $birthDate = Carbon::parse($patient->birth_date);
        $ageInYears = (int)$birthDate->diffInYears(Carbon::now());
        $ageInMonths = (int)$birthDate->diffInMonths(Carbon::now());

        // Nota: Años y meses del paciente
        $patient->age = [
            'Años' => $ageInYears,
            'Meses' => $ageInMonths
        ];

        return response()->json($patient);
    }

 
    //funcion para crear un paciente
    public function store(Request $request)
    {
        // EL CODIGO DEBE TENER 8 CARACTERES 
        $request->validate([
            'id' => 'required|integer|unique:patients,id',
            'code' => 'required|string|size:8|unique:patients,code',
            'name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'sex' => 'required|string|max:10|in:Masculino,Femenino',
            'institution' => 'required|string|max:255',
            'birth_date' => 'required|date',
            'created_by' => 'required|integer|exists:users,id',
        ], [
            'id.required' => 'El ID es obligatorio.',
            'id.integer' => 'El ID debe ser un número entero.',
            'id.unique' => 'El ID ya está en uso por otro paciente.',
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
            'created_by.exists' => 'El usuario especificado no existe.',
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
            'created_by' => 'required|integer|exists:users,id',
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
            'created_by.exists' => 'El usuario especificado no existe.',
        ]);


        $patient = Patient::findOrFail($id);

        // $patient->update($request->only(['name', 'last_name', 'institution', 'birth_date', 'sex', 'created_by']));
        $patient->update($request->only(['code','name', 'last_name', 'institution', 'birth_date', 'sex', 'created_by']));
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
        $patient = Patient::find($patientId);

        if (!$patient) {
            return response()->json(['message' => 'Paciente no encontrado'], 404);
        }

        // Parseamos la fecha de nacimiento correctamente
        $birthDate = Carbon::parse($patient->birth_date);
        $now = Carbon::now('America/Guayaquil');

        // Aseguramos que la fecha de nacimiento es pasada
        if ($birthDate->greaterThan($now)) {
            return response()->json(['message' => 'Fecha de nacimiento en el futuro'], 400);
        }

        // Calcular edad correctamente
        $ageYears = $birthDate->diffInYears($now);
        $ageMonths = $birthDate->diffInMonths($now);

        

            // Inicializamos arreglo de test
        $testType = [ 'Vineland 3' ];

        // Condiciones acumulativas
        if ($ageMonths <= 66) {
            $testType[] = 'ASQ 66';
        }
        if ($ageYears >= 3) {
            $testType[] = 'AUDIOLOGÍA';
            $testType[] = 'OPTOMETRÍA';
        }
        if ($ageYears >= 4) {
            $testType[] = 'SCQ';
        }

        if ($ageYears >= 6) {
            $testType[] = 'TONI';
            $testType[] = 'CBCL';
        }
        if ($ageYears >=13){
            $testType[] = 'SCL-90-R';
        }
        if ($ageYears >=17){
            $testType[] = 'DAST';
        }
        if ($ageYears >=18){
            $testType[] = 'AUDIT';
            $testType[] = 'PID';
            $testType[] = 'COHEN';
            $testType[] = 'FAB';
            $testType[] = 'MOCA';

        }


        // Si no se asignó ningún test, usar Vineland 3
        if (empty($testType)) {
            $testType[] = 'No se asignó ningún test a este paciente, verifique la edad.';
        }

        return response()->json([
            'test_type' => $testType,
            'edad' => "$ageYears años, $ageMonths meses"
        ]);
    }

           // Obtener todos los test con estado de realización por paciente
    public function getTestStatusByPatient($patientId)
    {
        $patient = Patient::find($patientId);

        if (!$patient) {
            return response()->json(['message' => 'Paciente no encontrado'], 404);
        }

        $allTests = TestType::all();
        $realizados = Test::where('patient_id', $patientId)->pluck('test_type_id')->toArray();

        $response = $allTests->map(function ($testType) use ($realizados) {
            return [
                'id' => $testType->id,
                'name' => $testType->name,
                'description' => $testType->description,
                'status' => in_array($testType->id, $realizados) ? 'completado' : 'Pendiente',
            ];
        });

        return response()->json($response);
    }

    public function getResultado($patientId, $testId)
    {
        // Buscar el test con ese ID y paciente
        $test = Test::where('test_type_id', $testId)
                    ->where('patient_id', $patientId)
                    ->first();

        if (!$test) {
            return response()->json(['message' => 'Resultado no encontrado'], 404);
        }

        // Retornamos todos los puntajes y la interpretación
        return response()->json([
            'puntaje1' => $test->puntaje1,
            'puntaje2' => $test->puntaje2,
            'puntaje3' => $test->puntaje3,
            'puntaje4' => $test->puntaje4,
            'puntaje5' => $test->puntaje5,
            'resultado' => $test->resultado ?? null,
        ]);
    }

}
