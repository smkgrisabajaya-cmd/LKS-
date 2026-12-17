<?php

use App\Http\Controllers\AuthWebController;
use App\Http\Controllers\DashboardAdmin;
use App\Http\Controllers\DashboardUser;
use App\Http\Controllers\LoanController;
use Illuminate\Http\Request;
use App\Http\Middleware\admin;
use App\Http\Middleware\user;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/register', [AuthWebController::class, 'register']);
Route::post('/login', [AuthWebController::class, 'login']);

Route::middleware(['auth:sanctum', admin::class])->group(function () {
    Route::get('/indexAdmin',[DashboardAdmin::class,'index']);
    Route::post('/store', [DashboardAdmin::class, 'store']);
    Route::put('/update/{id}', [DashboardAdmin::class, 'update']);
    Route::delete('/delete/{id}', [DashboardAdmin::class, 'destroy']);
    Route::get('/history', [DashboardAdmin::class, 'history']);
});


Route::middleware(['auth:sanctum', user::class])->group(function () {
    Route::get('/indexUser',[DashboardUser::class,'index']);
    Route::post('/loanBook', [LoanController::class, 'loan']);
    Route::get('/historyUser', [DashboardUser::class, 'history']);
});

