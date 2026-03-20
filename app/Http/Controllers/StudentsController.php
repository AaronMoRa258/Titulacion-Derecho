<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudentRequest;
use App\Models\Ceneval;
use App\Models\Degrees;
use App\Models\MemSSPP;
use App\Models\Process;
use App\Models\Students;
use Inertia\Inertia;

class StudentsController extends Controller
{

    /**
     * Obtener la información de un estudiante específico utilizando su matrícula.
     * 
     * @param $id Matricula del estudiante
     * @return \Illuminate\Database\Eloquent\Model
     */
    protected function info($id)
    {
        return Students::select(
            'students.id as MATRICULA',
            'students.name as NOMBRE',
            'degrees.name as LICENCIATURA',
            'students.average as PROMEDIO',
            'students.tel as TEL',
            'students.email as EMAIL'
        )
            ->join('degrees', 'students.career', '=', 'degrees.id')
            ->where('students.id', $id)
            ->firstOrFail();
    }

    /**
     * Obtener los estudiantes con los filtros de carrera, promedio, ordenamiento y paginacion.
     * 
     * @param $average Promedio mínimo del estudiante
     * @param $career Carrera del estudiante: 'all', 'DERECHO', 'CRIMINOLOGIA', 'CONSULTORIA'
     * @param $likeName Cadena que debera tener el nombre del estudiante
     * @param $page Número de página
     * @param $typeOrder Tipo de orden para filtrar; 'name' o 'average'
     * @param $order Orden de resultados; 'asc' o 'desc'
     * @return \Illuminate\Http\JsonResponse
     */
    public function index($career, $average, $likeName, $page, $typeOrder, $order)
    {
        $career = ($career == 'all') ? [1, 2, 3] : [$career];
        $limit = 30;
        $offset = ($page - 1) * $limit;

        // Obtener los estudiantes con los filtros aplicados
        $students = Students::select(
            'students.id as MATRICULA',
            'students.name as NOMBRE',
            'degrees.name as LICENCIATURA',
            'students.average as PROMEDIO'
        )
            ->join('degrees', 'students.career', '=', 'degrees.id')
            ->whereIn('degrees.id', $career)
            ->where('students.average', '>=', $average)
            ->where('students.name', 'like', '%' . $likeName . '%')
            ->orderBy('students.' . $typeOrder, $order)
            ->offset($offset)
            ->limit($limit)
            ->get();

        // Verificar si se encontraron estudiantes
        if ($students->isEmpty()) {
            return response()->json(['error' => 'No se encontraron resultadoss'], 404);
        }

        return response()->json($students);
    }

    /**
     * Mostrar el formulario para actualizar la información de un estudiante.
     *
     * @param $id Matrícula del estudiante
     * @return \Inertia\Response
     */
    public function edit($id)
    {
        try {
            // Recuperar informacion del estudiante
            $student = $this->info($id);

            return Inertia::render('Students/Update', ['student' => $student]);
        } catch (\Exception $e) {
            return redirect()->route('students.index')->with('error', 'No se encontró el estudiante con la matrícula proporcionada: ' . $e->getMessage());
        }
    }

