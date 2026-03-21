<?php

namespace App\Http\Controllers;

use App\Models\MemSSPP;
use App\Models\Professors;
use Inertia\Inertia;

class ProfessorsController extends Controller
{

    /**
     * Obtener los profesores con que contengan cierta cadena.
     *
     * @param $likeName Cadena para buscar nombre de profesores 
     * @return \Illuminate\Http\JsonResponse
     */
    public function index($likeName, $page, $order)
    {
        $limit = 30;
        $offset = ($page - 1) * $limit;

        // Obtener los nombres de profesores que contengan la cadena recibida
        $process = Professors::select(
            'professors.id AS ID',
            'professors.name AS NOMBRE',
            'professors.email AS EMAIL'
        )
            ->where('professors.name', 'like', '%' . $likeName . '%')
            ->orderBy('professors.name', $order)
            ->offset($offset)
            ->limit($limit)
            ->get();

        // Verificar si se encontraron profesores
        if ($process->isEmpty()) {
            return response()->json(['error' => 'No se encontraron resultados'], 404);
        }

        return response()->json($process);
    }

    /**
     * Obtener la informacion de un profesor especifico junto con sus procesos activos utilizando su id.
     * 
     * @param $id Identificador del profesor
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        try {
            // Obtener el profesor con su id
            $professor = Professors::select(
                'professors.id AS ID',
                'professors.name AS NOMBRE',
                'professors.email AS EMAIL'
            )
                ->where('professors.id', '=', $id)
                ->firstOrFail();

            $memsspp = MemSSPP::select(
                'memsspp.id_student AS MATRICULA',
                'students.name AS ESTUDIANTE',
                'memsspp.position AS CARGO',
                'memsspp.send_assignment_date AS FECHA_ENVIO_ASIGNACION',
                'memsspp.vote_date AS FECHA_VOTO',
            )
                ->join('students', 'students.id', '=', 'memsspp.id_student')
                ->where('memsspp.professor', $id)
                ->get();

            return Inertia::render('Professors/Show', ['professor' => $professor, 'memsspp' => $memsspp]);
        } catch (\Exception $e) {
            return redirect()->route('professors.index')->with('error', 'No se encontró el profesor con el id proporcionada: ' . $e->getMessage());
        }
    }

    /**
     * Obtener los profesores con que contengan cierta cadena.
     *
     * @param $likeName Cadena para buscar nombre de profesores 
     * @return \Illuminate\Http\JsonResponse
     */
    public function list($likeName)
    {
        // Obtener los nombres de profesores que contengan la cadena recibida
        $process = Professors::select(
            'professors.name AS NOMBRE'
        )
            ->where('professors.name', 'like', '%' . $likeName . '%')
            ->get();

        // Verificar si se encontraron profesores
        if ($process->isEmpty()) {
            return response()->json(['error' => 'No se encontraron resultados'], 404);
        }

        return response()->json($process);
    }
}
