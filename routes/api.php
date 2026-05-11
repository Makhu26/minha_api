<?php
// routes/api.php
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TaskController;
use Illuminate\Support\Facades\Route;


//  Rotas públicas (sem autenticação) 
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
//  Rotas protegidas (requer Bearer Token do Sanctum) 
/*Route::middleware('auth:sanctum')->group(function (){
// Auth:
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
// Tasks (GET, POST, GET/{id}, PATCH/{id}, DELETE/{id}):
    Route::apiResource('tasks', TaskController::class)->except(['update']);
    Route::patch('/tasks/{task}', [TaskController::class, 'update']);~
});*/


//  Rotas protegidas (requer Bearer Token do Sanctum) 
Route::middleware('auth:sanctum')->group(function () {
    // Auth:
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // Tasks (GET, POST, GET/{id}, PATCH/{id}, DELETE/{id}):
    Route::apiResource('tasks', TaskController::class)->except(['update']);
    Route::patch('/tasks/{task}', [TaskController::class, 'update']);
}); // Aqui é onde fecha o parêntese do group!

