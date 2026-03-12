<?php

use App\Http\Controllers\ProcessController;
use App\Http\Controllers\StudentsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Carga estudiantes para la pagina principal
Route::get("/students/{degree}/{average}/{page}/{typeOrder}/{order}", [StudentsController::class, "index"]);

// Carga estudiantes para la pagina principal
Route::get("/processes/{modality}/{status}/{typeDate}/{startDate}/{endDate}/{page}/{typeOrder}/{order}", [ProcessController::class, "index"]);