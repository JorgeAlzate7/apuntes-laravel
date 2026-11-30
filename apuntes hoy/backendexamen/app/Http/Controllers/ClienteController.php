<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index()
    {
        $clientes = Cliente::all();

        return response()->json($clientes);
    }

    public function store(Request $request)
    {
        $request->validate([
            'cedula' => 'required|unique:clientes',
            'direccion' => 'required',
            'telefono' => 'required'
        ]);

        $cliente = Cliente::create($request->all());

        return response()->json($cliente, 201);
    }

    public function show($id)
    {
        $cliente = Cliente::with('coches')->find($id);

        return response()->json($cliente);
    }

    public function update(Request $request, $id)
    {
        $cliente = Cliente::find($id);

        $cliente->update($request->all());

        return response()->json($cliente);
    }

    public function destroy($id)
    {
        $cliente = Cliente::find($id);

        $cliente->delete();

        return response()->json('Cliente eliminado');
    }
}

