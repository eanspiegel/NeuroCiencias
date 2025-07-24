<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserRoleController;
use App\Http\Controllers\TestTypesController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\TestController;


use Illuminate\Support\Facades\Route;

// Rutas públicas (sin autenticación)
Route::post('auth/login', [AuthController::class, 'login']);

// Rutas protegidas con autenticación
Route::group(['prefix' => 'auth', 'middleware' => ['auth:api']], function () {
    Route::get('me', [AuthController::class, 'me']);
    Route::get('refresh', [AuthController::class, 'refresh']);
    Route::post('logout', [AuthController::class, 'logout']);
    
    // Rutas para administradores
    Route::group(['middleware' => ['role:admin']], function () {
        Route::get('/roles', [UserRoleController::class, 'index']);
        Route::get('/users', [AuthController::class, 'index']);
        Route::post('/register', [AuthController::class, 'register']); // Solo admin puede registrar evaluadores
        Route::get('/evaluadores', [AuthController::class, 'getEvaluadores']); // Solo admin puede ver evaluadores
        Route::put('/putusers/{id}', [AuthController::class, 'update']); // Solo admin puede actualizar usuarios
    });

    // Rutas para evaluadores y administradores
    Route::group(['middleware' => ['role:evaluador,admin']], function () {
        //Routes for patients - Nuevas rutas mejoradas
        Route::get('/patients', [PatientController::class, 'index']); // Lista paginada con filtros
        Route::get('/patients/search', [PatientController::class, 'search']); // Búsqueda rápida
        Route::get('/patients/statistics', [PatientController::class, 'statistics']); // Estadísticas
        Route::post('/patients/multiple-tests', [PatientController::class, 'getMultiplePatientsTestData']); // Datos de tests de múltiples pacientes por IDs
        Route::post('/patients', [PatientController::class, 'store']); // Crear paciente
        Route::get('/patients/{id}', [PatientController::class, 'show']); // Ver paciente específico
        Route::put('/patients/{id}', [PatientController::class, 'update']); // Actualizar paciente
        
        // Rutas legacy mantenidas para compatibilidad
        Route::get('/getpatients', [PatientController::class, 'index']); // Redirige al nuevo endpoint
        Route::post('/createpatients', [PatientController::class, 'store']); // Redirige al nuevo endpoint
        Route::get('/patientsby/{creatorId}', [PatientController::class, 'getPatientsByCreator']); // Pacientes por especialista
        Route::get('/testpatients/{patientId}', [PatientController::class, 'getApplicableTests']); // Tests de un paciente
        Route::get('/teststatus/{patientId}', [PatientController::class, 'getTestStatusByPatient']); // Estado de tests
        Route::get('/resultado/{patientId}/{testId}', [PatientController::class, 'getResultado']); // Resultado específico

        // Routes for tests
        Route::get('/tests', [TestController::class, 'index']);
        Route::post('/posttests', [TestController::class, 'puntuacion']); // agregar puntuacion de un test
        Route::get('/getalltests', [TestController::class, 'getAllTests']); // get de todos los test
        Route::get('/tests/{id}', [TestController::class, 'getTestById']); // get de un test por id
        Route::put('/puttests/{id}', [TestController::class, 'updatePuntuacion']); // actualizar puntuacion de un test

        // Rutas de prueba para tests específicos
        Route::post('/prueba-toni', [TestController::class, 'pruebatoni']); // Prueba TONI
        Route::post('/prueba-asq', [TestController::class, 'pruebaASQ']); // Prueba ASQ

        // Routes for test types
        Route::get('/test-types', [TestTypesController::class, 'index']);
    });
}); 