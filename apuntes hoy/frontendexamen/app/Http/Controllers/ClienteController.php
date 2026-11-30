<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ClienteController extends Controller
{
    public function index()
{
    $url = config('services.server_api.url');

    $respuesta = Http::get($url . '/clientes');

    $clientes = $respuesta->json();

    return view('clientes.index', compact('clientes'));
}

    public function show($id)
{
    $url = env('URL_SERVER_API') . '/clientes/' . $id;

    $response = Http::get($url);

    $teacher = $response->json();

    return view('cliente.show', compact('cliente'));
}


    public function create()
    {
        return view('clientes.create');
    }

    public function store(Request $request)
    {
        $response = Http::post(config('services.server_api.url').'/clientes', [
            'cedula' => $request->cedula,
            'direccion' => $request->direccion,
            'telefono' => $request->telefono
        ]);

        return redirect()->route('clientes.index');
    }

    public function edit($id)
    {
        $response = Http::get(config('services.server_api.url').'/clientes/'.$id);
        $cliente = $response->json();

        return view('clientes.edit', compact('cliente'));
    }

    public function update(Request $request, $id)
    {
        Http::put(config('services.server_api.url').'/clientes/'.$id, [
            'cedula' => $request->cedula,
            'direccion' => $request->direccion,
            'telefono' => $request->telefono
        ]);

        return redirect()->route('clientes.index');
    }

    public function destroy($id)
    {
        Http::delete(config('services.server_api.url').'/clientes/'.$id);

        return redirect()->route('clientes.index');
    }
}

