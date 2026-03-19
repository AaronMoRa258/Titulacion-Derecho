<?php

namespace App\Http\Controllers;

use App\Models\Professors;

class ProfessorsController extends Controller
{

    /**
     * Obtiene los profesores con los filtros de modalidad, estatus, fechas, ordenamiento y paginacion.
     *
     * @param $likeName Cadena para buscar nombre de profesores 
     * @return \Illuminate\Http\JsonResponse
     */
    public function index($likeName)
    {
        // Obtener los nombres de profesores que contengan la cadena recibida
        $process = Professors::select(
            'professors.name AS NOMBRE'
        )
            ->where('professors.name', 'like','%' . $likeName . '%')
            ->get();

        // Verificar si se encontraron profesores
        if ($process->isEmpty()) {
            return response()->json(['error' => 'No se encontraron resultados'], 404);
        }

        return response()->json($process);
    }
}
