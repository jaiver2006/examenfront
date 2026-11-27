<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class Paciente extends Controller
{
    private function fetchDataFromApi($url)
    {
        $response = Http::get($url);
        return $response->json();
    }

    public function index()
    {
        $url = env('URL_SERVER_API');
        $pacientes = $this->fetchDataFromApi($url . '/pacientes');

        return view('pacientes.index', compact('pacientes'));
    }

    public function show($id)
    {
        $url = env('URL_SERVER_API');
        $paciente = $this->fetchDataFromApi($url . '/pacientes/' . $id);

        return view('pacientes.show', compact('paciente'));
    }

    public function create()
    {
        return view('pacientes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'apellido' => ['required', 'string', 'max:255'],
            'imagen' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $url = env('URL_SERVER_API');
        $file = $request->file('imagen');

        Http::attach('imagen', file_get_contents($file->getRealPath()), $file->getClientOriginalName())
            ->post($url . '/pacientes', $request->only([
                'nombre',
                'apellido',
            ]))
            ->throw();

        return redirect()->route('pacientes.index');
    }

    public function edit($id)
    {
        $url = env('URL_SERVER_API');
        $paciente = $this->fetchDataFromApi($url . '/pacientes/' . $id);

        return view('pacientes.edit', compact('paciente'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'apellido' => ['required', 'string', 'max:255'],

        ]);

        $url = env('URL_SERVER_API');

        Http::put($url . '/pacientes/' . $id, $request->only([
            'nombre',
            'apellido',
        ]))->throw();

        return redirect()->route('pacientes.index');
    }

    public function destroy($id)
    {
        $url = env('URL_SERVER_API');
        Http::delete($url . '/pacientes/' . $id)->throw();

        return redirect()->route('pacientes.index');
    }
}
