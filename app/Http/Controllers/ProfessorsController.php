<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProfessorRequest;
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
     * Mostrar el formulario para actualizar la información de un profesor.
     *
     * @param $id Identificador del profesor
     * @return \Inertia\Response
     */
    public function edit($id)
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

            return Inertia::render('Professors/Update', ['professor' => $professor]);
        } catch (\Exception $e) {
            return redirect()->route('professors.index')->with('error', 'No se encontró el profesor con el id proporcionado: ' . $e->getMessage());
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
     * Registrar un nuevo profesor en la base de datos.
     *
     * @param StoreProfessorRequest $request Datos de entrada para registrar el profesor, incluyendo:
     * - name: Nombre del profesor
     * - email: Correo electrónico del profesor
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(StoreProfessorRequest $request)
    {
        try {
            // Validar los datos de entrada
            $validatedData = $request->validated();

            // Crear un nuevo estudiante con la informacion recibida
            $professor = new Professors();
            $professor->name = strtoupper($validatedData['name']);
            $professor->email = $validatedData['email'];
            $professor->save();

            // Obtener el id del profesor con su nombre
            $professorId = Professors::select(
                'professors.id AS ID',
            )
                ->where('professors.name', '=', $professor->name)
                ->firstOrFail();

            return redirect()->route('professors.show', ['id' => $professorId->ID])->with('success', 'Profesor registrado exitosamente.');
        } catch (\Exception $e) {
            return redirect()->route('professors.index')->with('error', 'Error al registrar el profesor: ' . $e->getMessage());
        }
    }

    /**
     * Actualizar la información de un profesor existente en la base de datos.
     *
     * @param StoreProfessorRequest $request Datos de entrada para actualizar el profesor, incluyendo:
     * - id: Id del profesor
     * - name: Nombre del profesor
     * - email: Correo electrónico del profesor
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(StoreProfessorRequest $request, $id)
    {
        try {
            // Validar los datos de entrada
            $validatedData = $request->validated();

            // Buscar el estudiante por su matrícula
            $professor = Professors::where('professors.id', $id)
                ->firstOrFail();

            // Actualizar la información del profesor
            $professor->name = strtoupper($validatedData['name']);
            $professor->email = $validatedData['email'];
            $professor->save();

            return redirect()->route('professors.show', ['id' => $id])->with('success', 'Información del profesor actualizada exitosamente.');
        } catch (\Exception $e) {
            return redirect()->route('professors.show', ['id' => $id])->with('error', 'Error al actualizar la información del profesor: ' . $e->getMessage());
        }
    }
}
