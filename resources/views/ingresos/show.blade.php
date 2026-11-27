@extends('layouts.app')

@section('content')
<div class="container my-5">
    <h2 class="mb-4 text-success">Detalles del ingreso</h2>

    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-success">
                <tr>
                    <th scope="col">id</th>
                    <th scope="col">habitacion</th>
                    <th scope="col">fecha</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $ingreso['id'] }}</td>
                    <td>{{ $ingreso['habitacion'] }}</td>
                    <td>{{ $ingreso['fecha'] }}</td>

                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
