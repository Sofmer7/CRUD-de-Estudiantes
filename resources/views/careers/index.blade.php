@extends('layouts.app')

@section('title', 'Listado de Carreras')

@section('content')
    <h2 style="font-size: 1.5em; margin-bottom: 15px;">Listado de Carreras</h2>
    <a href="{{ route('careers.create') }}" style="background-color: blue; color: white; padding: 8px 12px; border-radius: 4px; text-decoration: none; display: inline-block; margin-bottom: 20px;">
        + Nueva Carrera
    </a>

    <table style="width: 100%; border-collapse: collapse; background-color: white; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
        <thead>
            <tr style="background-color: #f2f2f2;">
                <th style="padding: 10px; border: 1px solid #ddd;">ID</th>
                <th style="padding: 10px; border: 1px solid #ddd;">Nombre</th>
                <th style="padding: 10px; border: 1px solid #ddd;">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($careers as $career)
                <tr>
                    <td style="padding: 10px; border: 1px solid #ddd; text-align: center;">{{ $career->id }}</td>
                    <td style="padding: 10px; border: 1px solid #ddd;">{{ $career->name }}</td>
                    <td style="padding: 10px; border: 1px solid #ddd; text-align: center;">
                        <a href="{{ route('careers.edit', $career) }}" style="color: orange; text-decoration: none; margin-right: 10px;">Editar</a>

                        <form action="{{ route('careers.destroy', $career) }}" method="POST" style="display: inline;" onsubmit="return confirm('¿Estás seguro de eliminar esta carrera?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="color: red; background: none; border: none; cursor: pointer; padding: 0;">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" style="padding: 20px; text-align: center; color: gray;">No hay carreras registradas aún.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
