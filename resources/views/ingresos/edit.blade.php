@extends('layouts.app')

@section('content')

<h1>Editar Docente</h1>

<form action="{{ route('ingresos.update', $ingreso['id']) }}" method="POST">

@csrf
@method('PUT')

<label>
    Nombre:
    <br>
    <input type="text" name="habitacion" value="{{ old('habitacion', $ingreso['habitacion'] ?? '') }}">
</label>
<br><br>

<label>
    date:
    <br>
    <input type="text" name="date" value="{{ old('date', $ingreso['date'] ?? '') }}">
</label>
<br><br>


<br><br>
<button type="submit" class="btn btn-outline-success btn-sm">Enviar Formulario:</button>
<br><br>
</form>

@endsection
