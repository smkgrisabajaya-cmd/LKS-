<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/Regis-API', [AuthController::class, 'regisApi']);
Route::post('/Login-API', [AuthController::class, 'loginApi']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/User-API',[AuthController::class,'index']);
    Route::get('/siswa', [StudentController::class, 'index']);
    Route::get('/siswa/{id}', [StudentController::class, 'show']);
    Route::post('/siswa', [StudentController::class, 'store']);
    Route::put('/siswa/{id}', [StudentController::class, 'update']);
    Route::delete('/siswa/{id}', [StudentController::class, 'destroy']);
});
