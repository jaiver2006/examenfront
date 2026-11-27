@extends('layouts.app')

@section('content')
    <h1>Crear Pciente</h1>

    <form action="{{ route('pacientes.store') }}" method="POST" enctype="multipart/form-data">

        @csrf

        <label>
            Nombre:
            <br>
            <input type="text" name="nombre">
        </label>
        <br><br>

        <label>
            Apellido:
            <br>
            <input type="text" name="apellido">
        </label>
        <br><br>
        <div class="mb-3">
            <label class="form-label">Imagen</label>
            <input type="file" name="imagen" class="form-control" accept="image/*" required>
        </div>

        <button type="submit" class="btn btn-outline-success btn-sm">Enviar Formulario:</button>
        <br><br>
    </form>
@endsection
