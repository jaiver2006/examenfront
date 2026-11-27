@extends('layouts.app')

@section('content')

<h1>Editar paciente</h1>

<form action="{{ route('pacientes.update', $paciente['id']) }}" method="POST">

@csrf
@method('PUT')

<label>
    Nombre:
    <br>
    <input type="text" name="nombre" value="{{ old('nombre', $paciente['nombre'] ?? '') }}">
</label>
<br><br>

<label>
    Apellido:
    <br>
    <input type="text" name="apellido" value="{{ old('apellido', $paciente['apellido'] ?? '') }}">
</label>
<br><br>

<br><br>
<button type="submit" class="btn btn-outline-success btn-sm">Enviar Formulario:</button>
<br><br>
</form>

@endsection
