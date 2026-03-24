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

// Ruta para mostrar el formulario de registro de profesores
Route::get('/Registrar/Profesor', function () { return Inertia::render('Professors/Create'); })->name('professors.create');

// Ruta para mostrar el formulario de registro de procesos
Route::get('/Registrar/Proceso/{id}', function ($id) { return Inertia::render('Processes/Create', ['idStudent' => $id]); })->name('processes.create');



//------ RUTAS PARA LOS CONTROLADORES
// Recuperar estudiante para actualización
Route::get('/Informacion/Estudiante/{id}', [StudentsController::class, 'edit'])->name('students.edit');

// Recuperar proceso para actualización
Route::get('/Informacion/Proceso/{id}', [ProcessController::class, 'edit'])->name('processes.edit');

// Recuperar profesor para actualización
Route::get('/Informacion/Profesor/{id}', [ProfessorsController::class, 'edit'])->name('professors.edit');


// Obtener informacion de estudiante con su matricula
Route::get('/Estudiante/{id}', [StudentsController::class, 'show'])->name('students.show');

// Obtener informacion de profesor con su id
Route::get('/Profesor/{id}', [ProfessorsController::class, 'show'])->name('professors.show');


// Registrar nuevo estudiante
Route::post('/Estudiante', [StudentsController::class, 'store'])->name('students.store');

// Registrar nuevo proceso
Route::post('/Proceso', [ProcessController::class, 'store'])->name('processes.store');

// Registrar nuevo proceso
Route::post('/Profesor', [ProfessorsController::class, 'store'])->name('professors.store');


// Actualizar informacion de estudiante
Route::put('/Actualizar/Estudiante/{id}', [StudentsController::class, 'update'])->name('students.update');

// Actualizar informacion de proceso
Route::put('/Actualizar/Proceso/{id}', [ProcessController::class, 'update'])->name('processes.update');

// Actualizar informacion de profesor
Route::put('/Actualizar/Profesor/{id}', [ProfessorsController::class, 'update'])->name('professors.update');



Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
