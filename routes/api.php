<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::middleware('throttle:6,1')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
});
Route::middleware('auth:sanctum')->group(function () {
    Route::get('tasks', [TaskController::class, 'index']);
    Route::post('tasks', [TaskController::class, 'store']);
    Route::get('tasks/{task}', [TaskController::class, 'show'])->whereNumber('task');
    Route::patch('tasks/{task}', [TaskController::class, 'update'])->whereNumber('task');
    Route::delete('tasks/{task}', [TaskController::class, 'destroy'])->whereNumber('task');
    Route::post('logout', [AuthController::class, 'logout']);
});
