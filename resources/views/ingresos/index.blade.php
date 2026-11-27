@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h1 class="mb-4">Lista de medicos</h1>

        <div>
            <a href="{{ route('ingresos.create') }}" class="btn btn-outline-success btn-sm">Nuevo ingreso</a>
            <br><br>
        </div>

        <table class="table table-bordered table-striped">
            <thead class="thead-dark">
                <tr>
                    <th>ID</th>
                    <th>habitacion</th>
                    <th>fecha</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($ingresos as $ingreso)
                    <tr>
                        <td>{{ $ingreso['id'] }}</td>
                        <td>{{ $ingreso['habitacion'] }}</td>
                        <td>{{ $ingreso['fecha'] }}</td>
                        <td>
                            <a href="{{ route('ingresos.show', $ingreso['id']) }}" class="btn btn-info btn-sm">Ver más</a>
                            <a href="{{ route('ingresos.edit', $ingreso['id']) }}" class="btn btn-warning btn-sm">Editar</a>
                            <form action="{{ route('ingresos.destroy', $ingreso['id']) }}" method="POST"
                                style="display: inline-block;"
                                onsubmit="return confirm('¿Estás seguro de eliminar este ingreso?')">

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
