<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Persona;
use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('students.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $personas = Persona::doesntHave('student')->get(); // Solo personas sin estudiante asignado
        return view('students.create', compact('personas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreStudentRequest $request)
    {
        Student::create($request->validated());

        return redirect()->route('students.index')
            ->with('success', 'Estudiante creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        // Para editar, necesitamos la persona actual + las disponibles
        // O simplemente permitimos cambiar la matrícula, pero ¿cambiar la persona?
        // Si cambiamos la persona, debe ser una que no tenga estudiante.
        // Incluimos la persona actual en la lista.
        $personas = Persona::doesntHave('student')
                    ->orWhere('id', $student->persona_id)
                    ->get();
                    
        return view('students.edit', compact('student', 'personas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateStudentRequest $request, Student $student)
    {
        $student->update($request->validated());

        return redirect()->route('students.index')
            ->with('success', 'Estudiante actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Estudiante eliminado exitosamente.');
    }
}
