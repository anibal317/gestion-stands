<?php

namespace Vendor\GestionStands\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Vendor\GestionStands\Models\Plano;
use Illuminate\Support\Facades\Storage;

class PlanoController extends Controller
{
    public function index()
    {
        return Plano::orderBy('es_predeterminado', 'desc')->orderBy('fecha_creacion', 'desc')->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string',
            'imagen' => 'nullable|image'
        ]);

        $data = $request->only('nombre');
        $data['fecha_creacion'] = now();

        if ($request->hasFile('imagen')) {
            $data['imagen_url'] = $request->file('imagen')->store('planos', 'public');
        }

        $plano = Plano::create($data);

        return response()->json(['ok' => true, 'id' => $plano->id, 'imagen_url' => $plano->imagen_url]);
    }

    public function update(Request $request, Plano $plano)
    {
        $request->validate([
            'nombre' => 'required|string',
            'imagen' => 'nullable|image'
        ]);

        $data = $request->only('nombre');

        if ($request->hasFile('imagen')) {
            if ($plano->imagen_url) {
                Storage::disk('public')->delete($plano->imagen_url);
            }
            $data['imagen_url'] = $request->file('imagen')->store('planos', 'public');
        }

        $plano->update($data);

        return response()->json(['ok' => true]);
    }

    public function setPredeterminado(Plano $plano)
    {
        Plano::where('es_predeterminado', true)->update(['es_predeterminado' => false]);
        $plano->update(['es_predeterminado' => true]);

        return response()->json(['ok' => true]);
    }

    public function destroy(Plano $plano)
    {
        if (Plano::count() <= 1) {
            return response()->json(['ok' => false, 'message' => 'No puedes eliminar el último plano'], 400);
        }

        $plano->zonas()->delete();
        if ($plano->imagen_url) {
            Storage::disk('public')->delete($plano->imagen_url);
        }
        $plano->delete();

        return response()->json(['ok' => true]);
    }
}