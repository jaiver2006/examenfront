<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Paciente;
use App\Http\Controllers\Medico;
use App\Http\Controllers\Ingreso;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('pacientes', [Paciente::class, 'index'])->name('pacientes.index');
Route::get('paciente/create', [Paciente::class, 'create'])->name('pacientes.create');
Route::post('paciente', [Paciente::class, 'store'])->name('pacientes.store');
Route::get('paciente/{paciente}', [Paciente::class, 'show'])->name('pacientes.show');
Route::get('paciente/{paciente}/editar', [Paciente::class, 'edit'])->name('pacientes.edit');
Route::put('paciente/{paciente}', [Paciente::class, 'update'])->name('pacientes.update');
Route::delete('paciente/{paciente}', [Paciente::class, 'destroy'])->name('pacientes.destroy');

Route::get('medicos', [Medico::class, 'index'])->name('medicos.index');
Route::get('medico/create', [Medico::class, 'create'])->name('medicos.create');
Route::post('medico', [Medico::class, 'store'])->name('medicos.store');
Route::get('medico/{medico}', [Medico::class, 'show'])->name('medicos.show');
Route::get('medico/{medico}/editar', [Medico::class, 'edit'])->name('medicos.edit');
Route::put('medico/{medico}', [Medico::class, 'update'])->name('medicos.update');
Route::delete('medico/{medico}', [Medico::class, 'destroy'])->name('medicos.destroy');

Route::get('ingresos', [Ingreso::class, 'index'])->name('ingresos.index');
Route::get('ingreso/create', [Ingreso::class, 'create'])->name('ingresos.create');
Route::post('ingreso', [Ingreso::class, 'store'])->name('ingresos.store');
Route::get('ingreso/{ingreso}', [Ingreso::class, 'show'])->name('ingresos.show');
Route::get('ingreso/{ingreso}/editar', [Ingreso::class, 'edit'])->name('ingresos.edit');
Route::put('ingreso/{ingreso}', [Ingreso::class, 'update'])->name('ingresos.update');
Route::delete('ingreso/{ingreso}', [Ingreso::class, 'destroy'])->name('ingresos.destroy');
