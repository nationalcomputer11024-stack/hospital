<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\IPDController;
use App\Http\Controllers\LabController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\OPDController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth'])->group(function (): void {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware(['role:Admin,Receptionist,Doctor'])->group(function (): void {
        Route::resource('patients', PatientController::class);
        Route::resource('opd', OPDController::class);
        Route::resource('ipd', IPDController::class);
    });

    Route::middleware(['role:Admin,Pharmacist'])->group(function (): void {
        Route::resource('medicines', MedicineController::class);
    });

    Route::middleware(['role:Admin,Doctor,Receptionist'])->group(function (): void {
        Route::resource('labs', LabController::class);
        Route::resource('billing', BillingController::class)->only(['index', 'show', 'store']);
        Route::get('/departments/{department}/diseases', [DepartmentController::class, 'diseases'])->name('departments.diseases');
    });
});
