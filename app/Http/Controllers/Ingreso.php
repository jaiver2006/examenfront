<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class Ingreso extends Controller
{
    private function fetchDataFromApi($url)
    {
        $response = Http::get($url);
        return $response->json();
    }

    public function index()
    {
        $url = env('URL_SERVER_API');
        $ingresos = $this->fetchDataFromApi($url . '/ingresos');

        return view('ingresos.index', compact('ingresos'));
    }

    public function show($id)
    {
        $url = env('URL_SERVER_API');
        $ingreso = $this->fetchDataFromApi($url . '/ingresos/' . $id);

        return view('ingresos.show', compact('ingreso'));
    }

    public function create()
    {
        return view('ingresos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'habitacion' => ['required', 'string', 'max:255'],
            'fecha' => ['required', 'date', 'max:255'],
            'medico_id' => ['required', 'integer', 'exists:medicos,id'],
            'paciente_id' => ['required', 'integer', 'exists:pacientes,id'],
        ]);

        $url = env('URL_SERVER_API');

        return redirect()->route('ingresos.index');
    }

    public function edit($id)
    {
        $url = env('URL_SERVER_API');
        $ingreso = $this->fetchDataFromApi($url . '/ingresos/' . $id);

        return view('ingresos.edit', compact('ingreso'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'habitacion' => ['required', 'string', 'max:255'],
            'fecha' => ['required', 'date', 'max:255'],
            'medico_id' => ['required', 'integer', 'exists:medicos,id'],
            'paciente_id' => ['required', 'integer', 'exists:pacientes,id'],

        ]);

        $url = env('URL_SERVER_API');

        Http::put($url . '/ingresos/' . $id, $request->only([
            'habitacion',
            'fecha',
        ]))->throw();

        return redirect()->route('ingresos.index');
    }

    public function destroy($id)
    {
        $url = env('URL_SERVER_API');
        Http::delete($url . '/ingresos/' . $id)->throw();

        return redirect()->route('ingresos.index');
    }
}
