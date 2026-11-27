@extends('layouts.app')

@section('content')

<h1>Editar medico</h1>

<form action="{{ route('medicos.update', $medico['id']) }}" method="POST">

@csrf
@method('PUT')

<label>
    Nombre:
    <br>
    <input type="text" name="nombre" value="{{ old('nombre', $medico['nombre'] ?? '') }}">
</label>
<br><br>

<label>
    Apellido:
    <br>
    <input type="text" name="apellido" value="{{ old('apellido', $medico['apellido'] ?? '') }}">
</label>
<br><br>

<br><br>
<button type="submit" class="btn btn-outline-success btn-sm">Enviar Formulario:</button>
<br><br>
</form>

@endsection
