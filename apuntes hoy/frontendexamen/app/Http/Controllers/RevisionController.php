<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class RevisionController extends Controller
{
    public function index()
    {
        $response = Http::get(config('services.server_api.url').'/revisiones');
        $revisiones = $response->json();

        return view('revisiones.index', compact('revisiones'));
    }

    public function create()
    {
        $response = Http::get(config('services.server_api.url').'/coches');
        $coches = $response->json();

        return view('revisiones.create', compact('coches'));
    }

    public function store(Request $request)
    {
        Http::post(config('services.server_api.url').'/revisiones', [
            'codigo' => $request->codigo,
            'aceite' => $request->aceite ? 1 : 0,
            'filtro' => $request->filtro ? 1 : 0,
            'frenos' => $request->frenos ? 1 : 0,
            'coche_id' => $request->coche_id
        ]);

        return redirect()->route('revisiones.index');
    }

    public function edit($id)
    {
        $response = Http::get(config('services.server_api.url').'/revisiones/'.$id);
        $revision = $response->json();

        $response = Http::get(config('services.server_api.url').'/coches');
        $coches = $response->json();

        return view('revisiones.edit', compact('revision', 'coches'));
    }

    public function update(Request $request, $id)
    {
        Http::put(config('services.server_api.url').'/revisiones/'.$id, [
            'codigo' => $request->codigo,
            'aceite' => $request->aceite ? 1 : 0,
            'filtro' => $request->filtro ? 1 : 0,
            'frenos' => $request->frenos ? 1 : 0,
            'coche_id' => $request->coche_id
        ]);

        return redirect()->route('revisiones.index');
    }

    public function destroy($id)
    {
        Http::delete(config('services.server_api.url').'/revisiones/'.$id);

        return redirect()->route('revisiones.index');
    }
}
