<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Revision;
use App\Models\Revisione;

class RevisionController extends Controller
{
    public function index()
    {
        $revisiones = Revisione::with('coche')->get();

        return response()->json($revisiones);
    }

    public function store(Request $request)
    {
        $request->validate([
            'codigo' => 'required|unique:revisiones',
            'aceite' => 'required|boolean',
            'filtro' => 'required|boolean',
            'frenos' => 'required|boolean',
            'coche_id' => 'required'
        ]);

        $revision = Revisione::create($request->all());

        return response()->json($revision, 201);
    }

    public function show($id)
    {
        $revision = Revisione::with('coche')->find($id);

        return response()->json($revision);
    }

    public function update(Request $request, $id)
    {
        $revision = Revisione::find($id);

        $revision->update($request->all());

        return response()->json($revision);
    }

    public function destroy($id)
    {
        $revision = Revisione::find($id);

        $revision->delete();

        return response()->json('Revision eliminada');
    }
}
