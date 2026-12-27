<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PatientsController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminPatientsController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('admin/patients/create',[PatientsController::class,'create'])->name('admin.patients.create');
Route::post('admin/patients/store',[PatientsController::class,'store'])->name('admin.patients.store');
Route::get('admin/patients',[PatientsController::class,'index'])->name('admin.patients.index');
Route::delete('admin/patients/{patients}',[PatientsController::class,'destroy'])->name('admin.patients.destroy');
Route::get('admin/patients/{patients}/edit',[PatientsController::class,'edit'])->name('admin.patients.edit');
Route::put('admin/patients/{patients}',[PatientsController::class,'update'])->name('admin.patients.update');


Route::prefix('admin')->name('admin.')->group(function () {

    // صفحه ورود
    Route::get('/login', [AdminAuthController::class, 'showLogin'])
        ->name('login');

    // ارسال فرم ورود
    Route::post('/login', [AdminAuthController::class, 'login'])
        ->name('login.submit');

    // داشبورد
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->middleware(['auth'])->name('dashboard');

    // خروج
    Route::post('/logout', [AdminAuthController::class, 'logout'])
        ->middleware(['auth'])->name('logout');

});
Route::get('/patients', [AdminPatientsController::class, 'index'])
    ->middleware('auth')
    ->name('patients.index');