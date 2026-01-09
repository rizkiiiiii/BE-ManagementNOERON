<?php
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ClientController;
use App\Http\Controllers\Api\FinancialRecordController;
use App\Http\Controllers\Api\PerformanceRecordController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

// Route Public (Bisa diakses siapa saja)
Route::post('/login', [AuthController::class, 'login']);

// Route Protected (Harus punya Token)
Route::middleware('auth:sanctum')->group(function () {

    // Test user yang sedang login
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Logout
    Route::post('/logout', [AuthController::class, 'logout']);

                                                             // === USER MANAGEMENT ===
    Route::get('/users', [UserController::class, 'index']);  // List User
    Route::post('/users', [UserController::class, 'store']); // Tambah User
    Route::delete('/users/{id}', [UserController::class, 'destroy']);

    // === TAMBAHAN STEP 4: KEUANGAN ===
    Route::get('/finance', [FinancialRecordController::class, 'index']);
    Route::post('/finance', [FinancialRecordController::class, 'store']);
    // === TAMBAHAN STEP 5: KINERJA ===
    Route::get('/performance', [PerformanceRecordController::class, 'index']);
    Route::post('/performance', [PerformanceRecordController::class, 'store']);
    Route::put('/performance/{id}', [PerformanceRecordController::class, 'update']);
    // === TAMBAHAN STEP 6: CLIENTS ===
    Route::get('/clients', [ClientController::class, 'index']);
    Route::post('/clients', [ClientController::class, 'store']);
    Route::delete('/clients/{id}', [ClientController::class, 'destroy']);

});
