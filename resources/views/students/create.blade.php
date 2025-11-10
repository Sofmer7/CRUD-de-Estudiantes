@extends('layouts.app')

@section('title', 'Registrar Estudiante')

@section('content')
    <h2 style="font-size: 1.5em; margin-bottom: 15px;">Registrar Nuevo Estudiante</h2>
    <a href="{{ route('students.index') }}" style="color: blue; text-decoration: none;">&larr; Volver al Listado</a>

    <form action="{{ route('students.store') }}" method="POST" style="margin-top: 20px; padding: 20px; border: 1px solid #ccc; border-radius: 5px; background-color: #f9f9f9;">
        @csrf

        <div style="margin-bottom: 15px;">
            <label for="name" style="display: block; font-weight: bold; margin-bottom: 5px;">Nombre:</label>
            <input type="text" name="name" id="name" required value="{{ old('name') }}" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
            @error('name')
                <p style="color: red; font-size: 0.9em;">{{ $message }}</p>
            @enderror
        </div>

        <div style="margin-bottom: 15px;">
            <label for="email" style="display: block; font-weight: bold; margin-bottom: 5px;">Correo:</label>
            <input type="email" name="email" id="email" required value="{{ old('email') }}" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
            @error('email')
                <p style="color: red; font-size: 0.9em;">{{ $message }}</p>
            @enderror
        </div>

        <div style="margin-bottom: 15px;">
            <label for="semestre" style="display: block; font-weight: bold; margin-bottom: 5px;">Semestre:</label>
            <input type="number" name="semestre" id="semestre" required value="{{ old('semestre') }}" min="1" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
            @error('semestre')
                <p style="color: red; font-size: 0.9em;">{{ $message }}</p>
            @enderror
        </div>

        <div style="margin-bottom: 15px;">
            <label for="career_id" style="display: block; font-weight: bold; margin-bottom: 5px;">Carrera:</label>
            <select name="career_id" id="career_id" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                <option value="">-- Seleccione una Carrera --</option>
                {{-- Aquí usamos el bucle para listar las carreras que pasamos desde el controlador --}}
                @foreach ($careers as $career)
                    <option value="{{ $career->id }}" {{ old('career_id') == $career->id ? 'selected' : '' }}>
                        {{ $career->name }}
                    </option>
                @endforeach
            </select>
            @error('career_id')
                <p style="color: red; font-size: 0.9em;">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" style="background-color: green; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer;">Registrar Estudiante</button>
    </form>
@endsection
