<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProcessRequest;
use App\Models\Ceneval;
use App\Models\Modalities;
use App\Models\Process;

use function Symfony\Component\Clock\now;

class ProcessController extends Controller
{

    /**
     * Obtiene los procesos con los filtros de modalidad, estatus, fechas, ordenamiento y paginacion.
     *
     * @param $modality Modalidad del proceso: 'all', 'AUTOMATICA', 'CENEVAL'
     * @param $status Estado del proceso; 'all', 'DESCONOCIDO', 'PENDIENTES', 'POR ELABORAR', 'ELABORADOS', 'EN FIRMA', 'LISTOS', 'NOTIFICADO', 'ENTREGADOS'
     * @param $typeDate Tipo de fecha para filtrar: 'start_date' o 'end_date'
     * @param $startDate Fecha de inicio: yyyy-mm-dd
     * @param $endDate Fecha de conclusión: yyyy-mm-dd
     * @param $page Número de página
     * @param $typeOrder Tipo de orden para filtrar; 'name', 'start_date' o 'end_date'
     * @param $order Orden de resultados; 'asc' o 'desc'
     * @return \Illuminate\Http\JsonResponse
     */
    public function index($modality, $status, $typeDate, $startDate, $endDate, $page, $typeOrder, $order)
    {
        $modality = ($modality == 'all') ? [1, 2] : [$modality];
        $status = ($status == 'all') ? [0, 1, 2, 3, 4, 5, 6, 7] : [$status];
        $limit = 30;
        $offset = ($page - 1) * $limit;

        $typeOrder = $typeOrder === 'name' ? 'students.name' : 'process.' . $typeOrder;

        // Obtener los procesos con los filtros aplicados
        $process = Process::select(
            'process.id_process AS ID',
            'process.start_date AS FECHA_INICIO',
            'process.id_student AS MATRICULA',
            'students.name AS NOMBRE',
            'modalities.name AS MODALIDAD',
            'status_formats.name AS ESTATUS',
            'process.end_date AS FECHA_CONCLUYO'
        )
            ->join('students', 'students.id', '=', 'process.id_student')
            ->join('modalities', 'modalities.id', '=', 'process.modality')
            ->join('status_formats', 'status_formats.id', '=', 'process.status')
            ->whereIn('process.modality', $modality)
            ->whereIn('process.status', $status)
            ->whereBetween('process.' . $typeDate, [$startDate, $endDate])
            ->orderBy($typeOrder, $order)
            ->offset($offset)
            ->limit($limit)
            ->get();

        // Verificar si se encontraron procesos
        if ($process->isEmpty()) {
            return response()->json(['error' => 'No se encontraron resultadoss'], 404);
        }

        return response()->json($process);
    }

    /**
     * Registra un nuevo proceso para un estudiante.
     *
     * @param StoreProcessRequest $request Datos de entrada para registrar el proceso, incluyendo:
     * - studentId: ID del estudiante
     * - modality: Modalidad del proceso ('AUTOMATICA' o 'CENEVAL')
     * - folio: Folio de CENEVAL (requerido si la modalidad es 'CENEVAL')
     * - aplicationDate: Fecha de aplicación de CENEVAL (requerido si la modalidad es 'CENEVAL')
     * - curp: CURP del estudiante (requerido si la modalidad es 'CENEVAL')
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(StoreProcessRequest $request)
    {
        try {
            // Validar los datos de entrada
            $validatedData = $request->validated();

            // Obtener el id de la modalidad a partir del nombre
            $modality = Modalities::where('name', $validatedData['modality'])->value('id');

            // Crear un nuevo proceso
            $process = new Process();
            $process->id_student = $validatedData['studentId'];
            $process->start_date = now();
            $process->modality = $modality;
            $process->status = 0;
            $process->num_oficio_dae = "";
            $process->num_oficio_library = "";
            $process->end_date = "1970-01-01";

            // Si la modalidad es CENEVAL, crear un nuevo registro en la tabla ceneval
            if ($validatedData['modality'] === 'CENEVAL') {
                $ceneval = new Ceneval();
                $ceneval->id_student = $validatedData['studentId'];
                $ceneval->folio = $validatedData['folio'];
                $ceneval->application_date = $validatedData['aplicationDate'];
                $ceneval->curp = $validatedData['curp'];
                $ceneval->save();
            }

            $process->save();

            return redirect()->route('students.show', ['id' => $process->id_student])->with('success', 'Proceso registrado exitosamente.');
        } catch (\Exception $e) {
            return redirect()->route('students.show', ['id' => $process->id_student])->with('error', 'Error al registrar el proceso: ' . $e->getMessage());
        }
    }
}
