<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Degrees;
use App\Models\Students;
use App\Http\Requests\StoreStudentRequest;
use Inertia\Inertia;

class ApiStudentsController extends Controller
{

    // Devuelve lista de animes en grupos de 15 para pagina principals
    public function index($degree, $average, $typeOrder, $order, $page)
    {
        $degree = ($degree == "all") ? [1, 2, 3] : [$degree];
        $limit = 30;
        $offset = ($page - 1) * $limit;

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

        if ($students->isEmpty()) {
            return response()->json(["message" => "No se encontraron resultados"], 404);
        }

        return response()->json($students);
    }

    public function show($id)
    {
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
            ->first();

        if (!$student) {
            return response()->json(["message" => "Estudiante no encontrado"], 404);
        }

        return response()->json($student);
    }

    public function store(StoreStudentRequest $request)
    {
        try {
            $validatedData = $request->validated();

            $degree = Degrees::where('name', $validatedData['career'])->value('id');

            $student = new Students();
            $student->id = str($validatedData['matricula']);
            $student->name = strtoupper($validatedData['name']) . ' ' . strtoupper($validatedData['lastName']);
            $student->career = $degree;
            $student->average = $validatedData['average'] ?? 0.0;
            $student->tel = str($validatedData['tel']) ?? "";
            $student->email = $validatedData['email'];
            $student->save();

            return redirect()->route('student', ['id' => $student->id])->with('success', 'Estudiante registrado exitosamente');
        } catch (\Exception $e) {
            return response()->json(["message" => "Error al registrar el estudiante: " . $e->getMessage()], 400);
        }
    }
}
