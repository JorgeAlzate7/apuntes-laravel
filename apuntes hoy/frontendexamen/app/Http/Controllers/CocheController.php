<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CocheController extends Controller
{
        public function index()
    {
        $response = Http::get(config('services.server_api.url').'/coches');

        $coches = $response->json();

        return view('coches.index', compact('coches'));

    }

    public function create()
    {
        $response = Http::get(config('services.server_api.url').'/clientes');
        $clientes = $response->json();

        return view('coches.create', compact('clientes'));
    }

    public function store(Request $request)
{
    $response = Http::attach(
        'foto',
        file_get_contents($request->file('foto')->getRealPath()),
        $request->file('foto')->getClientOriginalName()
    )->post(config('services.server_api.url').'/coches', [
        'marca' => $request->marca,
        'modelo' => $request->modelo,
        'color' => $request->color,
        'precio' => $request->precio,
        'cliente_id' => $request->cliente_id
    ]);

    if ($response->status() == 201) {
        return redirect()->route('coches.index');
    } else {
        return back();
}
}

    public function edit($id)
    {
        $response = Http::get(config('services.server_api.url').'/coches/'.$id);
        $coche = $response->json();

        $response = Http::get(config('services.server_api.url').'/clientes');
        $clientes = $response->json();

        return view('coches.edit', compact('coche', 'clientes'));
    }

    public function update(Request $request, $id)
    {
        $datos = [
            'marca' => $request->marca,
            'modelo' => $request->modelo,
            'color' => $request->color,
            'precio' => $request->precio,
            'cliente_id' => $request->cliente_id
        ];

        if ($request->hasFile('foto')) {
            $response = Http::attach(
                'foto',
                file_get_contents($request->file('foto')->getRealPath()),
                $request->file('foto')->getClientOriginalName()
            )->post(config('services.server_api.url').'/coches/'.$id.'?_method=PUT', $datos);
        } else {
            Http::put(config('services.server_api.url').'/coches/'.$id, $datos);
        }

        return redirect()->route('coches.index');
    }

    public function destroy($id)
    {
        Http::delete(config('services.server_api.url').'/coches/'.$id);

        return redirect()->route('coches.index');
    }
}

