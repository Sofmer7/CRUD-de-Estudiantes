@extends('layouts.app')

@section('title', 'Crear Carrera')

@section('content')
    <h2 style="font-size: 1.5em; margin-bottom: 15px;">Registrar Nueva Carrera</h2>
    <a href="{{ route('careers.index') }}" style="color: blue; text-decoration: none;">&larr; Volver al Listado</a>

    <form action="{{ route('careers.store') }}" method="POST" style="margin-top: 20px; padding: 20px; border: 1px solid #ccc; border-radius: 5px; background-color: #f9f9f9;">
        @csrf

        <div style="margin-bottom: 15px;">
            <label for="name" style="display: block; font-weight: bold; margin-bottom: 5px;">Nombre de la Carrera:</label>
            <input type="text" name="name" id="name" required value="{{ old('name') }}" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
            @error('name')
                <p style="color: red; font-size: 0.9em; margin-top: 5px;">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" style="background-color: green; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer;">Guardar Carrera</button>
    </form>
@endsection
