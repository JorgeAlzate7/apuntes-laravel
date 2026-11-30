<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Coche;
use Cloudinary\Cloudinary;

class CocheController extends Controller
{
    public function index()
    {
        $coches = Coche::with('cliente', 'revisiones')->get();

        return response()->json($coches);
    }

    public function store(Request $request)
    {
        $request->validate([
            'marca' => 'required',
            'modelo' => 'required',
            'color' => 'required',
            'precio' => 'required|numeric',
            'cliente_id' => 'required',
            'foto' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120'
        ]);

        $cloudinary = new Cloudinary([
            'cloud' => [
                'cloud_name' => config('services.cloudinary.cloud_name'),
                'api_key' => config('services.cloudinary.api_key'),
                'api_secret' => config('services.cloudinary.api_secret')
            ]
        ]);

        $resultado = $cloudinary->uploadApi()->upload(
            $request->file('foto')->getRealPath(),
            ['folder' => 'coches']
        );

        $coche = Coche::create([
            'marca' => $request->marca,
            'modelo' => $request->modelo,
            'color' => $request->color,
            'precio' => $request->precio,
            'cliente_id' => $request->cliente_id,
            'foto' => $resultado['secure_url'],
            'imagen_public_id' => $resultado['public_id']
        ]);

        return response()->json($coche, 201);
    }

    public function show($id)
    {
        $coche = Coche::with('cliente', 'revisiones')->find($id);

        return response()->json($coche);
    }

    public function update(Request $request, $id)
    {
        $coche = Coche::find($id);

        $request->validate([
            'marca' => 'required',
            'modelo' => 'required',
            'color' => 'required',
            'precio' => 'required|numeric',
            'cliente_id' => 'required',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120'
        ]);

        $coche->update($request->only([
            'marca', 'modelo', 'color', 'precio', 'cliente_id'
        ]));

        if ($request->hasFile('foto')) {

            $cloudinary = new Cloudinary([
                'cloud' => [
                    'cloud_name' => config('services.cloudinary.cloud_name'),
                    'api_key' => config('services.cloudinary.api_key'),
                    'api_secret' => config('services.cloudinary.api_secret')
                ]
            ]);

            if ($coche->imagen_public_id) {
                $cloudinary->uploadApi()->destroy($coche->imagen_public_id);
            }

            $resultado = $cloudinary->uploadApi()->upload(
                $request->file('foto')->getRealPath(),
                ['folder' => 'coches']
            );

            $coche->foto = $resultado['secure_url'];
            $coche->imagen_public_id = $resultado['public_id'];
            $coche->save();
        }

        return response()->json($coche);
    }

    public function destroy($id)
    {
        $coche = Coche::find($id);

        if ($coche->imagen_public_id) {
            $cloudinary = new Cloudinary([
                'cloud' => [
                    'cloud_name' => config('services.cloudinary.cloud_name'),
                    'api_key' => config('services.cloudinary.api_key'),
                    'api_secret' => config('services.cloudinary.api_secret')
                ]
            ]);

            $cloudinary->uploadApi()->destroy($coche->imagen_public_id);
        }

        $coche->delete();

        return response()->json('Coche eliminado');
    }
}


