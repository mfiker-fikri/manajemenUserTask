<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// 
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\LogController;
// 

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Login
Route::post('/login', [AuthController::class, 'login']);

// Role
Route::middleware(['auth:sanctum', 'checkUserStatus', 'logRequest'])->group(function () {
    Route::get('/users', [UserController::class, 'index']);
    Route::post('/users', [UserController::class, 'store']);

    Route::get('/tasks', [TaskController::class, 'index']);
    
    Route::post('/tasks', [TaskController::class, 'store']);
    
    Route::put('/tasks/{id}', [TaskController::class, 'update']);
    
    Route::get('/tasks/export/csv', [TaskController::class, 'exportCsv']);

    Route::delete('/tasks/{id}', [TaskController::class, 'destroy']);

    Route::get('/logs', [LogController::class, 'index']);
});

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });
