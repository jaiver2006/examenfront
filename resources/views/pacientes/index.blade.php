@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h1 class="mb-4">Lista de pacientes</h1>

        <div>
            <a href="{{ route('pacientes.create') }}" class="btn btn-outline-success btn-sm">Nuevo paciente</a>
            <br><br>
        </div>

        <table class="table table-bordered table-striped">
            <thead class="thead-dark">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>apellido</th>
                    <th>Imagen</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pacientes as $paciente)
                    <tr>
                        <td>{{ $paciente['id'] }}</td>
                        <td>{{ $paciente['nombre'] }}</td>
                        <td>{{ $paciente['apellido'] }}</td>
                        <td>
                            @if (!empty($paciente['imagen_url']))
                                <img src="{{ $paciente['imagen_url'] }}" alt="{{ $paciente['nombre'] }}" width="100">
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('pacientes.show', $paciente['id']) }}" class="btn btn-info btn-sm">Ver más</a>
                            <a href="{{ route('pacientes.edit', $paciente['id']) }}" class="btn btn-warning btn-sm">Editar</a>
                            <form action="{{ route('pacientes.destroy', $paciente['id']) }}" method="POST"
                                style="display: inline-block;"
                                onsubmit="return confirm('¿Estás seguro de eliminar este paciente?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
