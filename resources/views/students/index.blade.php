@extends('layouts.app')

@section('title', 'Listado de Estudiantes')

@section('content')
    <h2 style="font-size: 1.5em; margin-bottom: 15px;">Listado de Estudiantes</h2>
    <a href="{{ route('students.create') }}" style="background-color: blue; color: white; padding: 8px 12px; border-radius: 4px; text-decoration: none; display: inline-block; margin-bottom: 20px;">
        + Nuevo Estudiante
    </a>

    <table style="width: 100%; border-collapse: collapse; background-color: white; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
        <thead>
            <tr style="background-color: #f2f2f2;">
                <th style="padding: 10px; border: 1px solid #ddd;">ID</th>
                <th style="padding: 10px; border: 1px solid #ddd;">Nombre</th>
                <th style="padding: 10px; border: 1px solid #ddd;">Correo</th>
                <th style="padding: 10px; border: 1px solid #ddd;">Carrera</th>
                <th style="padding: 10px; border: 1px solid #ddd;">Semestre</th>
                <th style="padding: 10px; border: 1px solid #ddd;">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($students as $student)
                <tr>
                    <td style="padding: 10px; border: 1px solid #ddd; text-align: center;">{{ $student->id }}</td>
                    <td style="padding: 10px; border: 1px solid #ddd;">{{ $student->name }}</td>
                    <td style="padding: 10px; border: 1px solid #ddd;">{{ $student->email }}</td>
                    {{-- ¡Aquí usamos la relación! Si no existe la carrera (raro), muestra un mensaje --}}
                    <td style="padding: 10px; border: 1px solid #ddd;">
                        {{ $student->career->name ?? 'N/A' }}
                    </td>
                    <td style="padding: 10px; border: 1px solid #ddd; text-align: center;">{{ $student->semestre }}</td>
                    <td style="padding: 10px; border: 1px solid #ddd; text-align: center;">
                        <a href="{{ route('students.edit', $student) }}" style="color: orange; text-decoration: none; margin-right: 10px;">Editar</a>

                        <form action="{{ route('students.destroy', $student) }}" method="POST" style="display: inline;" onsubmit="return confirm('¿Eliminar al estudiante {{ $student->name }}?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="color: red; background: none; border: none; cursor: pointer; padding: 0;">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="padding: 20px; text-align: center; color: gray;">No hay estudiantes registrados aún.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
