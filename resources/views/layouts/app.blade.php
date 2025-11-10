<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema Escolar - @yield('title')</title>
    </head>
<body style="font-family: Arial, sans-serif; padding: 20px;">

    <nav style="margin-bottom: 30px; border-bottom: 1px solid #ccc; padding-bottom: 15px;">
        <a href="{{ route('students.index') }}" style="margin-right: 20px; text-decoration: none; color: blue;">Estudiantes</a>
        <a href="{{ route('careers.index') }}" style="margin-right: 20px; text-decoration: none; color: blue;">Carreras</a>
    </nav>

    @if (session('success'))
        <div style="background-color: #d4edda; color: #155724; padding: 10px; border: 1px solid #c3e6cb; border-radius: 4px; margin-bottom: 20px;">
            {{ session('success') }}
        </div>
    @endif

    <div class="container">
        @yield('content')
    </div>
</body>
</html>
