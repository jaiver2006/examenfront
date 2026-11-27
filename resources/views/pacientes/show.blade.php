@extends('layouts.app')

@section('content')
<div class="container my-5">
    <h2 class="mb-4 text-success">Detalles del paciente</h2>

    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-success">
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Nombre</th>
                    <th scope="col">Apellido</th>
                    <th scope="col">Imagen</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $paciente['id'] }}</td>
                    <td>{{ $paciente['nombre'] }}</td>
                    <td>{{ $paciente['apellido'] }}</td>

                    <td>
                        @if (!empty($paciente['imagen_url']))
                            <img src="{{ $paciente['imagen_url'] }}" alt="{{ $paciente['nombre'] }}" width="100">
                        @endif
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
