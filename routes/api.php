<?php

use App\Http\Controllers\ProcessController;
use App\Http\Controllers\ProfessorsController;
use App\Http\Controllers\StudentsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Carga estudiantes para la pagina principal
Route::get('/students/{career}/{average}/{likeName}/{page}/{typeOrder}/{order}', [StudentsController::class, 'index']);

// Carga procesos para la pagina principal
Route::get('/processes/{modality}/{status}/{typeDate}/{startDate}/{endDate}/{page}/{typeOrder}/{order}', [ProcessController::class, 'index']);

Route::get('/professors/{likeName}/{page}/{order}', [ProfessorsController::class, 'index']);

Route::get('/professors/{likeName}', [ProfessorsController::class, 'list']);