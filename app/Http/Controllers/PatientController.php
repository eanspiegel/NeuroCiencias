<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Test;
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
            
            $testTypes = \App\Models\TestType::all();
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
    public function getResultado(int $patientId, int $testId): JsonResponse
    {
        try {
            $test = Test::with([
                'patient:id,name,last_name,code,birth_date,sex',
                'testType:id,name,description',
                'evaluator:id,name,last_name,username'
            ])
            ->where('patient_id', $patientId)
            ->where('id', $testId)
            ->firstOrFail();

            $patientAge = $this->calculateAge($test->patient->birth_date);

            return response()->json([
                'status' => 'success',
                'data' => [
                    'test' => [
                        'id' => $test->id,
                        'score' => $test->score,
                        'result' => json_decode($test->result, true) ?? $test->result,
                        'observations' => $test->observations,
                        'created_at' => $test->created_at,
                        'updated_at' => $test->updated_at,
                    ],
                    'patient' => array_merge($test->patient->toArray(), [
                        'age' => $patientAge
                    ]),
                    'test_type' => $test->testType,
                    'evaluator' => $test->evaluator,
                ]
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Test no encontrado para este paciente'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error al obtener el resultado del test',
                'error' => $e->getMessage()
            ], 500);
        }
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

        $creators = \App\Models\User::select('id', 'name', 'last_name', 'username')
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
}
