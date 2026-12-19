<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\ResumeItemController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);
Route::get('/perfiles', [ProfileController::class, 'index']);
Route::get('/perfiles/{profile}', [ProfileController::class, 'show']);

Route::middleware('auth:api')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::put('/perfil', [ProfileController::class, 'update']);

    foreach (['cursos', 'habilidades', 'experiencias', 'proyectos'] as $type) {
        Route::get("/$type", [ResumeItemController::class, 'index'])->defaults('type', $type);
        Route::post("/$type", [ResumeItemController::class, 'store'])->defaults('type', $type);
        Route::put("/$type/{id}", [ResumeItemController::class, 'update'])->defaults('type', $type);
        Route::delete("/$type/{id}", [ResumeItemController::class, 'destroy'])->defaults('type', $type);
    }
});
