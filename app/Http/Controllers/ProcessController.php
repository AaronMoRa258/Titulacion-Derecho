<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProcessRequest;
use App\Models\Ceneval;
use App\Models\Modalities;
use App\Models\Process;

use function Symfony\Component\Clock\now;

class ProcessController extends Controller
{

    // Registrar nuevo proceso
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
            return redirect()->route('index')->with('error', 'Error al registrar el proceso: ' . $e->getMessage());
        }
    }
}
