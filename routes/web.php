<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProcessController;
use App\Http\Controllers\StudentsController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () { return Inertia::render('Index'); })->name('index');

//------ RUTAS PARA LAS VISTAS
// Ruta para mostrar la lista de procesos
Route::get('/Procesos', function () { return Inertia::render('Processes'); })->name('processes');

// Ruta para mostrar el formulario de registro de estudiantes
Route::get('/Registrar/Estudiante', function () { return Inertia::render('RegisterStudent'); })->name('register.student');

// Ruta para mostrar el formulario de registro de procesos
Route::get('/Registrar/Proceso/{id}', function ($id) { return Inertia::render('RegisterProcess', ['studentId' => $id]); })->name('register.process');



//------ RUTAS PARA LOS CONTROLADORES
// Registrar nuevo estudiante
Route::post('/Estudiante', [StudentsController::class, 'store'])->name('students.store');

// Obtener informacion de estudiante con su matricula
Route::get('/Estudiante/{id}', [StudentsController::class, 'show'])->name('students.show');

// Registrar nuevo proceso
Route::post('/Proceso', [ProcessController::class, 'store'])->name('process.store');



Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
