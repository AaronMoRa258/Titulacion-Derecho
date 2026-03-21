<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProcessController;
use App\Http\Controllers\ProfessorsController;
use App\Http\Controllers\StudentsController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

//------ RUTAS PARA LAS VISTAS
// Ruta para mostrar la lista de estudiantes
Route::get('/', function () { return Inertia::render('Students/Index'); })->name('students.index');

// Ruta para mostrar la lista de procesos
Route::get('/Procesos', function () { return Inertia::render('Processes/Index'); })->name('processes.index');

// Ruta para mostrar la lista de profesores
Route::get('/Profesores', function () { return Inertia::render('Professors/Index'); })->name('professors.index');

// Ruta para mostrar el formulario de registro de estudiantes
Route::get('/Registrar/Estudiante', function () { return Inertia::render('Students/Create'); })->name('students.create');

// Ruta para mostrar el formulario de registro de procesos
Route::get('/Registrar/Proceso/{id}', function ($id) { return Inertia::render('Processes/Create', ['idStudent' => $id]); })->name('processes.create');



//------ RUTAS PARA LOS CONTROLADORES
// Registrar nuevo estudiante
Route::post('/Estudiante', [StudentsController::class, 'store'])->name('students.store');

// Recuperar estudiante para actualización
Route::get('/Informacion/Estudiante/{id}', [StudentsController::class, 'edit'])->name('students.edit');

Route::get('/Informacion/Proceso/{id}', [ProcessController::class, 'edit'])->name('processes.edit');

// Actualizar informacion de estudiante
Route::put('/Actualizar/Estudiante/{id}', [StudentsController::class, 'update'])->name('students.update');

Route::put('/Actualizar/Proceso/{id}', [ProcessController::class, 'update'])->name('processes.update');

// Obtener informacion de estudiante con su matricula
Route::get('/Estudiante/{id}', [StudentsController::class, 'show'])->name('students.show');

// Obtener informacion de estudiante con su matricula
Route::get('/Profesor/{id}', [ProfessorsController::class, 'show'])->name('professors.show');

// Registrar nuevo proceso
Route::post('/Proceso', [ProcessController::class, 'store'])->name('processes.store');



Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
