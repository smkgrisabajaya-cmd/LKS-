<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AuthWebController;
use App\Http\Controllers\DashboardAdmin;
use App\Http\Controllers\DashboardUser;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.register');
});
// Auth
Route::get('/registerIndex', [AuthWebController::class, 'index1']);
Route::get('/loginIndex', [AuthWebController::class, 'index2']);
// Form 
Route::get('/form-create', [DashboardAdmin::class, 'formIndex']);
Route::get('/form-update/{id}', [DashboardAdmin::class, 'formUpdate']);
// History UI
Route::get('/history', [DashboardAdmin::class, 'history']);
Route::get('/historyUser', [DashboardUser::class, 'history']);