    /**
     * Obtener la información de un estudiante específico junto con sus procesos asociados utilizando su matrícula.
     * 
     * @param $id Matricula del estudiante
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        try {
            // Variables respaldo
            $procCeneval = $procMSSPP = false;
            $ceneval = $memsspp = [];

            // Obtener el estudiante con su matricula
            $student = $this->info($id);

            // Obtener los procesos del estudiante
            $processes = Process::select(
                'process.id_process as ID',
                'process.start_date as FECHA_INICIO',
                'modalities.name as MODALIDAD',
                'process.num_oficio_dae as NUM_OFICIO_DAE',
                'process.num_oficio_library as NUM_OFICIO_LIBRARY',
                'status_formats.name as ESTATUS',
                'process.end_date as FECHA_FIN',
            )
                ->join('modalities', 'process.modality', '=', 'modalities.id')
                ->join('status_formats', 'process.status', '=', 'status_formats.id')
                ->where('process.id_student', $id)
                ->get();

            // Verificar si alguna modalidad corresponde a alguna con informacion extra
            foreach ($processes as $process) {
                if ($process->MODALIDAD == 'CENEVAL') {
                    $procCeneval = true;
                } else if ($process->MODALIDAD == 'MEMORIAS DE SS Y PP') {
                    $procMSSPP = true;
                }
            }

            // Verificar si el estudiante tiene activo un proceso con modalidad ceneval
            if ($procCeneval) {
                // Recuperar informacion sobre modalidad ceneval
                $ceneval = Ceneval::select(
                    'ceneval.folio AS FOLIO',
                    'ceneval.application_date AS FECHA_APLICACION',
                    'ceneval.curp AS CURP',
                )
                    ->where('ceneval.id_student', $id)
                    ->firstOrFail();
            }

            // Verificar si el estudiante tiene activo un proceso con modalidad MemSSPP
            if ($procMSSPP) {
                // Recuperar informacion sobre modalidad memsspp
                $memsspp = MemSSPP::select(
                    'memsspp.position AS CARGO',
                    'professors.name AS PROFESOR',
                    'status_formats_assignment.name AS ESTATUS_OFICIO_ASIGNACION',
                    'memsspp.send_assignment_date AS FECHA_ENVIO_ASIGNACION',
                    'memsspp.vote_date AS FECHA_VOTO',
                )
                    ->join('status_formats_assignment', 'status_formats_assignment.id', '=', 'memsspp.of_assignment_status')
                    ->join('professors', 'professors.id', '=', 'memsspp.professor')
                    ->where('memsspp.id_student', $id)
                    ->get();
            }


            return Inertia::render('Students/Show', ['student' => $student, 'process' => $processes, 'ceneval' => $ceneval, 'memsspp' => $memsspp]);
        } catch (\Exception $e) {
            return redirect()->route('students.index')->with('error', 'No se encontró el estudiante con la matrícula proporcionada: ' . $e->getMessage());
        }
    }

    /**
     * Registrar un nuevo estudiante en la base de datos.
     *
     * @param StoreStudentRequest $request Datos de entrada para registrar el estudiante, incluyendo:
     * - id: Matrícula del estudiante
     * - name: Nombre del estudiante
     * - career: Carrera del estudiante ('DERECHO', 'CRIMINOLOGIA', 'CONSULTORIA')
     * - average: Promedio del estudiante (opcional)
     * - tel: Teléfono del estudiante (opcional)
     * - email: Correo electrónico del estudiante
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(StoreStudentRequest $request)
    {
        try {
            // Validar los datos de entrada
            $validatedData = $request->validated();

            // Obtener el id de la carrera a partir del nombre
            $career = Degrees::where('name', $validatedData['career'])->value('id');

            // Crear un nuevo estudiante con la informacion recibida
            $student = new Students();
            $student->id = str($validatedData['id']);
            $student->name = strtoupper($validatedData['name']);
            $student->career = $career;
            $student->average = $validatedData['average'] ?? 0.0;
            $student->tel = str($validatedData['tel']) ?? '';
            $student->email = $validatedData['email'];
            $student->save();

            return redirect()->route('students.show', ['id' => $student->id])->with('success', 'Estudiante registrado exitosamente.');
        } catch (\Exception $e) {
            return redirect()->route('students.index')->with('error', 'Error al registrar el estudiante: ' . $e->getMessage());
        }
    }

    /**
     * Actualizar la información de un estudiante existente en la base de datos.
     *
     * @param StoreStudentRequest $request Datos de entrada para actualizar el estudiante, incluyendo:
     * - id: Matrícula del estudiante
     * - name: Nombre del estudiante
     * - career: Carrera del estudiante ('DERECHO', 'CRIMINOLOGIA', 'CONSULTORIA')
     * - average: Promedio del estudiante (opcional)
     * - tel: Teléfono del estudiante (opcional)
     * - email: Correo electrónico del estudiante
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(StoreStudentRequest $request, $id)
    {
        try {
            // Validar los datos de entrada
            $validatedData = $request->validated();

            // Obtener el id de la carrera a partir del nombre
            $career = Degrees::where('name', $validatedData['career'])->value('id');

            // Buscar el estudiante por su matrícula
            $student = Students::where('students.id', $id)
                ->firstOrFail();

            // Actualizar la información del estudiante
            $student->id = str($validatedData['id']);
            $student->name = strtoupper($validatedData['name']);
            $student->career = $career;
            $student->average = $validatedData['average'] ?? 0.0;
            $student->tel = str($validatedData['tel']) ?? "";
            $student->email = $validatedData['email'];
            $student->save();

            return redirect()->route('students.show', ['id' => $student->id])->with('success', 'Información del estudiante actualizada exitosamente.');
        } catch (\Exception $e) {
            return redirect()->route('students.show', ['id' => $id])->with('error', 'Error al actualizar la información del estudiante: ' . $e->getMessage());
        }
    }
}
