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
        //Routes for patients
        Route::get('/getpatients', [PatientController::class, 'index']);
        Route::post('/createpatients', [PatientController::class, 'store']); // crear 
        Route::get('/patients/{id}', [PatientController::class, 'show']); // ver un paciente
        Route::put('/patients/{id}', [PatientController::class, 'update']); //actualizar
        Route::get('/patientsby/{creatorId}', [PatientController::class, 'getPatientsByCreator']); //get de los pacieentes de un especialista
        Route::get('/testpatients/{patientId}', [PatientController::class, 'testspatients']);  // Para ver los tipos de test que tiene un paciente
        Route::get('/teststatus/{patientId}', [PatientController::class, 'getTestStatusByPatient']);  // Para ver el estado de los test de un paciente
        Route::get('/resultado/{patientId}/{testId}', [PatientController::class, 'getResultado']);  // Para ver el resultado de un test de un paciente

        // Routes for tests
        Route::get('/tests', [TestController::class, 'index']);
        Route::post('/posttests', [TestController::class, 'puntuacion']); // agregar puntuacion de un test
        Route::get('/getalltests', [TestController::class, 'getAllTests']); // get de todos los test
        Route::get('/tests/{id}', [TestController::class, 'getTestById']); // get de un test por id
        Route::put('/puttests/{id}', [TestController::class, 'updatePuntuacion']); // actualizar puntuacion de un test

        // Routes for test types
        Route::get('/test-types', [TestTypesController::class, 'index']);
    });
}); 