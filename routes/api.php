<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserRoleController;
use App\Http\Controllers\TestTypesController;
use App\Http\Controllers\PatientController;

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'auth'], function () {
    Route::post('login', [AuthController::class, 'login']);
    Route::post('register', [AuthController::class, 'register']);
    Route::get('me', [AuthController::class, 'me']);
    Route::get('refresh', [AuthController::class, 'refresh']);
    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('/roles', [UserRoleController::class, 'index']);
    Route::get('/test-types', [TestTypesController::class, 'index']);

    //Routes for patients
    Route::get('/getpatients', [PatientController::class, 'index']);
    Route::post('/createpatients', [PatientController::class, 'store']);
    Route::get('/patients/{id}', [PatientController::class, 'show']);
    Route::put('/patients/{id}', [PatientController::class, 'update']);
}); 