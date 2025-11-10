<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Career;
use Illuminate\Http\Request;

class StudentController extends Controller
{

    public function index()
    {
        $students = Student::with('career')->get();
        return view('students.index', compact('students'));
    }

    public function create()
    {
        $careers = Career::all();
        return view('students.create', compact('careers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email',
            'semestre' => 'required|integer|min:1|max:20',
            'career_id' => 'required|exists:careers,id',
        ]);

        Student::create($request->all());

        return redirect()->route('students.index')->with('success', 'Estudiante registrado correctamente!');
    }

    public function edit(Student $student)
    {
        $careers = Career::all();
        return view('students.edit', compact('student', 'careers'));
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email,' . $student->id,
            'semestre' => 'required|integer|min:1|max:20',
            'career_id' => 'required|exists:careers,id',
        ]);

        $student->update($request->all());

        return redirect()->route('students.index')->with('success', 'Información del estudiante actualizada.');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Estudiante eliminado con éxito.');
    }
}
