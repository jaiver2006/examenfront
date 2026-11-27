<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class Medico extends Controller
{
    private function fetchDataFromApi($url)
    {
        $response = Http::get($url);
        return $response->json();
    }

    public function index()
    {
        $url = env('URL_SERVER_API');
        $medicos = $this->fetchDataFromApi($url . '/medicos');

        return view('medicos.index', compact('medicos'));
    }

    public function show($id)
    {
        $url = env('URL_SERVER_API');
        $medico = $this->fetchDataFromApi($url . '/medicos/' . $id);

        return view('medicos.show', compact('medico'));
    }

    public function create()
    {
        return view('medicos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'apellido' => ['required', 'string', 'max:255'],
        ]);

        $url = env('URL_SERVER_API');
        Http::post($url . '/medicos', $request->only([
            'nombre',
            'apellido',
        ]))->throw();

        return redirect()->route('medicos.index');
    }

    public function edit($id)
    {
        $url = env('URL_SERVER_API');
        $medico = $this->fetchDataFromApi($url . '/medicos/' . $id);

        return view('medicos.edit', compact('medico'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'apellido' => ['required', 'string', 'max:255'],

        ]);

        $url = env('URL_SERVER_API');

        Http::put($url . '/medicos/' . $id, $request->only([
            'nombre',
            'apellido',
        ]))->throw();

        return redirect()->route('medicos.index');
    }

    public function destroy($id)
    {
        $url = env('URL_SERVER_API');
        Http::delete($url . '/medicos/' . $id)->throw();

        return redirect()->route('medicos.index');
    }
}
