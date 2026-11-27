@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h1 class="mb-4">Lista de medicos</h1>

        <div>
            <a href="{{ route('medicos.create') }}" class="btn btn-outline-success btn-sm">Nuevo medico</a>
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
                @foreach ($medicos as $medico)
                    <tr>
                        <td>{{ $medico['id'] }}</td>
                        <td>{{ $medico['nombre'] }}</td>
                        <td>{{ $medico['apellido'] }}</td>
                        <td>
                            @if (!empty($medico['imagen_url']))
                                <img src="{{ $medico['imagen_url'] }}" alt="{{ $medico['nombre'] }}" width="100">
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('medicos.show', $medico['id']) }}" class="btn btn-info btn-sm">Ver más</a>
                            <a href="{{ route('medicos.edit', $medico['id']) }}" class="btn btn-warning btn-sm">Editar</a>
                            <form action="{{ route('medicos.destroy', $medico['id']) }}" method="POST"
                                style="display: inline-block;"
                                onsubmit="return confirm('¿Estás seguro de eliminar este medico?')">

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
