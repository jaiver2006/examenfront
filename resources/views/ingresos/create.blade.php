@extends('layouts.app')

@section('content')
    <h1>Crear ingreso</h1>

    <form action="{{ route('ingresos.store') }}" method="POST" enctype="multipart/form-data">

        @csrf

        <label>
            habitacion:
            <br>
            <input type="text" name="habitacion">
        </label>
        <br><br>

        <label>
            fecha:
            <br>
            <input type="date" name="fecha">
        </label>
        <br><br>

        <button type="submit" class="btn btn-outline-success btn-sm">Enviar Formulario:</button>
        <br><br>
    </form>
@endsection
