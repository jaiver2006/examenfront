@extends('layouts.app')

@section('content')
<div class="container my-5">
    <h2 class="mb-4 text-success">Detalles del médico</h2>

    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-success">
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Nombre</th>
                    <th scope="col">Apellido</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $medico['id'] }}</td>
                    <td>{{ $medico['nombre'] }}</td>
                    <td>{{ $medico['apellido'] }}</td>

                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
