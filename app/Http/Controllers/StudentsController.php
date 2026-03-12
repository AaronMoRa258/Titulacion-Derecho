<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudentRequest;
use App\Models\Degrees;
use App\Models\Process;
use App\Models\Students;
use Inertia\Inertia;

class StudentsController extends Controller
{

    /**
     * Obtiene los estudiantes con los filtros de carrera, promedio, ordenamiento y paginacion.
     * 
     * @param $degree Carrera del estudiante: 'all', 'DERECHO', 'CRIMINOLOGIA', 'CONSULTORIA'
     * @param $average Promedio mínimo del estudiante
     * @param $page Número de página
     * @param $typeOrder Tipo de orden para filtrar; 'name' o 'average'
     * @param $order Orden de resultados; 'asc' o 'desc'
     * @return \Illuminate\Http\JsonResponse
     */
    public function index($degree, $average, $page, $typeOrder, $order)
    {
        $degree = ($degree == 'all') ? [1, 2, 3] : [$degree];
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
            ->whereIn('degrees.id', $degree)
            ->where('students.average', '>=', $average)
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
     * Obtiene la información de un estudiante específico junto con sus procesos asociados utilizando su matrícula.
     * 
     * @param $id Matricula del estudiante
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        try {
            // Obtener el estudiante con su matricula
            $student = Students::select(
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

            // Obtener los procesos del estudiante
            $process = Process::select(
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

            return Inertia::render('Student', ['student' => $student, 'process' => $process]);
        } catch (\Exception $e) {
            return redirect()->route('index')->with('error', 'No se encontró el estudiante con la matrícula proporcionada: ' . $e->getMessage());
        }
    }

    /**
     * Registra un nuevo estudiante en la base de datos.
     *
     * @param StoreStudentRequest $request Datos de entrada para registrar el estudiante, incluyendo:
     * - matricula: Matrícula del estudiante
     * - name: Nombre del estudiante
     * - lastName: Apellido del estudiante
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
            $degree = Degrees::where('name', $validatedData['career'])->value('id');

            // Crear un nuevo estudiante
            $student = new Students();
            $student->id = str($validatedData['matricula']);
            $student->name = strtoupper($validatedData['name']) . ' ' . strtoupper($validatedData['lastName']);
            $student->career = $degree;
            $student->average = $validatedData['average'] ?? 0.0;
            $student->tel = str($validatedData['tel']) ?? "";
            $student->email = $validatedData['email'];
            $student->save();

            return redirect()->route('students.show', ['id' => $student->id])->with('success', 'Estudiante registrado exitosamente.');
        } catch (\Exception $e) {
            return redirect()->route('index')->with('error', 'Error al registrar el estudiante: ' . $e->getMessage());
        }
    }
}
