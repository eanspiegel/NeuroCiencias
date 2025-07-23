<?php

namespace App\Services;

use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class PatientService
{
    private const DEFAULT_PER_PAGE = 10;
    private const MAX_PER_PAGE = 100;

    /**
     * Obtiene una lista paginada de pacientes con filtros de búsqueda
     *
     * @param Request $request
     * @return LengthAwarePaginator
     */
    public function getPaginatedPatients(Request $request): LengthAwarePaginator
    {
        $query = $this->buildSearchQuery($request);
        $perPage = $this->getValidatedPerPage($request);
        
        return $query->paginate($perPage)->appends($request->query());
    }

    /**
     * Construye la consulta con filtros de búsqueda
     *
     * @param Request $request
     * @return Builder
     */
    private function buildSearchQuery(Request $request): Builder
    {
        $query = Patient::with(['creator:id,name,last_name,username']);

        // Búsqueda por término general
        if ($search = $request->get('search')) {
            $query->where(function (Builder $q) use ($search) {
                $q->where('name', 'ILIKE', "%{$search}%")
                  ->orWhere('last_name', 'ILIKE', "%{$search}%")
                  ->orWhere('code', 'ILIKE', "%{$search}%")
                  ->orWhere('institution', 'ILIKE', "%{$search}%");
            });
        }

        // Filtros específicos
        $this->applySpecificFilters($query, $request);

        // Ordenamiento
        $this->applySorting($query, $request);

        return $query;
    }

    /**
     * Aplica filtros específicos a la consulta
     *
     * @param Builder $query
     * @param Request $request
     * @return void
     */
    private function applySpecificFilters(Builder $query, Request $request): void
    {
        // Filtro por sexo
        if ($sex = $request->get('sex')) {
            $query->where('sex', $sex);
        }

        // Filtro por institución
        if ($institution = $request->get('institution')) {
            $query->where('institution', 'ILIKE', "%{$institution}%");
        }

        // Filtro por rango de edad
        if ($minAge = $request->get('min_age')) {
            $maxDate = now()->subYears($minAge)->format('Y-m-d');
            $query->where('birth_date', '<=', $maxDate);
        }

        if ($maxAge = $request->get('max_age')) {
            $minDate = now()->subYears($maxAge + 1)->format('Y-m-d');
            $query->where('birth_date', '>', $minDate);
        }

        // Filtro por creador
        if ($createdBy = $request->get('created_by')) {
            $query->where('created_by', $createdBy);
        }

        // Filtro por rango de fechas de creación
        if ($startDate = $request->get('start_date')) {
            $query->whereDate('created_at', '>=', $startDate);
        }

        if ($endDate = $request->get('end_date')) {
            $query->whereDate('created_at', '<=', $endDate);
        }
    }

    /**
     * Aplica ordenamiento a la consulta
     *
     * @param Builder $query
     * @param Request $request
     * @return void
     */
    private function applySorting(Builder $query, Request $request): void
    {
        $sortBy = $request->get('sort_by', 'created_at');
        $sortDirection = $request->get('sort_direction', 'desc');

        // Campos permitidos para ordenamiento
        $allowedSortFields = [
            'name', 'last_name', 'code', 'sex', 
            'birth_date', 'institution', 'created_at'
        ];

        if (in_array($sortBy, $allowedSortFields)) {
            $query->orderBy($sortBy, $sortDirection === 'asc' ? 'asc' : 'desc');
        } else {
            $query->orderBy('created_at', 'desc');
        }
    }

    /**
     * Valida y obtiene el número de elementos por página
     *
     * @param Request $request
     * @return int
     */
    private function getValidatedPerPage(Request $request): int
    {
        $perPage = (int) $request->get('per_page', self::DEFAULT_PER_PAGE);
        
        return min(max($perPage, 1), self::MAX_PER_PAGE);
    }

    /**
     * Obtiene las estadísticas de pacientes
     *
     * @return array
     */
    public function getPatientStatistics(): array
    {
        $total = Patient::count();
        $byGender = Patient::selectRaw('sex, COUNT(*) as count')
            ->groupBy('sex')
            ->pluck('count', 'sex')
            ->toArray();

        $byAgeGroup = $this->getPatientsByAgeGroup();

        return [
            'total_patients' => $total,
            'by_gender' => $byGender,
            'by_age_group' => $byAgeGroup,
        ];
    }

    /**
     * Obtiene pacientes agrupados por rango de edad
     *
     * @return array
     */
    private function getPatientsByAgeGroup(): array
    {
        $patients = Patient::selectRaw('birth_date')->get();
        $ageGroups = [
            '0-12' => 0,
            '13-17' => 0,
            '18-35' => 0,
            '36-65' => 0,
            '65+' => 0,
        ];

        foreach ($patients as $patient) {
            $age = now()->diffInYears($patient->birth_date);
            
            if ($age <= 12) {
                $ageGroups['0-12']++;
            } elseif ($age <= 17) {
                $ageGroups['13-17']++;
            } elseif ($age <= 35) {
                $ageGroups['18-35']++;
            } elseif ($age <= 65) {
                $ageGroups['36-65']++;
            } else {
                $ageGroups['65+']++;
            }
        }

        return $ageGroups;
    }

    /**
     * Busca pacientes por término específico
     *
     * @param string $term
     * @param int $limit
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function searchPatients(string $term, int $limit = 10): \Illuminate\Database\Eloquent\Collection
    {
        return Patient::with(['creator:id,name,last_name,username'])
            ->where(function (Builder $query) use ($term) {
                $query->where('name', 'ILIKE', "%{$term}%")
                      ->orWhere('last_name', 'ILIKE', "%{$term}%")
                      ->orWhere('code', 'ILIKE', "%{$term}%");
            })
            ->limit($limit)
            ->get();
    }
}
