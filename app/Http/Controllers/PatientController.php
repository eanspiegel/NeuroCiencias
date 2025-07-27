<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Test;
use App\Models\TestType;
use App\Models\User;
use App\Models\RespuestaTest;
use App\Services\PatientService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PatientController extends Controller
{
    private PatientService $patientService;

    public function __construct(PatientService $patientService)
    {
        $this->patientService = $patientService;
    }

    /**
     * Obtiene una lista paginada de todos los pacientes con filtros de búsqueda
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $patients = $this->patientService->getPaginatedPatients($request);
            
            return response()->json([
                'status' => 'success',
                'data' => $patients->items(),
                'pagination' => [
                    'current_page' => $patients->currentPage(),
                    'last_page' => $patients->lastPage(),
                    'per_page' => $patients->perPage(),
                    'total' => $patients->total(),
                    'from' => $patients->firstItem(),
                    'to' => $patients->lastItem(),
                ],
                'filters' => $this->getAvailableFilters(),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error al obtener la lista de pacientes',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Busca pacientes por término específico (endpoint rápido para autocomplete)
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function search(Request $request): JsonResponse
    {
        $request->validate([
            'term' => 'required|string|min:2|max:100',
            'limit' => 'nullable|integer|min:1|max:50'
        ]);

        try {
            $term = $request->get('term');
            $limit = $request->get('limit', 10);
            
            $patients = $this->patientService->searchPatients($term, $limit);
            
            return response()->json([
                'status' => 'success',
                'data' => $patients,
                'count' => $patients->count()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error en la búsqueda de pacientes',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtiene estadísticas generales de pacientes
     *
     * @return JsonResponse
     */
    public function statistics(): JsonResponse
    {
        try {
            $statistics = $this->patientService->getPatientStatistics();
            
            return response()->json([
                'status' => 'success',
                'data' => $statistics
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error al obtener estadísticas',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Muestra un paciente específico con información adicional
     *
     * @param int $id
     * @return JsonResponse
     */
    public function show(int $id): JsonResponse
    {
        try {
            $patient = Patient::with(['creator:id,name,last_name,username'])
                ->findOrFail($id);

            $patientData = $this->enrichPatientData($patient);

            return response()->json([
                'status' => 'success',
                'data' => $patientData
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Paciente no encontrado'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error al obtener el paciente',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Crea un nuevo paciente
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        $validatedData = $request->validate([
            'code' => 'required|string|size:8|unique:patients,code',
            'name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'sex' => 'required|string|in:Masculino,Femenino',
            'institution' => 'required|string|max:255',
            'birth_date' => 'required|date|before:today',
        ], [
            'code.required' => 'El código es obligatorio.',
            'code.size' => 'El código debe tener exactamente 8 caracteres.',
            'code.unique' => 'El código ya está en uso por otro paciente.',
            'name.required' => 'El nombre es obligatorio.',
            'name.max' => 'El nombre no puede superar los 255 caracteres.',
            'last_name.required' => 'El apellido es obligatorio.',
            'last_name.max' => 'El apellido no puede superar los 255 caracteres.',
            'sex.required' => 'El sexo es obligatorio.',
            'sex.in' => 'El sexo debe ser Masculino o Femenino.',
            'institution.required' => 'La institución es obligatoria.',
            'institution.max' => 'La institución no puede superar los 255 caracteres.',
            'birth_date.required' => 'La fecha de nacimiento es obligatoria.',
            'birth_date.date' => 'La fecha de nacimiento debe ser una fecha válida.',
            'birth_date.before' => 'La fecha de nacimiento debe ser anterior a hoy.',
        ]);

        try {
            $validatedData['created_by'] = Auth::id();
            $patient = Patient::create($validatedData);
            
            $enrichedPatient = $this->enrichPatientData($patient->load('creator'));

            return response()->json([
                'status' => 'success',
                'message' => 'Paciente creado exitosamente',
                'data' => $enrichedPatient
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error al crear el paciente',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Actualiza un paciente existente
     *
     * @param Request $request
     * @param int $id
     * @return JsonResponse
     */
    public function update(Request $request, int $id): JsonResponse
    {
        try {
            $patient = Patient::findOrFail($id);
            
            $validatedData = $request->validate([
                'code' => 'sometimes|required|string|size:8|unique:patients,code,' . $id,
                'name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'sex' => 'required|string|in:Masculino,Femenino',
                'institution' => 'required|string|max:255',
                'birth_date' => 'required|date|before:today',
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
                'birth_date.before' => 'La fecha de nacimiento debe ser anterior a hoy.',
            ]);

            $patient->update($validatedData);
            $enrichedPatient = $this->enrichPatientData($patient->load('creator'));

            return response()->json([
                'status' => 'success',
                'message' => 'Paciente actualizado exitosamente',
                'data' => $enrichedPatient
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Paciente no encontrado'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error al actualizar el paciente',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtiene pacientes creados por un evaluador específico (mantenido para compatibilidad)
     *
     * @param int $creatorId
     * @return JsonResponse
     */
    public function getPatientsByCreator(int $creatorId): JsonResponse
    {
        try {
            $patients = Patient::with(['creator:id,name,last_name,username'])
                ->where('created_by', $creatorId)
                ->orderBy('created_at', 'desc')
                ->get()
                ->map([$this, 'enrichPatientData']);

            return response()->json([
                'status' => 'success',
                'data' => $patients,
                'count' => $patients->count()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error al obtener pacientes del evaluador',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtiene los tests de un paciente específico
     *
     * @param int $patientId
     * @return JsonResponse
     */
    public function getApplicableTests($patientId)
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
            $testType[] = 'ASQ';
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

    /**
     * Obtiene el estado de los tests de un paciente
     *
     * @param int $patientId
     * @return JsonResponse
     */
    public function getTestStatusByPatient(int $patientId): JsonResponse
    {
        try {
            $patient = Patient::findOrFail($patientId);
            
            $testTypes = TestType::all();
            $completedTests = Test::where('patient_id', $patientId)
                ->pluck('test_type_id')
                ->toArray();

            $testStatus = $testTypes->map(function ($testType) use ($completedTests) {
                return [
                    'id' => $testType->id,
                    'name' => $testType->name,
                    'description' => $testType->description,
                    'min_age' => $testType->min_age,
                    'max_age' => $testType->max_age,
                    'completed' => in_array($testType->id, $completedTests),
                ];
            });

            return response()->json([
                'status' => 'success',
                'patient' => [
                    'id' => $patient->id,
                    'name' => $patient->name,
                    'last_name' => $patient->last_name,
                    'code' => $patient->code,
                ],
                'test_status' => $testStatus,
                'completed_count' => count($completedTests),
                'total_available' => $testTypes->count()
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Paciente no encontrado'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error al obtener el estado de tests del paciente',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtiene el resultado específico de un test de un paciente
     *
     * @param int $patientId
     * @param int $testId
     * @return JsonResponse
     */
    public function getResultado($patientId, $testId)
    {
        // Buscar el test con ese ID y paciente, incluyendo las respuestas
        $test = Test::with('respuesta')
                    ->where('test_type_id', $testId)
                    ->where('patient_id', $patientId)
                    ->first();

        if (!$test) {
            return response()->json(['message' => 'Resultado no encontrado'], 404);
        }

        // Retornamos todos los puntajes, la interpretación y las respuestas JSON
        $response = [];

        if ($test->puntaje1 !== null) $response['puntaje1'] = $test->puntaje1;
        if ($test->puntaje2 !== null) $response['puntaje2'] = $test->puntaje2;
        if ($test->puntaje3 !== null) $response['puntaje3'] = $test->puntaje3;
        if ($test->puntaje4 !== null) $response['puntaje4'] = $test->puntaje4;
        if ($test->puntaje5 !== null) $response['puntaje5'] = $test->puntaje5;
        if ($test->resultado !== null) $response['resultado'] = $test->resultado;
        if ($test->respuesta && $test->respuesta->respuestas_json !== null) {
            $response['respuestas_json'] = $test->respuesta->respuestas_json;
        }

        return response()->json($response);
    }

    /**
     * Enriquece los datos del paciente con información adicional
     *
     * @param Patient $patient
     * @return array
     */
    public function enrichPatientData(Patient $patient): array
    {
        $age = $this->calculateAge($patient->birth_date);
        $applicableTests = $this->getTestsByAge($patient->birth_date);
        
        return [
            'id' => $patient->id,
            'code' => $patient->code,
            'name' => $patient->name,
            'last_name' => $patient->last_name,
            'full_name' => $patient->name . ' ' . $patient->last_name,
            'sex' => $patient->sex,
            'birth_date' => $patient->birth_date,
            'institution' => $patient->institution,
            'age' => $age,
            'applicable_tests' => $applicableTests,
            'created_by' => $patient->created_by,
            'creator' => $patient->creator ?? null,
            'created_at' => $patient->created_at,
            'updated_at' => $patient->updated_at,
        ];
    }

    /**
     * Obtiene los tests aplicables según la edad del paciente (método privado)
     *
     * @param string $birthDate
     * @return array
     */
    private function getTestsByAge(string $birthDate): array
    {
        $birthDate = Carbon::parse($birthDate);
        $now = Carbon::now('America/Guayaquil');
        
        // Calcular edad correctamente
        $ageYears = $birthDate->diffInYears($now);
        $ageMonths = $birthDate->diffInMonths($now);

        // Inicializamos arreglo de test
        $testType = ['Vineland 3'];

        // Condiciones acumulativas
        if ($ageMonths <= 66) {
            $testType[] = 'ASQ';
        }
        if ($ageYears >= 3) {
            $testType[] = 'AUDIOLOGÍA';
            $testType[] = 'OPTIMETRÍA';
        }
        if ($ageYears >= 4) {
            $testType[] = 'SCQ';
        }
        if ($ageYears >= 6) {
            $testType[] = 'TONI';
            $testType[] = 'CBCL';
        }
        if ($ageYears >= 13) {
            $testType[] = 'SCL-90-R';
        }
        if ($ageYears >= 17) {
            $testType[] = 'DAST';
        }
        if ($ageYears >= 18) {
            $testType[] = 'AUDIT';
            $testType[] = 'PID';
            $testType[] = 'COHEN';
            $testType[] = 'FAB';
            $testType[] = 'MOCA';
        }

        return $testType;
    }

    

    /**
     * Calcula la edad del paciente
     *
     * @param string $birthDate
     * @return array
     */
    private function calculateAge(string $birthDate): array
    {
        $birth = Carbon::parse($birthDate);
        $now = Carbon::now();
        
        return [
            'years' => $birth->diffInYears($now),
            'months' => $birth->diffInMonths($now),
            'days' => $birth->diffInDays($now),
            'formatted' => $birth->diffInYears($now) . ' años, ' . 
                         ($birth->diffInMonths($now) % 12) . ' meses'
        ];
    }

    /**
     * Obtiene los filtros disponibles para la búsqueda
     *
     * @return array
     */
    private function getAvailableFilters(): array
    {
        $institutions = Patient::distinct('institution')
            ->pluck('institution')
            ->filter()
            ->sort()
            ->values();

        $creators = User::select('id', 'name', 'last_name', 'username')
            ->whereIn('id', Patient::distinct('created_by')->pluck('created_by'))
            ->get()
            ->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name . ' ' . $user->last_name,
                    'username' => $user->username
                ];
            });

        return [
            'sex_options' => ['Masculino', 'Femenino'],
            'institutions' => $institutions,
            'creators' => $creators,
            'sort_fields' => [
                'name' => 'Nombre',
                'last_name' => 'Apellido',
                'code' => 'Código',
                'birth_date' => 'Fecha de nacimiento',
                'institution' => 'Institución',
                'created_at' => 'Fecha de creación'
            ]
        ];
    }

    //función para traer el registo de ciertos pacientes

    /**
     * Obtiene puntajes y resultados de tests de múltiples pacientes seleccionados
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getMultiplePatientsTestData(Request $request): JsonResponse
    {
        $request->validate([
            'patient_ids' => 'required|array|min:1',
            'patient_ids.*' => 'integer|exists:patients,id',
            'test_type_id' => 'nullable|integer|exists:test_types,id'
        ], [
            'patient_ids.required' => 'Debe proporcionar al menos un ID de paciente.',
            'patient_ids.array' => 'Los IDs de pacientes deben ser un array.',
            'patient_ids.*.integer' => 'Cada ID de paciente debe ser un número entero.',
            'patient_ids.*.exists' => 'Uno o más pacientes no existen.',
        ]);

        try {
            $patientIds = $request->get('patient_ids');
            $testTypeId = $request->get('test_type_id');

            // Obtener pacientes básicos
            $patients = Patient::select('id', 'code', 'name', 'last_name')
                ->whereIn('id', $patientIds)
                ->get();

            $patientsData = [];

            foreach ($patients as $patient) {
                // Obtener tests del paciente con puntajes y resultados
                $testsQuery = Test::with([
                    'testType:id,name,description',
                    'evaluator:id,name,last_name,username'
                ])->where('patient_id', $patient->id);

                // Filtrar por tipo de test si se especifica
                if ($testTypeId) {
                    $testsQuery->where('test_type_id', $testTypeId);
                }

                $tests = $testsQuery->orderBy('created_at', 'desc')->get();

                // Solo incluir pacientes que tengan tests
                if ($tests->count() > 0) {
                    $patientTestData = [
                        'patient_id' => $patient->id,
                        'patient_code' => $patient->code,
                        'patient_name' => $patient->name . ' ' . $patient->last_name,
                        'tests' => $tests->map(function ($test) {
                            // Filtrar puntajes no nulos
                            $puntajes = [];
                            if ($test->puntaje1 !== null) $puntajes['puntaje1'] = $test->puntaje1;
                            if ($test->puntaje2 !== null) $puntajes['puntaje2'] = $test->puntaje2;
                            if ($test->puntaje3 !== null) $puntajes['puntaje3'] = $test->puntaje3;
                            if ($test->puntaje4 !== null) $puntajes['puntaje4'] = $test->puntaje4;
                            if ($test->puntaje5 !== null) $puntajes['puntaje5'] = $test->puntaje5;
                            if ($test->puntaje6 !== null) $puntajes['puntaje6'] = $test->puntaje6;

                            return [
                                'test_id' => $test->id,
                                'test_type' => $test->testType->name ?? 'N/A',
                                'test_type_id' => $test->test_type_id,
                                'evaluator' => $test->evaluator ? 
                                    $test->evaluator->name . ' ' . $test->evaluator->last_name : 'N/A',
                                'puntajes' => $puntajes,
                                'resultado' => $test->resultado ? 
                                    (is_string($test->resultado) ? json_decode($test->resultado, true) ?? $test->resultado : $test->resultado) : null,
                                'fecha_evaluacion' => $test->completed_at ?? $test->created_at,
                            ];
                        })->toArray(),
                        'total_tests' => $tests->count(),
                    ];

                    $patientsData[] = $patientTestData;
                }
            }

            return response()->json([
                'status' => 'success',
                'data' => $patientsData,
                'summary' => [
                    'patients_with_tests' => count($patientsData),
                    'requested_patients' => count($patientIds),
                    'total_tests' => collect($patientsData)->sum('total_tests'),
                    'filtered_by_test_type' => $testTypeId ? true : false,
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error al obtener puntajes y resultados de los pacientes',
                'error' => $e->getMessage()
            ], 500);
        }
    }

}
