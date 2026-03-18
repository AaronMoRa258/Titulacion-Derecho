<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProcessRequest;
use App\Http\Requests\UpdateProcessRequest;
use App\Models\Ceneval;
use App\Models\MemSSPP;
use App\Models\Modalities;
use App\Models\Process;
use App\Models\Professors;
use App\Models\StatusFormats;
use App\Models\StatusFormatsAssignment;
use Inertia\Inertia;

use function Symfony\Component\Clock\now;

class ProcessController extends Controller
{

    /**
     * Obtiene los procesos con los filtros de modalidad, estatus, fechas, ordenamiento y paginacion.
     *
     * @param $modality Modalidad del proceso: 'all', 'AUTOMATICA', 'CENEVAL', 'MEMORIAS DE SS Y PP'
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
        $modality = ($modality == 'all') ? [1, 2, 3] : [$modality];
        $status = ($status == 'all') ? [0, 1, 2, 3, 4, 5, 6, 7, 8] : [$status];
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
     * Muestra el formulario para actualizar la información de un proceso.
     *
     * @param $id Identificador del proceso
     * @return \Inertia\Response
     */
    public function edit($id)
    {
        try {
            // Variables respaldo
            $ceneval = [];
            $memssppDir = [];
            $memssppLec1 = [];
            $memssppLec2 = [];

            // Obtener procesos de acuerdo a su id
            $process = Process::select(
                'process.id_process as ID',
                'process.start_date as FECHA_INICIO',
                'process.id_student as MATRICULA',
                'modalities.name as MODALIDAD',
                'process.num_oficio_dae as NUM_OFICIO_DAE',
                'process.num_oficio_library as NUM_OFICIO_LIBRARY',
                'status_formats.name as ESTATUS',
                'process.end_date as FECHA_CONCLUYO',
            )
                ->join('modalities', 'process.modality', '=', 'modalities.id')
                ->join('status_formats', 'process.status', '=', 'status_formats.id')
                ->where('process.id_process', $id)
                ->firstOrFail();

            // Verificar si el proceso es de modalidad ceneval
            if ($process->MODALIDAD === 'CENEVAL') {
                // Recuperar informacion sobre modalidad ceneval
                $ceneval = Ceneval::select(
                    'ceneval.folio AS FOLIO',
                    'ceneval.application_date AS FECHA_APLICACION',
                    'ceneval.curp AS CURP',
                )
                    ->where('ceneval.id_student', $process->MATRICULA)
                    ->firstOrFail();
            }

            // Verificar si el proceso es de modalidad MemSSPP
            if ($process->MODALIDAD === 'MEMORIAS DE SS Y PP') {
                // Recuperar informacion sobre modalidad memsspp respecto al director
                $memssppDir = MemSSPP::select(
                    'memsspp.position AS CARGO',
                    'professors.name AS PROFESOR',
                    'status_formats_assignment.name AS ESTATUS_OFICIO_ASIGNACION',
                    'memsspp.send_assignment_date AS FECHA_ENVIO_ASIGNACION',
                    'memsspp.vote_date AS FECHA_VOTO',
                )
                    ->join('status_formats_assignment', 'status_formats_assignment.id', '=', 'memsspp.of_assignment_status')
                    ->join('professors', 'professors.id', '=', 'memsspp.professor')
                    ->where('memsspp.id_student', $process->MATRICULA)
                    ->where('memsspp.position', 'DIRECTOR')
                    ->firstOrFail();

                // Recuperar informacion sobre modalidad memsspp respecto al lector 1
                $memssppLec1 = MemSSPP::select(
                    'memsspp.position AS CARGO',
                    'professors.name AS PROFESOR',
                    'status_formats_assignment.name AS ESTATUS_OFICIO_ASIGNACION',
                    'memsspp.send_assignment_date AS FECHA_ENVIO_ASIGNACION',
                    'memsspp.vote_date AS FECHA_VOTO',
                )
                    ->join('status_formats_assignment', 'status_formats_assignment.id', '=', 'memsspp.of_assignment_status')
                    ->join('professors', 'professors.id', '=', 'memsspp.professor')
                    ->where('memsspp.id_student', $process->MATRICULA)
                    ->where('memsspp.position', 'LECTOR 1')
                    ->firstOrFail();

                // Recuperar informacion sobre modalidad memsspp respecto al lector 2
                $memssppLec2 = MemSSPP::select(
                    'memsspp.position AS CARGO',
                    'professors.name AS PROFESOR',
                    'status_formats_assignment.name AS ESTATUS_OFICIO_ASIGNACION',
                    'memsspp.send_assignment_date AS FECHA_ENVIO_ASIGNACION',
                    'memsspp.vote_date AS FECHA_VOTO',
                )
                    ->join('status_formats_assignment', 'status_formats_assignment.id', '=', 'memsspp.of_assignment_status')
                    ->join('professors', 'professors.id', '=', 'memsspp.professor')
                    ->where('memsspp.id_student', $process->MATRICULA)
                    ->where('memsspp.position', 'LECTOR 2')
                    ->firstOrFail();
            }

            return Inertia::render('Processes/Update', ['process' => $process, 'ceneval' => $ceneval, 'memssppDir' => $memssppDir, 'memssppLec1' => $memssppLec1, 'memssppLec2' => $memssppLec2]);
        } catch (\Exception $e) {
            return redirect()->route('students.index')->with('error', 'No se encontró el proceso con el identificador proporcionado: ' . $e->getMessage());
        }
    }

