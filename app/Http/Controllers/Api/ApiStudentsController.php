<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Students;
use Illuminate\Http\Request;

class ApiStudentsController extends Controller {
    
    // Devuelve lista de animes en grupos de 15 para pagina principal
    public function index() {
        $students = Students::select(
            'students.id as MATRICULA',
            'students.name as NOMBRE',
            'degrees.name as LICENCIATURA',
            'students.accuracy as PROMEDIO'
        )
        ->join('degrees', 'students.degree', '=', 'degrees.id')
        ->where('degrees.id', '=', 2)
        ->get();

        if ($students->isEmpty()) {
            return response()->json(["message" => "No se encontraron resultados"]);
        }
        
        return response()->json($students);
    }
}