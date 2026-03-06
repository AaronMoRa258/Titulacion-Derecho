<?php

use App\Http\Controllers\Api\ApiStudentsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Carga estudiantes para la pagina principal
Route::get("/students/{degree}/{accuracy}/{typeOrder}/{order}/{page}", [ApiStudentsController::class, "index"]);