    /**
     * Registra un nuevo proceso para un estudiante.
     *
     * @param StoreProcessRequest $request Datos de entrada para registrar el proceso, incluyendo:
     * - idStudent: ID del estudiante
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
            $process->id_student = $validatedData['idStudent'];
            $process->start_date = now();
            $process->modality = $modality;
            $process->status = 0;
            $process->num_oficio_dae = "";
            $process->num_oficio_library = "";
            $process->end_date = "2020-01-01";
            $process->save();

            // Verificar si la modalidad es CENEVAL
            if ($validatedData['modality'] === 'CENEVAL') {
                // Crear un nuevo registro en la tabla ceneval
                $ceneval = new Ceneval();
                $ceneval->id_student = $validatedData['idStudent'];
                $ceneval->folio = $validatedData['folio'];
                $ceneval->application_date = $validatedData['applicationDate'];
                $ceneval->curp = $validatedData['curp'];
                $ceneval->save();
            }

            if ($validatedData['modality'] === 'MEMORIAS DE SS Y PP') {
                // Obtener id del nombre del profesor que corresponde al cargo de director y lectores
                $dir = Professors::where('name', $validatedData['director'])->value('id');
                $lec = Professors::where('name', 'SN')->value('id');

                // Crear un nuevo registro en la tabla memsspp para director
                $memssppDir = new MemSSPP();
                $memssppDir->id_student = $validatedData['idStudent'];
                $memssppDir->position = 'DIRECTOR';
                $memssppDir->professor = $dir;
                $memssppDir->of_assignment_status = 0;
                $memssppDir->send_assignment_date = '2020-01-01';
                $memssppDir->vote_date = '2020-01-01';
                $memssppDir->save();

                // Crear un nuevo registro en la tabla memsspp para lector 1
                $memssppLec1 = new MemSSPP();
                $memssppLec1->id_student = $validatedData['idStudent'];
                $memssppLec1->position = 'LECTOR 1';
                $memssppLec1->professor = $lec;
                $memssppLec1->of_assignment_status = 0;
                $memssppLec1->send_assignment_date = '2020-01-01';
                $memssppLec1->vote_date = '2020-01-01';
                $memssppLec1->save();

                // Crear un nuevo registro en la tabla memsspp para lector 2
                $memssppLec2 = new MemSSPP();
                $memssppLec2->id_student = $validatedData['idStudent'];
                $memssppLec2->position = 'LECTOR 2';
                $memssppLec2->professor = $lec;
                $memssppLec2->of_assignment_status = 0;
                $memssppLec2->send_assignment_date = '2020-01-01';
                $memssppLec2->vote_date = '2020-01-01';
                $memssppLec2->save();
            }

            return redirect()->route('students.show', ['id' => $process->id_student])->with('success', 'Proceso de modalidad ' . $validatedData['modality'] . ' registrado exitosamente.');
        } catch (\Exception $e) {
            return redirect()->route('students.show', ['id' => $process->id_student])->with('error', 'Error al registrar el proceso de modalidad ' . $validatedData['modality'] . ': ' . $e->getMessage());
        }
    }

    /**
     * Actualiza la información de un proceso existente en la base de datos.
     *
     * @param UpdateProcessRequest $request Datos de entrada para actualizar el estudiante, incluyendo:
     * - start_date: Fecha de inicio del proceso
     * - idStudent: ID del estudiante
     * - modality: Modalidad del proceso ('AUTOMATICA' o 'CENEVAL')
     * - numOficioDae: numero de oficio de dae
     * - numOficioLibrary: numero de oficio de bibliotecas
     * - status: Estado de los oficios
     * - endDate: Fecha de finalizacion del proceso
     * 
     * - folio: Folio de CENEVAL (requerido si la modalidad es 'CENEVAL')
     * - aplicationDate: Fecha de aplicación de CENEVAL (requerido si la modalidad es 'CENEVAL')
     * - curp: CURP del estudiante (requerido si la modalidad es 'CENEVAL')
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(UpdateProcessRequest $request, $id)
    {
        try {
            // Validar los datos de entrada
            $validatedData = $request->validated();

            // Obtener el id del estatus a partir del nombre
            $status = StatusFormats::where('name', $validatedData['status'])->value('id');

            // Recuperar proceso por su identificador
            $process = Process::where('process.id_process', $id)
                ->firstOrFail();

            // Actualizar informacion principal del proceso
            $process->num_oficio_dae = $validatedData['numOficioDae'];
            $process->num_oficio_library = $validatedData['numOficioLibrary'];
            $process->status = $status;
            $process->end_date = $validatedData['endDate'];
            $process->save();

            // Verificar si tiene un proceso activo de modalidad ceneval
            if ($process->modality == 2) {
                // Recupera informacion de modalidad ceneval
                $ceneval = Ceneval::where('ceneval.id_student', $process->id_student)
                    ->firstOrFail();

                // Actualiza informacion de modalidad ceneval
                $ceneval->folio = $validatedData['folio'];
                $ceneval->application_date = $validatedData['applicationDate'];
                $ceneval->curp = $validatedData['curp'];
                $ceneval->save();
            }

            // Verificar si tiene un proceso activo de modalidad MemSSPP
            if ($process->modality == 3) {
                // Recuperar informacion de modalidad MemSSPP respecto al director
                $memssppDir = MemSSPP::where('memsspp.id_student', $process->id_student)
                    ->where('memsspp.position', 'DIRECTOR')
                    ->firstOrFail();

                // Obtener id del nombre del profesor y del estatus de oficio de asignacion correspondiente al cargo de director
                $dir = Professors::where('name', $validatedData['director'])->value('id');
                $statusDir = StatusFormatsAssignment::where('name', $validatedData['status_of_dir'])->value('id');

                // Actualizar informacion del director
                $memssppDir->professor = $dir;
                $memssppDir->of_assignment_status = $statusDir;
                $memssppDir->send_assignment_date = $validatedData['date_of_dir'];
                $memssppDir->vote_date = $validatedData['date_vote_dir'];
                $memssppDir->save();

                // Recuperar informacion de modalidad MemSSPP respecto al lector 1
                $memssppLec1 = MemSSPP::where('memsspp.id_student', $process->id_student)
                    ->where('memsspp.position', 'LECTOR 1')
                    ->firstOrFail();

                // Obtener id del nombre del profesor y del estatus de oficio de asignacion correspondiente al cargo del lector 1
                $lec1 = Professors::where('name', $validatedData['lec_1'])->value('id');
                $statusLec1 = StatusFormatsAssignment::where('name', $validatedData['status_of_lec_1'])->value('id');

                // Actualizar informacion del lector 1
                $memssppLec1->professor = $lec1;
                $memssppLec1->of_assignment_status = $statusLec1;
                $memssppLec1->send_assignment_date = $validatedData['date_of_lec_1'];
                $memssppLec1->vote_date = $validatedData['date_vote_lec_1'];
                $memssppLec1->save();

                // Recuperar informacion de modalidad MemSSPP respecto al lector 2
                $memssppLec2 = MemSSPP::where('memsspp.id_student', $process->id_student)
                    ->where('memsspp.position', 'LECTOR 2')
                    ->firstOrFail();

                // Obtener id del nombre del profesor y del estatus de oficio de asignacion correspondiente al cargo del lector 2
                $lec2 = Professors::where('name', $validatedData['lec_2'])->value('id');
                $statusLec2 = StatusFormatsAssignment::where('name', $validatedData['status_of_lec_2'])->value('id');

                // Actualizar informacion del lector 2
                $memssppLec2->professor = $lec2;
                $memssppLec2->of_assignment_status = $statusLec2;
                $memssppLec2->send_assignment_date = $validatedData['date_of_lec_2'];
                $memssppLec2->vote_date = $validatedData['date_vote_lec_2'];
                $memssppLec2->save();
            }

            return redirect()->route('students.show', ['id' => $process->id_student])->with('success', 'Información de la modalidad ' . $process->modality . ' actualizada exitosamente.');
        } catch (\Exception $e) {
            return redirect()->route('students.show', ['id' => $process->id_student])->with('error', 'Error al actualizar la información de la modalidad ' . $process->modality . ': ' . $e->getMessage());
        }
    }
}
